@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Invoice') }} {{ $invoice->invoice_no }}
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-5">
        <a href="{{ route('parent.fees.invoices') }}" class="btn btn-sm btn-light">{{ _lang('Back to invoices') }}</a>
        <button onclick="window.print()" class="btn btn-sm btn-primary">
            <i class="fa fa-print"></i> {{ _lang('Print / Save PDF') }}
        </button>
    </div>

    @include('finance::invoices.partials.document', ['invoice' => $invoice, 'student' => $student])
@endsection
