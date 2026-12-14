@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('My Invoices') }}
@endsection

@section('content')
    <div class="row mb-5">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="fs-7 text-muted">{{ _lang('Total due') }}</div>
                    <div class="fs-2x fw-bolder text-danger">{{ format_currency($totals['due']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="fs-7 text-muted">{{ _lang('Total paid') }}</div>
                    <div class="fs-2x fw-bolder text-success">{{ format_currency($totals['paid']) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">{{ _lang('My fee invoices') }}</h3></div>
        <div class="card-body table-responsive">
            <table class="table table-row-dashed align-middle">
                <thead>
                    <tr class="fw-bold text-muted">
                        <th>{{ _lang('Invoice') }}</th>
                        <th>{{ _lang('Month') }}</th>
                        <th>{{ _lang('Due date') }}</th>
                        <th class="text-end">{{ _lang('Total') }}</th>
                        <th class="text-end">{{ _lang('Paid') }}</th>
                        <th class="text-end">{{ _lang('Due') }}</th>
                        <th>{{ _lang('Status') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $invoice)
                        <tr>
                            <td class="fw-bold">{{ $invoice->invoice_no }}</td>
                            <td>{{ $invoice->periodLabel() }}</td>
                            <td>{{ $invoice->due_date?->format('d M Y') ?? '-' }}</td>
                            <td class="text-end">{{ format_currency($invoice->total) }}</td>
                            <td class="text-end">{{ format_currency($invoice->paid_total) }}</td>
                            <td class="text-end fw-bold {{ (float) $invoice->due_total > 0 ? 'text-danger' : 'text-success' }}">
                                {{ format_currency($invoice->due_total) }}
                            </td>
                            <td><span class="badge bg-{{ $invoice->statusBadge() }}">{{ $invoice->statusLabel() }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('student-invoice-show', $invoice->id) }}" class="btn btn-sm btn-primary">
                                    {{ _lang('View') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-10">
                                {{ _lang('No invoice yet.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $invoices->links() }}
        </div>
    </div>
@endsection
