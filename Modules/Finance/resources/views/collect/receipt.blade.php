@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Receipt') }} {{ $payment->receipt_no }}
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-5">
        <a href="{{ route('fee-collect.student', $payment->student_id) }}" class="btn btn-sm btn-light">{{ _lang('Back') }}</a>
        <button onclick="window.print()" class="btn btn-sm btn-primary">
            <i class="fa fa-print"></i> {{ _lang('Print receipt') }}
        </button>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-5">
                <div>
                    <img src="{{ get_logo() }}" alt="" style="max-height:56px" class="mb-2">
                    <div class="fs-4 fw-bold">{{ get_option('school_name') }}</div>
                    <div class="fs-7 text-muted">{{ get_option('address') }}</div>
                    <div class="fs-7 text-muted">{{ get_option('phone') }}</div>
                </div>
                <div class="text-end">
                    <div class="fs-2 fw-bolder text-uppercase">{{ _lang('Payment Receipt') }}</div>
                    <div>{{ $payment->receipt_no }}</div>
                    <div class="text-muted fs-7">{{ $payment->payment_date?->format('d M Y') }}</div>
                </div>
            </div>

            <div class="row mb-5">
                <div class="col-lg-6">
                    <div><span class="fw-bold">{{ _lang('Student') }}:</span> {{ trim(($student->first_name ?? '').' '.($student->last_name ?? '')) }}</div>
                    <div><span class="fw-bold">{{ _lang('Student ID') }}:</span> {{ $payment->student_id }}</div>
                </div>
                <div class="col-lg-6 text-end">
                    <div><span class="fw-bold">{{ _lang('Paid by') }}:</span> {{ $payment->ledger?->ledger_name ?? '-' }}</div>
                    <div><span class="fw-bold">{{ _lang('Amount') }}:</span> {{ format_currency($payment->amount) }}</div>
                </div>
            </div>

            <div class="table-responsive mb-5">
                <table class="table table-bordered align-middle">
                    <thead class="bg-light">
                        <tr class="fw-bold">
                            <th>{{ _lang('Invoice') }}</th>
                            <th>{{ _lang('Month') }}</th>
                            <th>{{ _lang('Fee item') }}</th>
                            <th class="text-end">{{ _lang('Amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payment->allocations as $allocation)
                            <tr>
                                <td>{{ $allocation->invoice?->invoice_no }}</td>
                                <td>{{ $allocation->invoice?->periodLabel() }}</td>
                                <td>{{ $allocation->item?->name }}</td>
                                <td class="text-end">{{ format_currency($allocation->amount) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3">{{ _lang('Total received') }}</td>
                            <td class="text-end">{{ format_currency($payment->amount) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if ($payment->note)
                <div class="fs-7 text-muted mb-3">{{ _lang('Note') }}: {{ $payment->note }}</div>
            @endif

            <div class="fs-8 text-muted">{{ _lang('This is a computer generated receipt.') }}</div>
        </div>
    </div>
@endsection
