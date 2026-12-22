<?php

namespace Modules\Finance\Services;

use Illuminate\Support\Collection;
use Modules\Finance\Models\StudentInvoice;
use Modules\Finance\Models\StudentPayment;

/**
 * Turns the new invoice tables into the shapes the mobile app already reads.
 *
 * The app was written against the legacy fee tables, so the old keys
 * (feeHeads / fee_heads / sub_heads / collection_history) are still filled in —
 * now from student_invoices instead of fees + student_collections. New keys
 * (`invoices`, `payment_history`) carry the full bill data for newer builds.
 */
class PortalFeePresenter
{
    public function sessionId(): int
    {
        return (int) get_option('academic_year');
    }

    /**
     * Visible bills of one student, oldest first.
     *
     * @param  array<int,string>|null  $statuses
     * @return Collection<int,StudentInvoice>
     */
    public function invoices(int $studentId, ?int $sessionId = null, ?array $statuses = null): Collection
    {
        return StudentInvoice::query()
            ->where('student_id', $studentId)
            ->where('session_id', $sessionId ?: $this->sessionId())
            ->whereNotIn('status', [StudentInvoice::STATUS_CANCELLED, StudentInvoice::STATUS_CARRIED])
            ->when($statuses, fn ($q) => $q->whereIn('status', $statuses))
            ->with('items')
            ->orderBy('period')
            ->orderBy('id')
            ->get();
    }

    /**
     * Money received against the new invoices.
     *
     * @return Collection<int,StudentPayment>
     */
    public function payments(int $studentId): Collection
    {
        return StudentPayment::query()
            ->where('student_id', $studentId)
            ->with(['allocations.invoice', 'allocations.item'])
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->get();
    }

    public function totalPaid(int $studentId): float
    {
        return round((float) StudentPayment::query()
            ->where('student_id', $studentId)
            ->sum('amount'), 2);
    }

    /**
     * One bill as a plain array for the app.
     */
    public function invoicePayload(StudentInvoice $invoice): array
    {
        return [
            'id' => (int) $invoice->id,
            'invoice_no' => $invoice->invoice_no,
            'period' => $invoice->period,
            'period_label' => $invoice->periodLabel(),
            'issue_date' => $invoice->issue_date?->toDateString(),
            'due_date' => $invoice->due_date?->toDateString(),
            'status' => $invoice->status,
            'subtotal' => round((float) $invoice->subtotal, 2),
            'waiver' => round((float) $invoice->waiver_total, 2),
            'fine' => round((float) $invoice->fine_total, 2),
            'total' => round((float) $invoice->total, 2),
            'paid' => round((float) $invoice->paid_total, 2),
            'due' => round((float) $invoice->due_total, 2),
            'remaining' => round((float) $invoice->due_total, 2),
            'previous_balance' => round((float) ($invoice->previous_balance_total ?? 0), 2),
            'items' => $invoice->items->map(fn ($item) => [
                'id' => (int) $item->id,
                'name' => $item->name,
                'amount' => round((float) $item->amount, 2),
                'waiver' => round((float) $item->waiver, 2),
                'fine' => round((float) $item->fine, 2),
                'paid' => round((float) $item->paid, 2),
                'due' => round((float) $item->due, 2),
            ])->values()->all(),
        ];
    }

    /**
     * @param  Collection<int,StudentInvoice>  $invoices
     * @return array<int,array<string,mixed>>
     */
    public function invoicePayloads(Collection $invoices): array
    {
        return $invoices->map(fn (StudentInvoice $invoice) => $this->invoicePayload($invoice))->values()->all();
    }

    /**
     * Old app shape: a list of "fee heads", each with sub heads and an amount
     * map. Here one bill becomes one head (so the month is visible) and its
     * lines become the sub heads.
     *
     * @param  Collection<int,StudentInvoice>  $invoices
     * @return array<int,array<string,mixed>>
     */
    public function legacyFeeHeads(Collection $invoices): array
    {
        $heads = [];

        foreach ($invoices as $invoice) {
            if ((float) $invoice->due_total <= 0) {
                continue;
            }

            $subHeads = [];
            $amounts = [];

            foreach ($invoice->items as $item) {
                if ((float) $item->due <= 0) {
                    continue;
                }

                $subHeads[] = [
                    'id' => (int) $item->id,
                    'sub_head_id' => (int) $item->id,
                    'name' => $item->name,
                    'sub_head_name' => $item->name,
                    'amount' => $this->money((float) $item->due),
                    'fee_and_fine_payable' => $this->money((float) $item->due),
                ];

                $amounts[(int) $item->id] = [
                    'fee_and_fine_payable' => $this->money((float) $item->due),
                    'fee_payable' => $this->money((float) $item->amount - (float) $item->waiver),
                    'fine_payable' => $this->money((float) $item->fine),
                    'waiver' => $this->money((float) $item->waiver),
                    'total_payable' => $this->money((float) $item->due),
                ];
            }

            $heads[] = [
                'fee_head_id' => (int) $invoice->id,
                'id' => (int) $invoice->id,
                'name' => $invoice->periodLabel(),
                'fee_head_name' => $invoice->periodLabel().' — '.$invoice->invoice_no,
                'invoice_no' => $invoice->invoice_no,
                'period' => $invoice->period,
                'due_date' => $invoice->due_date?->toDateString(),
                'feeSubHeads' => $subHeads,
                'sub_heads' => $subHeads,
                'amount' => $amounts,
                'total_due_amount' => $this->money((float) $invoice->due_total),
            ];
        }

        return $heads;
    }

    /**
     * Old app shape for the paid list.
     *
     * @param  Collection<int,StudentPayment>  $payments
     * @return array<int,array<string,mixed>>
     */
    public function legacyCollectionHistory(Collection $payments): array
    {
        $rows = [];

        foreach ($payments as $payment) {
            $invoiceNos = $payment->allocations->map(fn ($a) => $a->invoice?->invoice_no)->filter()->unique()->values();
            $itemNames = $payment->allocations->map(fn ($a) => $a->item?->name)->filter()->unique()->values();

            $rows[] = [
                'invoice_id' => $invoiceNos->first() ?: $payment->receipt_no,
                'receipt_no' => $payment->receipt_no,
                'invoice_date' => $payment->payment_date?->format('d M, Y'),
                'fee_head_name' => $itemNames->isNotEmpty() ? $itemNames->implode(', ') : _lang('Fee payment'),
                'paid_amount' => $this->money((float) $payment->amount),
                'waiver' => $this->money(0),
                'fine_amount' => $this->money(0),
                'previous_due_paid' => $this->money(0),
            ];
        }

        return $rows;
    }

    public function money(float $amount): string
    {
        return number_format($amount, 2);
    }
}
