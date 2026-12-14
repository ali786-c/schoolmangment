<?php

namespace Modules\Finance\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Services\NotificationDispatchService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Modules\Academic\Models\Student;
use Modules\Accounting\Models\AccountingFund;
use Modules\Accounting\Models\AccountingLedger;
use Modules\Finance\Models\StudentInvoice;
use Modules\Finance\Models\StudentPayment;
use Modules\Finance\Services\FeeBillingService;
use RealRashid\SweetAlert\Facades\Alert;

/**
 * Collect money against existing bills. Replaces the all-in-one Quick
 * Collection screen: the bill already exists, so this screen only records
 * payment and prints the receipt.
 */
class FeeCollectionController extends Controller
{
    public function __construct(
        private readonly FeeBillingService $billing,
        private readonly NotificationDispatchService $notificationDispatch
    ) {}

    public function index(Request $request): View|Factory
    {
        $classId = (int) $request->class_id;
        $sectionId = (int) $request->section_id;

        $students = collect();

        if ($classId && $sectionId) {
            $students = DB::table('students')
                ->join('users', 'users.id', '=', 'students.user_id')
                ->join('student_sessions', 'student_sessions.student_id', '=', 'students.id')
                ->leftJoin('sections', 'sections.id', '=', 'student_sessions.section_id')
                ->where('student_sessions.session_id', get_option('academic_year'))
                ->where('student_sessions.institute_id', get_institute_id())
                ->where('student_sessions.branch_id', get_branch_id())
                ->where('student_sessions.class_id', $classId)
                ->where('student_sessions.section_id', $sectionId)
                ->where('users.user_type', 'Student')
                ->select('students.id', 'students.first_name', 'students.last_name', 'student_sessions.roll')
                ->orderBy('student_sessions.roll')
                ->get()
                ->map(function ($student) {
                    $student->due_total = (float) StudentInvoice::where('student_id', $student->id)
                        ->whereIn('status', [StudentInvoice::STATUS_UNPAID, StudentInvoice::STATUS_PARTIAL])
                        ->sum('due_total');

                    return $student;
                });
        }

        return view('finance::collect.index', [
            'classId' => $classId,
            'sectionId' => $sectionId,
            'students' => $students,
            'classes' => DB::table('classes')
                ->where('institute_id', get_institute_id())
                ->where('branch_id', get_branch_id())
                ->orderBy('class_name')
                ->get(),
            'sections' => $classId
                ? DB::table('sections')
                    ->where('institute_id', get_institute_id())
                    ->where('branch_id', get_branch_id())
                    ->where('class_id', $classId)
                    ->orderBy('section_name')
                    ->get()
                : collect(),
        ]);
    }

    public function student(int $studentId): View|Factory|Redirector|RedirectResponse
    {
        $student = Student::with('studentSession')->find($studentId);

        if (! $student) {
            Alert::error(_lang('Student not found.'));

            return redirect()->route('fee-collect.index');
        }

        // Amounts must be final before the cashier sees them.
        $this->billing->applyDueFines($studentId);

        return view('finance::collect.student', [
            'student' => $student,
            'studentSession' => $student->studentSession,
            'invoices' => StudentInvoice::where('student_id', $studentId)
                ->whereIn('status', [StudentInvoice::STATUS_UNPAID, StudentInvoice::STATUS_PARTIAL])
                ->orderBy('due_date')
                ->with('items')
                ->get(),
            'recentPayments' => StudentPayment::where('student_id', $studentId)
                ->orderByDesc('id')
                ->limit(10)
                ->get(),
            'ledgers' => AccountingLedger::instituteBranch()->get(),
            'funds' => AccountingFund::instituteBranch()->get(),
        ]);
    }

    public function store(Request $request): Redirector|RedirectResponse
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'ledger_id' => 'required|exists:accounting_ledgers,id',
            'fund_id' => 'nullable|exists:accounting_funds,id',
            'invoice_ids' => 'required|array|min:1',
            'invoice_ids.*' => 'exists:student_invoices,id',
            'note' => 'nullable|string|max:500',
            'notify_channel' => 'nullable|string',
        ]);

        try {
            $payment = $this->billing->collect($data);
        } catch (\Throwable $e) {
            Alert::error(_lang('Collection failed'), $e->getMessage());

            return back()->withInput();
        }

        // Notifications are best effort: a mail/SMS problem must never undo a
        // recorded payment.
        try {
            $student = Student::find($data['student_id']);
            $channel = $this->notificationDispatch->resolveChannel($request->notify_channel ?? 'none', null);

            if ($student && $channel !== NotificationDispatchService::CHANNEL_NONE) {
                $phone = $this->notificationDispatch->studentPhone($student);

                if ($phone && $this->notificationDispatch->shouldSendSms($channel)) {
                    $this->notificationDispatch->queueSms(
                        $phone,
                        'Dear Guardian, we received '.format_currency($payment->amount).' for '.trim($student->first_name.' '.$student->last_name).'. Receipt: '.$payment->receipt_no.'. '.get_option('school_name'),
                        'Student',
                        (int) (auth()->id() ?: 0),
                        ['student_id' => $student->id]
                    );
                }
            }
        } catch (\Throwable) {
            // Ignored on purpose.
        }

        Alert::toast(_lang('Payment recorded.'), 'success');

        return redirect()->route('fee-collect.receipt', $payment->id);
    }

    public function receipt(int $paymentId): View|Factory|Redirector|RedirectResponse
    {
        $payment = StudentPayment::with(['student', 'ledger', 'allocations.invoice', 'allocations.item'])->find($paymentId);

        if (! $payment) {
            Alert::error(_lang('Receipt not found.'));

            return redirect()->route('fee-collect.index');
        }

        return view('finance::collect.receipt', [
            'payment' => $payment,
            'student' => $payment->student,
        ]);
    }
}
