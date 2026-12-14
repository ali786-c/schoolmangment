@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Fee Invoices') }}
@endsection

@section('content')
    @include('parentmodule::partials.child_context')

    <div class="card mb-5">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">{{ _lang('Fee invoices') }}</h3>
            <div class="d-flex gap-6">
                <span class="fs-7 text-muted">{{ _lang('Total due') }}:
                    <span class="fw-bold text-danger">{{ format_currency($totals['due']) }}</span>
                </span>
                <span class="fs-7 text-muted">{{ _lang('Total paid') }}:
                    <span class="fw-bold text-success">{{ format_currency($totals['paid']) }}</span>
                </span>
            </div>
        </div>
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
                                <a href="{{ route('parent.fees.invoice', $invoice->id) }}" class="btn btn-sm btn-primary">
                                    {{ _lang('View') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-10">{{ _lang('No invoice yet.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $invoices->links() }}
        </div>
    </div>
@endsection
