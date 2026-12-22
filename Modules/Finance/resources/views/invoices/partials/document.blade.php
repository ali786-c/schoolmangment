@php
    $studentName = trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''));
    $roll = $student?->studentSession?->roll;
    $className = $student?->studentSession?->class?->class_name;
    $sectionName = $student?->studentSession?->section?->section_name;
@endphp

<div class="card mb-5">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-5">
            <div class="d-flex align-items-center">
                <img src="{{ get_logo() }}" alt="" style="max-height:60px" class="me-4">
                <div>
                    <div class="fs-3 fw-bold">{{ get_option('school_name') }}</div>
                    <div class="text-muted fs-7">{{ get_option('address') }}</div>
                    <div class="text-muted fs-7">{{ get_option('phone') }} {{ get_option('email') }}</div>
                </div>
            </div>
            <div class="text-end">
                <div class="fs-2 fw-bolder text-uppercase">{{ _lang('Fee Invoice') }}</div>
                <div class="fs-6">{{ $invoice->invoice_no }}</div>
                <div class="text-muted fs-7">{{ $invoice->periodLabel() }}</div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-lg-6">
                <table class="table table-borderless table-sm">
                    <tr><td class="fw-bold">{{ _lang('Student') }}</td><td>{{ $studentName }}</td></tr>
                    <tr><td class="fw-bold">{{ _lang('Roll') }}</td><td>{{ $roll ?? '-' }}</td></tr>
                    <tr><td class="fw-bold">{{ _lang('Class') }}</td><td>{{ $className ?? '-' }} {{ $sectionName ? '/ '.$sectionName : '' }}</td></tr>
                    <tr><td class="fw-bold">{{ _lang('Student ID') }}</td><td>{{ $invoice->student_id }}</td></tr>
                </table>
            </div>
            <div class="col-lg-6">
                <table class="table table-borderless table-sm">
                    <tr><td class="fw-bold">{{ _lang('Invoice date') }}</td><td>{{ $invoice->issue_date?->format('d M Y') }}</td></tr>
                    <tr><td class="fw-bold">{{ _lang('Due date') }}</td><td>{{ $invoice->due_date?->format('d M Y') ?? '-' }}</td></tr>
                    <tr>
                        <td class="fw-bold">{{ _lang('Status') }}</td>
                        <td><span class="badge bg-{{ $invoice->statusBadge() }}">{{ $invoice->statusLabel() }}</span></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="table-responsive mb-5">
            <table class="table table-bordered align-middle">
                <thead class="bg-light">
                    <tr class="fw-bold">
                        <th>#</th>
                        <th>{{ _lang('Fee item') }}</th>
                        <th class="text-end">{{ _lang('Amount') }}</th>
                        <th class="text-end">{{ _lang('Waiver') }}</th>
                        <th class="text-end">{{ _lang('Fine') }}</th>
                        <th class="text-end">{{ _lang('Paid') }}</th>
                        <th class="text-end">{{ _lang('Remaining') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->name }}</td>
                            <td class="text-end">{{ format_currency($item->amount) }}</td>
                            <td class="text-end">{{ format_currency($item->waiver) }}</td>
                            <td class="text-end">{{ format_currency($item->fine) }}</td>
                            <td class="text-end">{{ format_currency($item->paid) }}</td>
                            <td class="text-end">{{ format_currency($item->due) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="2">{{ _lang('Total') }}</td>
                        <td class="text-end">{{ format_currency($invoice->subtotal) }}</td>
                        <td class="text-end">{{ format_currency($invoice->waiver_total) }}</td>
                        <td class="text-end">{{ format_currency($invoice->fine_total) }}</td>
                        <td class="text-end">{{ format_currency($invoice->paid_total) }}</td>
                        <td class="text-end">{{ format_currency($invoice->due_total) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="row">
            <div class="col-lg-7">
                @if ($invoice->note)
                    <div class="text-muted fs-7">{{ _lang('Note') }}: {{ $invoice->note }}</div>
                @endif
                <div class="text-muted fs-8 mt-3">
                    {{ _lang('This is a computer generated invoice.') }}
                </div>
            </div>
            <div class="col-lg-5">
                <table class="table table-borderless table-sm">
                    @if ((float) ($invoice->previous_balance_total ?? 0) > 0)
                        <tr><td>{{ _lang('Previous Balance included') }}</td><td class="text-end">{{ format_currency($invoice->previous_balance_total) }}</td></tr>
                    @endif
                    <tr><td>{{ _lang('Total payable') }}</td><td class="text-end fw-bold">{{ format_currency($invoice->total) }}</td></tr>
                    <tr><td>{{ _lang('Already paid') }}</td><td class="text-end">{{ format_currency($invoice->paid_total) }}</td></tr>
                    <tr class="border-top">
                        <td class="fw-bolder">{{ _lang('Remaining') }}</td>
                        <td class="text-end fw-bolder text-danger">{{ format_currency($invoice->due_total) }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
