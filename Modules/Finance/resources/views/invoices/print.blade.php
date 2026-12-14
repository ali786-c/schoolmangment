<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_no }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #222; margin: 24px; }
        table { width: 100%; border-collapse: collapse; }
        .bordered th, .bordered td { border: 1px solid #ccc; padding: 6px 8px; }
        .bordered thead th { background: #f4f4f4; text-align: left; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        .muted { color: #777; }
        .header { display: flex; justify-content: space-between; margin-bottom: 18px; }
        .title { font-size: 18px; font-weight: bold; text-transform: uppercase; }
        .no-print { margin-top: 20px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <img src="{{ get_logo() }}" alt="" style="max-height:56px">
            <div class="fw-bold" style="font-size:15px">{{ get_option('school_name') }}</div>
            <div class="muted">{{ get_option('address') }}</div>
            <div class="muted">{{ get_option('phone') }} {{ get_option('email') }}</div>
        </div>
        <div class="text-end">
            <div class="title">{{ _lang('Fee Invoice') }}</div>
            <div>{{ $invoice->invoice_no }}</div>
            <div class="muted">{{ $invoice->periodLabel() }}</div>
        </div>
    </div>

    <table style="margin-bottom:14px">
        <tr>
            <td>
                <div><span class="fw-bold">{{ _lang('Student') }}:</span> {{ trim(($student->first_name ?? '').' '.($student->last_name ?? '')) }}</div>
                <div><span class="fw-bold">{{ _lang('Roll') }}:</span> {{ $student?->studentSession?->roll ?? '-' }}</div>
                <div><span class="fw-bold">{{ _lang('Class') }}:</span> {{ $student?->studentSession?->class?->class_name ?? '-' }}
                    {{ $student?->studentSession?->section?->section_name ? '/ '.$student->studentSession->section->section_name : '' }}</div>
            </td>
            <td class="text-end">
                <div><span class="fw-bold">{{ _lang('Invoice date') }}:</span> {{ $invoice->issue_date?->format('d M Y') }}</div>
                <div><span class="fw-bold">{{ _lang('Due date') }}:</span> {{ $invoice->due_date?->format('d M Y') ?? '-' }}</div>
                <div><span class="fw-bold">{{ _lang('Status') }}:</span> {{ $invoice->statusLabel() }}</div>
            </td>
        </tr>
    </table>

    <table class="bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>{{ _lang('Fee item') }}</th>
                <th class="text-end">{{ _lang('Amount') }}</th>
                <th class="text-end">{{ _lang('Waiver') }}</th>
                <th class="text-end">{{ _lang('Fine') }}</th>
                <th class="text-end">{{ _lang('Paid') }}</th>
                <th class="text-end">{{ _lang('Due') }}</th>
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

    <table style="margin-top:12px">
        <tr>
            <td class="muted">{{ _lang('This is a computer generated invoice.') }}</td>
            <td class="text-end fw-bold">{{ _lang('Balance due') }}: {{ format_currency($invoice->due_total) }}</td>
        </tr>
    </table>

    <div class="no-print">
        <button onclick="window.print()">{{ _lang('Print / Save PDF') }}</button>
    </div>
    <script>window.addEventListener('load', function () { window.print(); });</script>
</body>
</html>
