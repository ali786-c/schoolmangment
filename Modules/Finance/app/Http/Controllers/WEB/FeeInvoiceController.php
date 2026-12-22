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
use Modules\Finance\Models\StudentInvoiceItem;
use Modules\Finance\Models\StudentPayment;
use Modules\Finance\Models\StudentPaymentAllocation;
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

        $query = StudentInvoice::query()->with(['student', 'items']);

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
                'due' => (clone $query)->whereIn('status', [StudentInvoice::STATUS_UNPAID, StudentInvoice::STATUS_PARTIAL])->sum('due_total'),
                'previous' => (clone $query)->sum('previous_balance_total'),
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


    public function create(): View|Factory
    {
        return view('finance::invoices.form', [
            'invoice' => null,
            'students' => $this->students(),
            'currentPeriod' => $this->billing->currentPeriod(),
        ]);
    }

    public function store(Request $request): Redirector|RedirectResponse
    {
        $data = $this->validateInvoice($request);
        $student = DB::table('students')->where('institute_id', get_institute_id())->where('id', $data['student_id'])->first();
        if (! $student) { Alert::error('Student not found.'); return back()->withInput(); }
        $session = DB::table('student_sessions')->where('student_id', $student->id)->orderByDesc('id')->first();
        $sessionId = (int) ($session->session_id ?? get_option('academic_year'));
        $existing = StudentInvoice::where('student_id', $student->id)->where('session_id', $sessionId)->where('period', $data['period'])->first();
        if ($existing) { Alert::error('This student already has invoice '.$existing->invoice_no.' for this month. Edit that invoice to add charges.'); return redirect()->route('fee-invoices.edit', $existing->id); }
        $invoice = DB::transaction(function () use ($data, $student, $session, $sessionId) {
            $invoice = StudentInvoice::create([
                'student_id' => $student->id, 'session_id' => $sessionId,
                'class_id' => $session->class_id ?? null, 'section_id' => $session->section_id ?? null,
                'invoice_no' => $this->billing->nextNumber('INV', $sessionId),
                'period' => $data['period'], 'issue_date' => Carbon::today()->toDateString(),
                'due_date' => $data['due_date'], 'status' => StudentInvoice::STATUS_UNPAID,
                'note' => $data['note'] ?? null, 'created_by' => auth()->id(),
            ]);
            $this->saveItems($invoice, $data['items']);
            $invoice = $this->billing->recalculate($invoice);
            // Older remaining balance joins this invoice as Previous Balance.
            return $this->billing->carryPreviousBalanceInto($invoice);
        });
        Alert::toast('Invoice created: '.$invoice->invoice_no, 'success');
        return redirect()->route('fee-invoices.show', $invoice->id);
    }

    public function edit(int $id): View|Factory|Redirector|RedirectResponse
    {
        $invoice = StudentInvoice::with(['student', 'items'])->find($id);
        if (! $invoice) { Alert::error('Invoice not found.'); return redirect()->route('fee-invoices.index'); }
        if ($invoice->status === StudentInvoice::STATUS_CARRIED) { Alert::error('This invoice was carried forward to a newer invoice. Open that invoice to edit or collect.'); return redirect()->route('fee-invoices.show', $invoice->carried_to_invoice_id ?: $invoice->id); }
        return view('finance::invoices.form', ['invoice' => $invoice, 'students' => $this->students(), 'currentPeriod' => $invoice->period]);
    }

    public function update(Request $request, int $id): Redirector|RedirectResponse
    {
        $invoice = StudentInvoice::with('items')->find($id);
        if (! $invoice) { Alert::error('Invoice not found.'); return redirect()->route('fee-invoices.index'); }
        if ($invoice->status === StudentInvoice::STATUS_CARRIED) { Alert::error('Carried forward invoice cannot be edited.'); return redirect()->route('fee-invoices.show', $invoice->id); }
        $data = $this->validateInvoice($request, false);
        DB::transaction(function () use ($invoice, $data) {
            $invoice->update(['period' => $data['period'], 'due_date' => $data['due_date'], 'note' => $data['note'] ?? null]);
            $this->saveItems($invoice, $data['items'], true);
            $this->billing->recalculate($invoice);
        });
        Alert::toast('Invoice updated.', 'success');
        return redirect()->route('fee-invoices.show', $invoice->id);
    }

    public function markUnpaid(int $id): Redirector|RedirectResponse
    {
        $invoice = StudentInvoice::with('items')->find($id);
        if (! $invoice) { Alert::error('Invoice not found.'); return redirect()->route('fee-invoices.index'); }
        if ($invoice->status === StudentInvoice::STATUS_CARRIED) { Alert::error('Carried forward invoice cannot be changed. Collect on the newer invoice.'); return redirect()->route('fee-invoices.show', $invoice->id); }
        DB::transaction(function () use ($invoice) {
            $allocations = StudentPaymentAllocation::where('student_invoice_id', $invoice->id)->get();
            foreach ($allocations->groupBy('student_payment_id') as $paymentId => $rows) {
                $payment = StudentPayment::find($paymentId);
                if ($payment) {
                    $payment->amount = max(0, round((float) $payment->amount - $rows->sum('amount'), 2));
                    $payment->save();
                    if ((float) $payment->amount <= 0 && ! StudentPaymentAllocation::where('student_payment_id', $payment->id)->where('student_invoice_id', '!=', $invoice->id)->exists()) {
                        $payment->delete();
                    }
                }
            }
            StudentPaymentAllocation::where('student_invoice_id', $invoice->id)->delete();
            foreach ($invoice->items as $item) {
                $item->paid = 0;
                $item->due = max(0, round((float) $item->amount - (float) $item->waiver + (float) $item->fine, 2));
                $item->save();
            }
            if ($invoice->status === StudentInvoice::STATUS_CANCELLED) $invoice->status = StudentInvoice::STATUS_UNPAID;
            $invoice->save();
            $this->billing->recalculate($invoice);
        });
        Alert::toast('Invoice marked unpaid. Payments reversed.', 'success');
        return redirect()->route('fee-invoices.show', $invoice->id);
    }

    public function markPaid(int $id): Redirector|RedirectResponse
    {
        $invoice = StudentInvoice::find($id);
        if (! $invoice || $invoice->status === StudentInvoice::STATUS_CARRIED || (float) $invoice->due_total <= 0) { Alert::error('Nothing due on this invoice.'); return redirect()->route('fee-invoices.index'); }
        try {
            $this->billing->collect(['student_id' => $invoice->student_id, 'amount' => (float) $invoice->due_total, 'invoice_ids' => [$invoice->id], 'note' => 'Marked paid from invoice']);
        } catch (\Throwable $e) { Alert::error($e->getMessage()); return back(); }
        Alert::toast('Invoice marked paid.', 'success');
        return redirect()->route('fee-invoices.show', $invoice->id);
    }

    protected function students()
    {
        return DB::table('students')->where('institute_id', get_institute_id())->orderBy('first_name')
            ->select('id', 'first_name', 'last_name')->get();
    }

    protected function validateInvoice(Request $request, bool $needStudent = true): array
    {
        return $request->validate([
            'student_id' => $needStudent ? 'required|integer' : 'nullable|integer',
            'period' => 'required|regex:/^\d{4}-\d{2}$/',
            'due_date' => 'required|date',
            'note' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.id' => 'nullable|integer',
            'items.*.name' => 'required|string|max:150',
            'items.*.amount' => 'required|numeric|min:0',
            'items.*.waiver' => 'nullable|numeric|min:0',
            'items.*.fine' => 'nullable|numeric|min:0',
        ]);
    }

    protected function saveItems(StudentInvoice $invoice, array $items, bool $keepPaid = false): void
    {
        $keepIds = [];
        foreach ($items as $row) {
            if (trim($row['name']) === '' && (float) $row['amount'] <= 0) continue;
            $item = (! empty($row['id'])) ? StudentInvoiceItem::where('student_invoice_id', $invoice->id)->find($row['id']) : null;
            $paid = $keepPaid && $item ? (float) $item->paid : 0;
            $amount = (float) $row['amount']; $waiver = (float) ($row['waiver'] ?? 0); $fine = (float) ($row['fine'] ?? 0);
            if ($item && ! empty($item->source_invoice_id)) {
                // Previous Balance line: amount is locked to the old invoice due.
                $row['name'] = $item->name; $amount = (float) $item->amount; $waiver = 0; $fine = 0;
            }
            $values = ['name' => $row['name'], 'amount' => $amount, 'waiver' => $waiver, 'fine' => $fine,
                'fine_locked' => $keepPaid, 'paid' => $paid, 'due' => max(0, round($amount - $waiver + $fine - $paid, 2))];
            if ($item) { $item->update($values); }
            else { $item = StudentInvoiceItem::create(array_merge($values, ['student_invoice_id' => $invoice->id])); }
            $keepIds[] = $item->id;
        }
        $removed = StudentInvoiceItem::where('student_invoice_id', $invoice->id)->whereNotIn('id', $keepIds ?: [0])->get();
        $restoreIds = $removed->pluck('source_invoice_id')->filter()->map(fn ($v) => (int) $v)->all();
        StudentInvoiceItem::whereIn('id', $removed->pluck('id'))->delete();
        if (! empty($restoreIds)) {
            $this->billing->restoreCarried($restoreIds);
        }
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

        if ($invoice->status === StudentInvoice::STATUS_CARRIED) {
            Alert::error('Carried forward invoice cannot be cancelled. Cancel the newer invoice instead.');

            return redirect()->route('fee-invoices.show', $invoice->id);
        }

        DB::transaction(function () use ($invoice) {
            $sourceIds = $invoice->items()->whereNotNull('source_invoice_id')->pluck('source_invoice_id')
                ->map(fn ($v) => (int) $v)->all();
            $invoice->update(['status' => StudentInvoice::STATUS_CANCELLED]);
            if (! empty($sourceIds)) {
                $this->billing->restoreCarried($sourceIds);
            }
        });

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
