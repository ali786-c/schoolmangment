<?php

namespace Modules\Finance\Services;

use App\Enums\VoucherType;
use App\Traits\AccountingCalculationTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Academic\Models\StudentSession;
use Modules\Accounting\Models\AccountingFund;
use Modules\Accounting\Models\AccountingLedger;
use Modules\Finance\Models\FeeItem;
use Modules\Finance\Models\FeePlan;
use Modules\Finance\Models\FeeWaiver;
use Modules\Finance\Models\StudentInvoice;
use Modules\Finance\Models\StudentInvoiceItem;
use Modules\Finance\Models\StudentPayment;
use Modules\Finance\Models\StudentPaymentAllocation;

/**
 * Everything that turns a fee plan into bills, and a bill into a receipt.
 *
 * Deliberately independent of the legacy fee tables: nothing here reads or
 * writes fee_sub_heads / fees / fee_date_configs / student_collections, so a
 * bug here cannot damage historical receipts.
 */
class FeeBillingService
{
    use AccountingCalculationTrait;

    public const PERIOD_ONE_TIME = 'one_time';

    /**
     * Current month key, e.g. "2026-12".
     */
    public function currentPeriod(): string
    {
        return Carbon::now()->format('Y-m');
    }

    /**
     * Create bills for one month (and optionally one-time items) for every
     * student that matches an active plan.
     *
     * Safe to run twice: a student who already has a bill for that period is
     * skipped, never duplicated.
     *
     * @return array{created:int,skipped:int,students:int}
     */
    public function generateForPeriod(string $period, ?int $classId = null, bool $includeOneTime = false): array
    {
        $sessionId = (int) get_option('academic_year');

        if (! $sessionId) {
            return ['created' => 0, 'skipped' => 0, 'students' => 0];
        }

        $plans = FeePlan::query()
            ->where('session_id', $sessionId)
            ->where('status', 1)
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->with(['items.feeItem'])
            ->get();

        $created = 0;
        $skipped = 0;
        $touchedStudents = [];

        foreach ($plans as $plan) {
            $items = $this->planItemsFor($plan, $includeOneTime);

            if ($items->isEmpty()) {
                continue;
            }

            foreach ($this->studentsForPlan($plan) as $studentSession) {
                $student = $studentSession->student;

                if (! $student) {
                    continue;
                }

                $studentId = (int) $student->id;

                if ($this->hasInvoice($studentId, $sessionId, $period)) {
                    $skipped++;

                    continue;
                }

                $lines = [];
                $dueDay = 10;

                foreach ($items as $planItem) {
                    $feeItem = $planItem->feeItem;

                    if (! $feeItem) {
                        continue;
                    }

                    $dueDay = (int) $feeItem->due_day ?: 10;
                    $amount = round((float) $planItem->amount, 2);

                    if ($amount <= 0) {
                        continue;
                    }

                    $waiver = $this->resolveWaiver($studentId, $sessionId, (int) $feeItem->id, $amount);

                    $lines[] = [
                        'fee_item_id' => $feeItem->id,
                        'fee_head_id' => $feeItem->fee_head_id,
                        'name' => $feeItem->name,
                        'amount' => $amount,
                        'waiver' => $waiver,
                        'fine' => 0,
                        'paid' => 0,
                        'due' => round($amount - $waiver, 2),
                    ];
                }

                if (empty($lines)) {
                    continue;
                }

                // Partial fee carry-forward: older unpaid/partial remaining
                // balance joins this invoice as Previous Balance lines, and
                // the old bills are marked carried so due counts only once.
                $this->applyDueFines($studentId);

                DB::transaction(function () use ($studentId, $sessionId, $studentSession, $period, $lines, $dueDay) {
                    if ($this->hasInvoice($studentId, $sessionId, $period)) {
                        return;
                    }
                    $previous = $this->previousBalanceLines($studentId, $period);
                    $lines = array_merge($previous['lines'], $lines);
                    $invoice = $this->createInvoice(
                        $studentId,
                        $sessionId,
                        (int) $studentSession->class_id,
                        $studentSession->section_id ? (int) $studentSession->section_id : null,
                        $period,
                        $lines,
                        null,
                        $dueDay
                    );
                    $this->markCarried($previous['invoice_ids'], $invoice->id);
                });

                $created++;
                $touchedStudents[$studentId] = true;
            }
        }

        return ['created' => $created, 'skipped' => $skipped, 'students' => count($touchedStudents)];
    }

    /**
     * Create one bill for a single student with the given items. Used for
     * one-time charges such as an admission or exam fee.
     *
     * @param  array<int,int>  $feeItemIds
     */
    public function generateForStudent(int $studentId, array $feeItemIds, ?string $period = null, ?string $dueDate = null): ?StudentInvoice
    {
        $sessionId = (int) get_option('academic_year');
        $period = $period ?: self::PERIOD_ONE_TIME;
        $studentSession = StudentSession::where('student_id', $studentId)
            ->where('session_id', $sessionId)
            ->first();

        if (! $studentSession || $this->hasInvoice($studentId, $sessionId, $period)) {
            return null;
        }

        $lines = [];

        foreach (FeeItem::whereIn('id', $feeItemIds)->get() as $feeItem) {
            $amount = round((float) $feeItem->amount, 2);

            if ($amount <= 0) {
                continue;
            }

            $waiver = $this->resolveWaiver($studentId, $sessionId, (int) $feeItem->id, $amount);

            $lines[] = [
                'fee_item_id' => $feeItem->id,
                'fee_head_id' => $feeItem->fee_head_id,
                'name' => $feeItem->name,
                'amount' => $amount,
                'waiver' => $waiver,
                'fine' => 0,
                'paid' => 0,
                'due' => round($amount - $waiver, 2),
            ];
        }

        if (empty($lines)) {
            return null;
        }

        return $this->createInvoice(
            $studentId,
            $sessionId,
            (int) $studentSession->class_id,
            (int) $studentSession->section_id,
            $period,
            $lines,
            $dueDate
        );
    }

    /**
     * Add the flat fine to every unpaid bill whose due date has passed. Stored
     * once, so the amount does not move from day to day afterwards.
     *
     * @return int number of bills updated
     */
    public function applyDueFines(?int $studentId = null): int
    {
        $invoices = StudentInvoice::query()
            ->whereIn('status', [StudentInvoice::STATUS_UNPAID, StudentInvoice::STATUS_PARTIAL])
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', Carbon::today()->toDateString())
            ->when($studentId, fn ($q) => $q->where('student_id', $studentId))
            ->with('items.feeItem')
            ->get();

        $updated = 0;

        foreach ($invoices as $invoice) {
            $changed = false;

            foreach ($invoice->items as $item) {
                if ((float) $item->fine > 0 || ! empty($item->fine_locked)) {
                    continue;
                }

                $feeItem = $item->feeItem;

                if (! $feeItem || $feeItem->fine_type !== 'flat' || (float) $feeItem->fine_amount <= 0) {
                    continue;
                }

                $item->fine = round((float) $feeItem->fine_amount, 2);
                $item->due = max(0, round((float) $item->amount - (float) $item->waiver + (float) $item->fine - (float) $item->paid, 2));
                $item->save();
                $changed = true;
            }

            if ($changed) {
                $this->recalculate($invoice);
                $updated++;
            }
        }

        return $updated;
    }

    /**
     * Recompute the totals and the status of a bill from its lines.
     */
    public function recalculate(StudentInvoice $invoice): StudentInvoice
    {
        $items = $invoice->items()->get();

        $subtotal = round($items->sum(fn ($i) => (float) $i->amount), 2);
        $waiver = round($items->sum(fn ($i) => (float) $i->waiver), 2);
        $fine = round($items->sum(fn ($i) => (float) $i->fine), 2);
        $paid = round($items->sum(fn ($i) => (float) $i->paid), 2);
        $total = round($subtotal - $waiver + $fine, 2);
        $due = max(0, round($total - $paid, 2));

        if (in_array($invoice->status, [StudentInvoice::STATUS_CANCELLED, StudentInvoice::STATUS_CARRIED], true)) {
            $status = $invoice->status;
        } else {
            $status = $due <= 0
                ? StudentInvoice::STATUS_PAID
                : ($paid > 0 ? StudentInvoice::STATUS_PARTIAL : StudentInvoice::STATUS_UNPAID);
        }

        $previousBalance = round($items->filter(fn ($i) => ! empty($i->source_invoice_id))
            ->sum(fn ($i) => (float) $i->amount), 2);

        $invoice->update([
            'subtotal' => $subtotal,
            'waiver_total' => $waiver,
            'fine_total' => $fine,
            'total' => $total,
            'paid_total' => $paid,
            'due_total' => $due,
            'previous_balance_total' => $previousBalance,
            'status' => $status,
        ]);

        return $invoice->refresh();
    }

    /**
     * Take a payment for one student across one or more bills.
     *
     * The money is allocated to the oldest bill first, and inside a bill to its
     * lines in order, and every allocation is stored so the receipt can show
     * exactly which month was paid.
     *
     * @param  array{student_id:int,amount:float,payment_date?:string,ledger_id:int,note?:string,invoice_ids:array<int>}  $data
     */
    public function collect(array $data): StudentPayment
    {
        $studentId = (int) $data['student_id'];
        $amount = round((float) $data['amount'], 2);
        $invoiceIds = array_values(array_filter((array) ($data['invoice_ids'] ?? [])));

        if ($amount <= 0) {
            throw new \InvalidArgumentException(_lang('Amount must be greater than zero.'));
        }

        if (empty($invoiceIds)) {
            throw new \InvalidArgumentException(_lang('Select at least one invoice.'));
        }

        $paymentDate = $data['payment_date'] ?? Carbon::today()->toDateString();

        return DB::transaction(function () use ($studentId, $amount, $invoiceIds, $paymentDate, $data) {
            $invoices = StudentInvoice::whereIn('id', $invoiceIds)
                ->where('student_id', $studentId)
                ->whereIn('status', [StudentInvoice::STATUS_UNPAID, StudentInvoice::STATUS_PARTIAL])
                ->orderBy('due_date')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($invoices->isEmpty()) {
                throw new \InvalidArgumentException(_lang('No payable invoice found for this student.'));
            }

            $totalDue = round($invoices->sum(fn ($i) => (float) $i->due_total), 2);

            if ($amount > $totalDue + 0.009) {
                throw new \InvalidArgumentException(_lang('Amount cannot be greater than the total due of the selected invoices.'));
            }

            $sessionId = (int) ($invoices->first()->session_id ?: get_option('academic_year'));

            $payment = StudentPayment::create([
                'student_id' => $studentId,
                'receipt_no' => $this->nextNumber('RCP', $sessionId),
                'payment_date' => $paymentDate,
                'ledger_id' => $data['ledger_id'] ?? null,
                'fund_id' => $data['fund_id'] ?? null,
                'amount' => 0,
                'note' => $data['note'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $remaining = $amount;

            foreach ($invoices as $invoice) {
                if ($remaining <= 0) {
                    break;
                }

                $invoiceDue = (float) $invoice->due_total;

                if ($invoiceDue <= 0) {
                    continue;
                }

                $takeInvoice = min($remaining, $invoiceDue);
                $toAllocate = $takeInvoice;

                foreach ($invoice->items()->orderBy('id')->get() as $item) {
                    if ($toAllocate <= 0) {
                        break;
                    }

                    $itemDue = max(0, round((float) $item->amount - (float) $item->waiver + (float) $item->fine - (float) $item->paid, 2));

                    if ($itemDue <= 0) {
                        continue;
                    }

                    $take = min($toAllocate, $itemDue);

                    $item->paid = round((float) $item->paid + $take, 2);
                    $item->due = round($itemDue - $take, 2);
                    $item->save();

                    StudentPaymentAllocation::create([
                        'student_payment_id' => $payment->id,
                        'student_invoice_id' => $invoice->id,
                        'student_invoice_item_id' => $item->id,
                        'amount' => $take,
                    ]);

                    $toAllocate = round($toAllocate - $take, 2);
                }

                $this->recalculate($invoice);
                $remaining = round($remaining - $takeInvoice, 2);
            }

            $payment->update(['amount' => round($amount - $remaining, 2)]);

            $this->postReceiptToAccounting($payment);

            return $payment->refresh();
        });
    }

    /**
     * Post the receipt to accounting, the same way the legacy collection did:
     * a receipt voucher plus a ledger and fund balance update.
     */
    protected function postReceiptToAccounting(StudentPayment $payment): void
    {
        $ledgerId = $payment->ledger_id;

        if (! $ledgerId) {
            return;
        }

        $ledger = AccountingLedger::find($ledgerId);

        if (! $ledger) {
            return;
        }

        $fundId = $payment->fund_id ?: AccountingFund::instituteBranch()->value('id');

        // account_transactions.voucher_id is an integer column, so the receipt
        // number goes into `reference` and the voucher id is generated.
        $this->createAccountingTransaction([
            'category_id' => $ledger->accounting_category_id ?? 1,
            'type' => VoucherType::RECEIPT,
            'transaction_date' => $payment->payment_date?->toDateString() ?? Carbon::today()->toDateString(),
            'reference' => $payment->receipt_no,
            'fund_id' => $fundId,
            'description' => 'Student Fee Collection',
            'details' => [
                [
                    'fund_id' => $fundId,
                    'ledger_id' => $ledger->id,
                    'transaction_date' => $payment->payment_date?->toDateString() ?? Carbon::today()->toDateString(),
                    'payment_method_id' => $ledger->id,
                    'debit' => 0,
                    'credit' => (float) $payment->amount,
                ],
            ],
        ]);

        $ledger->increment('balance', (float) $payment->amount);

        if ($fundId && $fund = AccountingFund::find($fundId)) {
            $fund->increment('balance', (float) $payment->amount);
        }
    }


    /**
     * Remaining balance of every older unpaid/partial invoice of a student,
     * as Previous Balance lines for a new monthly invoice. One line per old
     * invoice, linked by source_invoice_id, so the amount is traceable and
     * the old bill can be restored if the line is removed or cancelled.
     *
     * @return array{lines:array<int,array<string,mixed>>,invoice_ids:array<int,int>,total:float}
     */
    public function previousBalanceLines(int $studentId, string $period, ?int $excludeInvoiceId = null): array
    {
        $old = StudentInvoice::query()
            ->where('student_id', $studentId)
            ->whereIn('status', [StudentInvoice::STATUS_UNPAID, StudentInvoice::STATUS_PARTIAL])
            ->where('due_total', '>', 0)
            ->when($excludeInvoiceId, fn ($q) => $q->where('id', '!=', $excludeInvoiceId))
            ->where(function ($q) use ($period) {
                $q->where('period', 'one_time')->orWhere('period', '<', $period);
            })
            ->orderBy('period')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $lines = [];
        $ids = [];
        $total = 0.0;

        foreach ($old as $invoice) {
            $due = round((float) $invoice->due_total, 2);
            if ($due <= 0) {
                continue;
            }
            $lines[] = [
                'fee_item_id' => null,
                'fee_head_id' => null,
                'source_invoice_id' => $invoice->id,
                'name' => 'Previous Balance ('.$invoice->periodLabel().')',
                'amount' => $due,
                'waiver' => 0,
                'fine' => 0,
                'fine_locked' => true,
                'paid' => 0,
                'due' => $due,
            ];
            $ids[] = (int) $invoice->id;
            $total = round($total + $due, 2);
        }

        return ['lines' => $lines, 'invoice_ids' => $ids, 'total' => $total];
    }

    /**
     * Mark old bills carried into a newer invoice. Their due_total stays for
     * history, but status carried excludes them from collect, reports and
     * due totals, so the remaining balance is counted only on the new bill.
     *
     * @param  array<int,int>  $invoiceIds
     */
    public function markCarried(array $invoiceIds, int $toInvoiceId): void
    {
        if (empty($invoiceIds)) {
            return;
        }

        StudentInvoice::whereIn('id', $invoiceIds)
            ->whereIn('status', [StudentInvoice::STATUS_UNPAID, StudentInvoice::STATUS_PARTIAL])
            ->update([
                'status' => StudentInvoice::STATUS_CARRIED,
                'carried_to_invoice_id' => $toInvoiceId,
            ]);
    }

    /**
     * Add previous balance to an already-created (manual) invoice.
     */
    public function carryPreviousBalanceInto(StudentInvoice $invoice): StudentInvoice
    {
        return DB::transaction(function () use ($invoice) {
            $this->applyDueFines((int) $invoice->student_id);
            $previous = $this->previousBalanceLines((int) $invoice->student_id, $invoice->period, (int) $invoice->id);

            foreach (array_reverse($previous['lines']) as $line) {
                StudentInvoiceItem::create([
                    'student_invoice_id' => $invoice->id,
                    'source_invoice_id' => $line['source_invoice_id'],
                    'fee_item_id' => null,
                    'fee_head_id' => null,
                    'name' => $line['name'],
                    'amount' => $line['amount'],
                    'waiver' => 0,
                    'fine' => 0,
                    'fine_locked' => true,
                    'paid' => 0,
                    'due' => $line['due'],
                ]);
            }

            $this->markCarried($previous['invoice_ids'], (int) $invoice->id);

            return $this->recalculate($invoice);
        });
    }

    /**
     * Undo a carry-forward: old bills become payable again. Used when the
     * new invoice is cancelled or its Previous Balance line is removed.
     *
     * @param  array<int,int>  $sourceInvoiceIds
     */
    public function restoreCarried(array $sourceInvoiceIds): void
    {
        foreach (StudentInvoice::whereIn('id', $sourceInvoiceIds)
            ->where('status', StudentInvoice::STATUS_CARRIED)->get() as $old) {
            $old->update([
                'status' => (float) $old->paid_total > 0
                    ? StudentInvoice::STATUS_PARTIAL
                    : StudentInvoice::STATUS_UNPAID,
                'carried_to_invoice_id' => null,
            ]);
        }
    }

    /**
     * @return \Illuminate\Support\Collection<int,FeePlanItem>
     */
    protected function planItemsFor(FeePlan $plan, bool $includeOneTime)
    {
        return $plan->items->filter(function ($planItem) use ($includeOneTime) {
            $feeItem = $planItem->feeItem;

            if (! $feeItem || ! $feeItem->status || $planItem->is_optional) {
                return false;
            }

            if ($feeItem->isMonthly()) {
                return true;
            }

            return $includeOneTime;
        })->values();
    }

    /**
     * @return \Illuminate\Support\Collection<int,StudentSession>
     */
    protected function studentsForPlan(FeePlan $plan)
    {
        return StudentSession::query()
            ->where('session_id', $plan->session_id)
            ->where('class_id', $plan->class_id)
            ->when($plan->section_id, fn ($q) => $q->where('section_id', $plan->section_id))
            ->when($plan->group_id, fn ($q) => $q->where('group_id', $plan->group_id))
            ->with('student')
            ->get()
            ->filter(function ($studentSession) use ($plan) {
                $student = $studentSession->student;

                if (! $student) {
                    return false;
                }

                if (isset($student->status) && (int) $student->status === 0) {
                    return false;
                }

                if ($plan->student_category_id && (int) $student->student_category_id !== (int) $plan->student_category_id) {
                    return false;
                }

                return true;
            })
            ->values();
    }

    protected function hasInvoice(int $studentId, int $sessionId, string $period): bool
    {
        return StudentInvoice::where('student_id', $studentId)
            ->where('session_id', $sessionId)
            ->where('period', $period)
            ->where('status', '!=', StudentInvoice::STATUS_CANCELLED)
            ->exists();
    }

    /**
     * Discount for one student, one item. An item-specific waiver wins over a
     * waiver that covers everything.
     */
    public function resolveWaiver(int $studentId, int $sessionId, int $feeItemId, float $amount): float
    {
        $waiver = FeeWaiver::where('student_id', $studentId)
            ->where('session_id', $sessionId)
            ->where('status', 1)
            ->where(function ($q) use ($feeItemId) {
                $q->where('fee_item_id', $feeItemId)->orWhereNull('fee_item_id');
            })
            ->orderByRaw('fee_item_id IS NULL')
            ->first();

        if (! $waiver) {
            return 0;
        }

        $value = round((float) $waiver->value, 2);

        if ($waiver->type === 'percent') {
            return round(min($amount, $amount * $value / 100), 2);
        }

        return round(min($amount, $value), 2);
    }

    /**
     * @param  array<int,array<string,mixed>>  $lines
     */
    protected function createInvoice(
        int $studentId,
        int $sessionId,
        int $classId,
        ?int $sectionId,
        string $period,
        array $lines,
        ?string $dueDate = null,
        int $dueDay = 10
    ): StudentInvoice {
        $issueDate = Carbon::today();

        if ($period !== self::PERIOD_ONE_TIME) {
            try {
                $issueDate = Carbon::createFromFormat('Y-m', $period)->startOfMonth();
            } catch (\Throwable) {
                $issueDate = Carbon::today();
            }
        }

        $invoice = StudentInvoice::create([
            'student_id' => $studentId,
            'session_id' => $sessionId,
            'class_id' => $classId,
            'section_id' => $sectionId,
            'invoice_no' => $this->nextNumber('INV', $sessionId),
            'period' => $period,
            'issue_date' => $issueDate->toDateString(),
            'due_date' => $dueDate ?: $this->dueDateFor($period, $dueDay)->toDateString(),
            'status' => StudentInvoice::STATUS_UNPAID,
            'created_by' => auth()->id(),
        ]);

        foreach ($lines as $line) {
            StudentInvoiceItem::create([
                'student_invoice_id' => $invoice->id,
                'source_invoice_id' => $line['source_invoice_id'] ?? null,
                'fee_item_id' => $line['fee_item_id'] ?? null,
                'fee_head_id' => $line['fee_head_id'] ?? null,
                'name' => $line['name'],
                'amount' => $line['amount'],
                'waiver' => $line['waiver'],
                'fine' => $line['fine'],
                'paid' => $line['paid'],
                'due' => $line['due'],
            ]);
        }

        return $this->recalculate($invoice);
    }

    protected function dueDateFor(string $period, int $dueDay): Carbon
    {
        $dueDay = max(1, min(31, $dueDay));

        try {
            $base = Carbon::createFromFormat('Y-m', $period)->startOfMonth();
        } catch (\Throwable) {
            $base = Carbon::today()->startOfMonth();
        }

        return $base->copy()->day(min($dueDay, $base->daysInMonth));
    }

    /**
     * Sequential, collision-safe document number: INV-3-00001 / RCP-3-00001.
     */
    public function nextNumber(string $prefix, int $sessionId): string
    {
        $head = $prefix.'-'.$sessionId.'-';
        $last = StudentInvoice::where('invoice_no', 'like', $head.'%')->orderByDesc('id')->value('invoice_no');

        if ($prefix === 'RCP') {
            $last = StudentPayment::where('receipt_no', 'like', $head.'%')->orderByDesc('id')->value('receipt_no');
        }

        $sequence = $last ? ((int) substr($last, strlen($head))) + 1 : 1;

        do {
            $number = $head.str_pad((string) $sequence, 5, '0', STR_PAD_LEFT);
            $sequence++;

            $taken = $prefix === 'RCP'
                ? StudentPayment::where('receipt_no', $number)->exists()
                : StudentInvoice::where('invoice_no', $number)->exists();
        } while ($taken);

        return $number;
    }
}
