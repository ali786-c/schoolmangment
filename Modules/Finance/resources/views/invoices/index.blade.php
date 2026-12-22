@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Fee Invoices') }}
@endsection

@section('content')
    <div class="mb-5 text-end"><a href="{{ route('fee-invoices.create') }}" class="btn btn-success">Create Invoice</a></div>
    <div class="card mb-5">
        <div class="card-header"><h3 class="card-title">{{ _lang('Generate invoices for a month') }}</h3></div>
        <form method="post" action="{{ route('fee-invoices.generate') }}">
            @csrf
            <div class="card-body row align-items-end">
                <div class="col-lg-3 mb-3">
                    <label class="fw-bold my-2">{{ _lang('Month') }}</label>
                    <input type="month" name="month" class="form-control" value="{{ $currentPeriod }}" required>
                </div>
                <div class="col-lg-3 mb-3">
                    <label class="fw-bold my-2">{{ _lang('Class') }}</label>
                    <select name="class_id" class="form-select">
                        <option value="">{{ _lang('All classes') }}</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3 mb-3">
                    <label class="form-check form-check-custom">
                        <input type="checkbox" name="include_one_time" value="1" class="form-check-input">
                        <span class="form-check-label ms-3">{{ _lang('Also bill one-time items') }}</span>
                    </label>
                </div>
                <div class="col-lg-3 mb-3">
                    <button type="submit" class="btn btn-primary w-100">{{ _lang('Generate now') }}</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card mb-5">
        <div class="card-body">
            <form method="get" class="row align-items-end">
                <div class="col-lg-2 mb-3">
                    <label class="fw-bold my-2">{{ _lang('Month') }}</label>
                    <select name="period" class="form-select">
                        <option value="">{{ _lang('All') }}</option>
                        @foreach ($periods as $p)
                            <option value="{{ $p }}" {{ request('period') == $p ? 'selected' : '' }}>{{ $p }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 mb-3">
                    <label class="fw-bold my-2">{{ _lang('Class') }}</label>
                    <select name="class_id" class="form-select">
                        <option value="">{{ _lang('All') }}</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->class_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 mb-3">
                    <label class="fw-bold my-2">{{ _lang('Status') }}</label>
                    <select name="status" class="form-select">
                        <option value="">{{ _lang('All') }}</option>
                        @foreach (['unpaid', 'partial', 'paid', 'carried', 'cancelled'] as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ _lang(ucfirst($status)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 mb-3">
                    <label class="fw-bold my-2">{{ _lang('Student ID') }}</label>
                    <input type="number" name="student_id" class="form-control" value="{{ request('student_id') }}">
                </div>
                <div class="col-lg-2 mb-3">
                    <button class="btn btn-primary w-100">{{ _lang('Filter') }}</button>
                </div>
                <div class="col-lg-2 mb-3 text-end">
                    <div class="fs-7 text-muted">{{ _lang('Invoices') }}: {{ $summary['count'] }}</div>
                    <div class="fw-bold text-danger">{{ _lang('Remaining') }}: {{ format_currency($summary['due']) }}</div>
                    <div class="fw-bold text-info">{{ _lang('Previous Balance included') }}: {{ format_currency($summary['previous'] ?? 0) }}</div>
                    <div class="fw-bold text-success">{{ _lang('Paid') }}: {{ format_currency($summary['paid']) }}</div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-row-dashed align-middle gy-3">
                <thead>
                    <tr class="fw-bold text-muted">
                        <th>{{ _lang('Invoice') }}</th>
                        <th>{{ _lang('Student') }}</th>
                        <th>{{ _lang('Month') }}</th>
                        <th>{{ _lang('Due date') }}</th>
                        <th class="text-end">{{ _lang('Previous Balance') }}</th>
                        <th class="text-end">{{ _lang('Total') }}</th>
                        <th class="text-end">{{ _lang('Paid') }}</th>
                        <th class="text-end">{{ _lang('Remaining') }}</th>
                        <th>{{ _lang('Status') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $invoice)
                        <tr>
                            <td class="fw-bold">{{ $invoice->invoice_no }}</td>
                            <td>
                                {{ $invoice->student?->first_name }} {{ $invoice->student?->last_name }}
                                <div class="fs-8 text-muted">ID {{ $invoice->student_id }}</div>
                            </td>
                            <td>{{ $invoice->periodLabel() }}</td>
                            <td>{{ $invoice->due_date?->format('d M Y') ?? '-' }}</td>
                            <td class="text-end">{{ (float) ($invoice->previous_balance_total ?? 0) > 0 ? format_currency($invoice->previous_balance_total) : '-' }}</td>
                            <td class="text-end">{{ format_currency($invoice->total) }}</td>
                            <td class="text-end">{{ format_currency($invoice->paid_total) }}</td>
                            <td class="text-end fw-bold {{ $invoice->status === 'carried' ? 'text-muted' : 'text-danger' }}">{{ $invoice->status === 'carried' ? _lang('Carried Forward') : format_currency($invoice->due_total) }}</td>
                            <td><span class="badge bg-{{ $invoice->statusBadge() }}">{{ $invoice->statusLabel() }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('fee-invoices.show', $invoice->id) }}" class="btn btn-sm btn-primary">{{ _lang('View') }}</a>
                                <a href="{{ route('fee-invoices.edit', $invoice->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-10">
                                {{ _lang('No invoice yet. Create fee plans, then use Generate now.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $invoices->links() }}
        </div>
    </div>
@endsection
