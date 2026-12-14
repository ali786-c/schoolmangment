@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Fee Reports') }}
@endsection

@section('content')
    <div class="row mb-5">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="fs-7 text-muted">{{ _lang('Total due') }}</div>
                    <div class="fs-2x fw-bolder text-danger">{{ format_currency($totalDue) }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="fs-7 text-muted">{{ _lang('Unpaid invoices') }}</div>
                    <div class="fs-2x fw-bolder">{{ $unpaidCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="fs-7 text-muted">{{ _lang('This month') }}</div>
                    <div class="fs-2x fw-bolder">{{ $currentPeriod }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card mb-5">
                <div class="card-header"><h3 class="card-title">{{ _lang('Month-wise billing') }}</h3></div>
                <div class="card-body table-responsive">
                    <table class="table table-row-dashed align-middle">
                        <thead>
                            <tr class="fw-bold text-muted">
                                <th>{{ _lang('Month') }}</th>
                                <th class="text-end">{{ _lang('Invoices') }}</th>
                                <th class="text-end">{{ _lang('Total') }}</th>
                                <th class="text-end">{{ _lang('Paid') }}</th>
                                <th class="text-end">{{ _lang('Due') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($monthly as $row)
                                <tr>
                                    <td>{{ $row->period }}</td>
                                    <td class="text-end">{{ $row->invoice_count }}</td>
                                    <td class="text-end">{{ format_currency($row->total) }}</td>
                                    <td class="text-end text-success">{{ format_currency($row->paid) }}</td>
                                    <td class="text-end text-danger">{{ format_currency($row->due) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">{{ _lang('No invoice yet.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card mb-5">
                <div class="card-header"><h3 class="card-title">{{ _lang('Month-wise collection') }}</h3></div>
                <div class="card-body table-responsive">
                    <table class="table table-row-dashed align-middle">
                        <thead>
                            <tr class="fw-bold text-muted">
                                <th>{{ _lang('Month') }}</th>
                                <th class="text-end">{{ _lang('Receipts') }}</th>
                                <th class="text-end">{{ _lang('Amount') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($collected as $row)
                                <tr>
                                    <td>{{ $row->month }}</td>
                                    <td class="text-end">{{ $row->receipts }}</td>
                                    <td class="text-end">{{ format_currency($row->amount) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">{{ _lang('No payment yet.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">{{ _lang('Due list') }}</h3>
            <form method="get" class="d-flex gap-2">
                <input type="text" name="period" class="form-control form-control-sm" placeholder="2026-12" value="{{ $period }}">
                <button class="btn btn-sm btn-primary">{{ _lang('Filter') }}</button>
            </form>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-row-dashed align-middle">
                <thead>
                    <tr class="fw-bold text-muted">
                        <th>{{ _lang('Invoice') }}</th>
                        <th>{{ _lang('Student ID') }}</th>
                        <th>{{ _lang('Month') }}</th>
                        <th>{{ _lang('Due date') }}</th>
                        <th class="text-end">{{ _lang('Due') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dueInvoices as $invoice)
                        <tr>
                            <td>
                                <a href="{{ route('fee-invoices.show', $invoice->id) }}">{{ $invoice->invoice_no }}</a>
                            </td>
                            <td>{{ $invoice->student_id }}</td>
                            <td>{{ $invoice->periodLabel() }}</td>
                            <td>{{ $invoice->due_date?->format('d M Y') ?? '-' }}</td>
                            <td class="text-end fw-bold text-danger">{{ format_currency($invoice->due_total) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">{{ _lang('Nothing due.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $dueInvoices->links() }}
        </div>
    </div>
@endsection
