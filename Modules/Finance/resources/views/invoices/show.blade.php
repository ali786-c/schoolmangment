@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Invoice') }} {{ $invoice->invoice_no }}
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-5">
        <a href="{{ route('fee-invoices.index') }}" class="btn btn-sm btn-light">{{ _lang('Back to invoices') }}</a>
        <div class="d-flex gap-2">
            <a href="{{ route('fee-invoices.print', $invoice->id) }}" target="_blank" class="btn btn-sm btn-primary">
                <i class="fa fa-print"></i> {{ _lang('Print / Save PDF') }}
            </a>
            <a href="{{ route('fee-invoices.edit', $invoice->id) }}" class="btn btn-sm btn-warning">Edit</a>
            @if ((float) $invoice->paid_total > 0)
                <form method="post" action="{{ route('fee-invoices.mark-unpaid', $invoice->id) }}" onsubmit="return confirm('Mark this invoice unpaid? All payments on it will be reversed.')">@csrf<button class="btn btn-sm btn-danger">Mark Unpaid</button></form>
            @endif
            @if ((float) $invoice->due_total > 0 && $invoice->status !== 'cancelled')
                <form method="post" action="{{ route('fee-invoices.mark-paid', $invoice->id) }}" onsubmit="return confirm('Mark this invoice fully paid?')">@csrf<button class="btn btn-sm btn-success">Mark Paid</button></form>
            @endif
            <a href="{{ route('fee-collect.student', $invoice->student_id) }}" class="btn btn-sm btn-success">
                <i class="fa fa-money-bill"></i> {{ _lang('Collect payment') }}
            </a>
            @if ($invoice->isPayable() && (float) $invoice->paid_total <= 0)
                <form method="post" action="{{ route('fee-invoices.cancel', $invoice->id) }}"
                    onsubmit="return confirm('{{ _lang('Cancel this invoice?') }}')">
                    @csrf
                    <button class="btn btn-sm btn-danger">{{ _lang('Cancel invoice') }}</button>
                </form>
            @endif
        </div>
    </div>

    @include('finance::invoices.partials.document', ['invoice' => $invoice, 'student' => $student])

    <div class="card">
        <div class="card-header"><h3 class="card-title">{{ _lang('Payments received') }}</h3></div>
        <div class="card-body table-responsive">
            <table class="table table-row-dashed align-middle">
                <thead>
                    <tr class="fw-bold text-muted">
                        <th>{{ _lang('Receipt') }}</th>
                        <th>{{ _lang('Date') }}</th>
                        <th class="text-end">{{ _lang('Amount') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>{{ $payment->receipt_no }}</td>
                            <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</td>
                            <td class="text-end">{{ format_currency($payment->amount) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">{{ _lang('No payment yet.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
