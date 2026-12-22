@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Collect payment') }}
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-5">
        <a href="{{ route('fee-collect.index', ['class_id' => $studentSession->class_id, 'section_id' => $studentSession->section_id]) }}"
            class="btn btn-sm btn-light">{{ _lang('Back') }}</a>
        <div class="text-end">
            <div class="fw-bold">{{ trim($student->first_name.' '.$student->last_name) }}</div>
            <div class="fs-7 text-muted">
                {{ _lang('Roll') }} {{ $studentSession->roll }} ·
                {{ $studentSession->class?->class_name }} {{ $studentSession->section?->section_name }}
            </div>
        </div>
    </div>

    <form method="post" action="{{ route('fee-collect.store') }}">
        @csrf
        <input type="hidden" name="student_id" value="{{ $student->id }}">

        <div class="card mb-5">
            <div class="card-header"><h3 class="card-title">{{ _lang('Unpaid invoices') }}</h3></div>
            <div class="card-body table-responsive">
                <table class="table table-row-dashed align-middle">
                    <thead>
                        <tr class="fw-bold text-muted">
                            <th width="40">
                                <input type="checkbox" class="form-check-input" id="check-all">
                            </th>
                            <th>{{ _lang('Invoice') }}</th>
                            <th>{{ _lang('Month') }}</th>
                            <th>{{ _lang('Due date') }}</th>
                            <th class="text-end">{{ _lang('Total') }}</th>
                            <th class="text-end">{{ _lang('Paid') }}</th>
                            <th class="text-end">{{ _lang('Previous Balance') }}</th>
                            <th class="text-end">{{ _lang('Remaining') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoices as $invoice)
                            <tr>
                                <td>
                                    <input type="checkbox" class="form-check-input invoice-check" name="invoice_ids[]"
                                        value="{{ $invoice->id }}" data-due="{{ (float) $invoice->due_total }}" checked>
                                </td>
                                <td class="fw-bold">
                                    <a href="{{ route('fee-invoices.show', $invoice->id) }}" target="_blank">{{ $invoice->invoice_no }}</a>
                                </td>
                                <td>{{ $invoice->periodLabel() }}</td>
                                <td>{{ $invoice->due_date?->format('d M Y') ?? '-' }}</td>
                                <td class="text-end">{{ format_currency($invoice->total) }}</td>
                                <td class="text-end">{{ format_currency($invoice->paid_total) }}</td>
                                <td class="text-end">{{ (float) ($invoice->previous_balance_total ?? 0) > 0 ? format_currency($invoice->previous_balance_total) : '-' }}</td>
                                <td class="text-end fw-bold text-danger">{{ format_currency($invoice->due_total) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-8">
                                    <i class="fa-solid fa-circle-check text-success fs-2x mb-2 d-block"></i>
                                    {{ _lang('No unpaid invoice for this student.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($invoices->isNotEmpty())
            <div class="card">
                <div class="card-header"><h3 class="card-title">{{ _lang('Payment') }}</h3></div>
                <div class="card-body row">
                    <div class="col-lg-3 mb-3">
                        <label class="fw-bold my-2">{{ _lang('Amount received') }}</label>
                        <input type="number" step="0.01" min="0.01" name="amount" id="amount" class="form-control" required>
                        <div class="fs-8 text-muted mt-1">
                            Total Remaining: <span id="selected-due">0.00</span><br>
                            <span class="text-danger fw-bold">Remaining after this payment: <span id="remaining-after">0.00</span></span><br>
                            Type any amount. Less than total is saved as Partial, and the remaining balance is added to the next month invoice as Previous Balance.
                        </div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="fw-bold my-2">{{ _lang('Payment date') }}</label>
                        <input type="date" name="payment_date" class="form-control" value="{{ now()->toDateString() }}" required>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="fw-bold my-2">{{ _lang('Paid by') }}</label>
                        <select name="ledger_id" class="form-select" required>
                            @foreach ($ledgers as $ledger)
                                <option value="{{ $ledger->id }}">{{ $ledger->ledger_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="fw-bold my-2">{{ _lang('Fund') }}</label>
                        <select name="fund_id" class="form-select">
                            <option value="">{{ _lang('--None--') }}</option>
                            @foreach ($funds as $fund)
                                <option value="{{ $fund->id }}">{{ $fund->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-9 mb-3">
                        <label class="fw-bold my-2">{{ _lang('Note') }}</label>
                        <input type="text" name="note" class="form-control" maxlength="500">
                    </div>
                    <div class="col-lg-3 mb-3">
                        @include('partials.notify-channel', ['notifyChannel' => 'none', 'label' => 'Notify via'])
                    </div>
                    <div class="col-lg-12">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-check"></i> {{ _lang('Save payment and print receipt') }}
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </form>

    @if ($recentPayments->isNotEmpty())
        <div class="card mt-5">
            <div class="card-header"><h3 class="card-title">{{ _lang('Recent receipts') }}</h3></div>
            <div class="card-body table-responsive">
                <table class="table table-row-dashed align-middle">
                    <thead>
                        <tr class="fw-bold text-muted">
                            <th>{{ _lang('Receipt') }}</th>
                            <th>{{ _lang('Date') }}</th>
                            <th class="text-end">{{ _lang('Amount') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentPayments as $payment)
                            <tr>
                                <td>{{ $payment->receipt_no }}</td>
                                <td>{{ $payment->payment_date?->format('d M Y') }}</td>
                                <td class="text-end">{{ format_currency($payment->amount) }}</td>
                                <td class="text-end">
                                    <a href="{{ route('fee-collect.receipt', $payment->id) }}" class="btn btn-sm btn-light">
                                        {{ _lang('Receipt') }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection

@section('js-script')
    <script>
        function recalcDue() {
            var total = 0;

            document.querySelectorAll('.invoice-check').forEach(function (box) {
                if (box.checked) {
                    total += parseFloat(box.dataset.due || 0);
                }
            });

            document.getElementById('selected-due').textContent = total.toFixed(2);

            var amount = document.getElementById('amount');
            if (amount && !amount.dataset.touched) {
                amount.value = total.toFixed(2);
            }
            var rem = document.getElementById('remaining-after');
            if (rem) {
                rem.textContent = Math.max(0, total - parseFloat(amount && amount.value || 0)).toFixed(2);
            }
        }

        document.querySelectorAll('.invoice-check').forEach(function (box) {
            box.addEventListener('change', recalcDue);
        });

        var all = document.getElementById('check-all');
        if (all) {
            all.addEventListener('change', function () {
                document.querySelectorAll('.invoice-check').forEach(function (box) {
                    box.checked = all.checked;
                });
                recalcDue();
            });
        }

        var amountField = document.getElementById('amount');
        if (amountField) {
            amountField.addEventListener('input', function () {
                this.dataset.touched = '1';
                recalcDue();
            });
        }

        recalcDue();
    </script>
@endsection
