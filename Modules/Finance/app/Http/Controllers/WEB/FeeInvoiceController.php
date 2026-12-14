<?php

namespace Modules\Finance\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Modules\Finance\Models\StudentInvoice;
use Modules\Finance\Services\FeeBillingService;
use RealRashid\SweetAlert\Facades\Alert;

/**
 * The invoice list, the "generate for this month" button, and one bill.
 */
class FeeInvoiceController extends Controller
{
    public function __construct(
        private readonly FeeBillingService $billing
    ) {}

    public function index(Request $request): View|Factory
    {
        // Stored fines are refreshed here as well, so the list is never stale
        // even if the scheduler is not running on this server.
        $this->billing->applyDueFines();

        $query = StudentInvoice::query()->with('student');

        if ($request->filled('class_id')) {
            $query->where('class_id', (int) $request->class_id);
        }

        if ($request->filled('period')) {
            $query->where('period', $request->period);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('student_id')) {
            $query->where('student_id', (int) $request->student_id);
        }

        return view('finance::invoices.index', [
            'invoices' => $query->orderByDesc('id')->paginate(50)->withQueryString(),
            'classes' => DB::table('classes')
                ->where('institute_id', get_institute_id())
                ->where('branch_id', get_branch_id())
                ->orderBy('class_name')
                ->get(),
            'periods' => StudentInvoice::query()->distinct()->orderByDesc('period')->pluck('period'),
            'currentPeriod' => $this->billing->currentPeriod(),
            'summary' => [
                'count' => (clone $query)->count(),
                'due' => (clone $query)->sum('due_total'),
                'paid' => (clone $query)->sum('paid_total'),
            ],
        ]);
    }

    public function generate(Request $request): Redirector|RedirectResponse
    {
        $data = $request->validate([
            'month' => 'required|regex:/^\d{4}-\d{2}$/',
            'class_id' => 'nullable|exists:classes,id',
        ]);

        $result = $this->billing->generateForPeriod(
            $data['month'],
            isset($data['class_id']) ? (int) $data['class_id'] : null,
            $request->boolean('include_one_time')
        );

        Alert::toast(
            _lang('Invoices created').': '.$result['created'].' | '._lang('Already billed').': '.$result['skipped'],
            'success'
        );

        return redirect()->route('fee-invoices.index', ['period' => $data['month']]);
    }

    public function show(int $id): View|Factory|Redirector|RedirectResponse
    {
        $invoice = StudentInvoice::with(['student', 'items'])->find($id);

        if (! $invoice) {
            Alert::error(_lang('Invoice not found.'));

            return redirect()->route('fee-invoices.index');
        }

        return view('finance::invoices.show', [
            'invoice' => $invoice,
            'student' => $invoice->student,
            'payments' => DB::table('student_payment_allocations as a')
                ->join('student_payments as p', 'p.id', '=', 'a.student_payment_id')
                ->where('a.student_invoice_id', $invoice->id)
                ->select('p.receipt_no', 'p.payment_date', 'a.amount')
                ->orderBy('p.payment_date')
                ->get(),
        ]);
    }

    public function cancel(int $id): Redirector|RedirectResponse
    {
        $invoice = StudentInvoice::find($id);

        if (! $invoice) {
            Alert::error(_lang('Invoice not found.'));

            return redirect()->route('fee-invoices.index');
        }

        if ((float) $invoice->paid_total > 0) {
            Alert::error(_lang('A paid invoice cannot be cancelled.'));

            return redirect()->route('fee-invoices.show', $invoice->id);
        }

        $invoice->update(['status' => StudentInvoice::STATUS_CANCELLED]);

        Alert::toast(_lang('Invoice cancelled.'), 'success');

        return redirect()->route('fee-invoices.index');
    }

    /**
     * A single PDF-friendly bill page used by the admin "Print / Save PDF" button.
     */
    public function print(int $id): View|Factory|Redirector|RedirectResponse
    {
        $invoice = StudentInvoice::with(['student', 'items'])->find($id);

        if (! $invoice) {
            Alert::error(_lang('Invoice not found.'));

            return redirect()->route('fee-invoices.index');
        }

        return view('finance::invoices.print', [
            'invoice' => $invoice,
            'student' => $invoice->student,
            'printedAt' => Carbon::now(),
        ]);
    }
}
