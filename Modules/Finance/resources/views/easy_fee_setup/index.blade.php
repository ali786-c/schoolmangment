@extends('layouts.backend')
@section('page_title_breadcrumb') Easy Fee Setup @endsection
@section('content')
<div class="card p-5">
<h3>Easy Fee Setup</h3>
<p>Write the fees for every class in one screen and press Save. Monthly Tuition is billed every month from Fee Invoices. Admission and Annual / Exam fees are one-time charges. Transport, Madrasa and Academy fees are saved as optional charges, they are not added to every student automatically. The same fees are shown on the website Fee Structure page.</p>
<form method="post" action="{{ route('easy-fee-setup.store') }}">@csrf
<div class="table-responsive">
<table class="table table-bordered align-middle">
<thead><tr><th>Class</th><th>Monthly Tuition (Rs.)</th><th>Admission Fee, one time (Rs.)</th><th>Annual / Exam Fee (Rs.)</th><th>Transport Fee (Rs.)</th><th>Madrasa Fee (Rs.)</th><th>Academy Fee (Rs.)</th></tr></thead>
<tbody>
@foreach($classes as $class)
@php $s = $saved[$class->id] ?? null; @endphp
<tr><td><b>{{ $class->class_name }}</b></td>
@foreach(['tuition_fee','admission_fee','annual_fee','transport_fee','madrasa_fee','academy_fee'] as $col)
<td><input type="number" min="0" step="1" class="form-control" name="fees[{{ $class->id }}][{{ $col }}]" value="{{ $s ? (int) $s->$col : '' }}" placeholder="0"></td>
@endforeach
</tr>
@endforeach
</tbody></table>
</div>
<div class="row g-3 mt-2">
<div class="col-md-4"><label class="form-label">Orphan concession %</label>
<input type="number" min="0" max="100" step="1" class="form-control" name="orphan_concession_percent" value="{{ (int) $orphanPercent }}"></div>
<div class="col-md-4"><label class="form-label">Disabled concession %</label>
<input type="number" min="0" max="100" step="1" class="form-control" name="disabled_concession_percent" value="{{ (int) $disabledPercent }}"></div>
<div class="col-md-4 d-flex align-items-end"><button class="btn btn-primary w-100">Save All Fees</button></div>
</div>
<p class="text-muted mt-3">Concession applies automatically on invoices for students marked orphan or disabled in the admission form.</p>
</form>
</div>
@endsection
