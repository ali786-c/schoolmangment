@extends('layouts.backend')
@section('page_title_breadcrumb') {{ $invoice ? 'Edit Invoice '.$invoice->invoice_no : 'Create Invoice' }} @endsection
@section('content')
<div class="card"><div class="card-body">
<form method="post" action="{{ $invoice ? route('fee-invoices.update',$invoice->id) : route('fee-invoices.store') }}">@csrf
<div class="row">
<div class="col-md-4 mb-3"><label class="fw-bold">Student</label>
@if($invoice)<input class="form-control" value="{{ $invoice->student?->first_name }} {{ $invoice->student?->last_name }}" disabled>
@else<select name="student_id" class="form-select" data-control="select2" required><option value="">Select student</option>
@foreach($students as $st)<option value="{{ $st->id }}">{{ $st->first_name }} {{ $st->last_name }} (ID {{ $st->id }})</option>@endforeach</select>@endif</div>
<div class="col-md-3 mb-3"><label class="fw-bold">Month</label><input type="month" name="period" class="form-control" value="{{ old('period',$invoice->period ?? $currentPeriod) }}" required></div>
<div class="col-md-3 mb-3"><label class="fw-bold">Due Date</label><input type="date" name="due_date" class="form-control" value="{{ old('due_date', isset($invoice) && $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '') }}" required></div>
<div class="col-md-2 mb-3"><label class="fw-bold">Note</label><input name="note" class="form-control" value="{{ old('note',$invoice->note ?? '') }}"></div>
</div>
<table class="table"><thead><tr><th>Item Name</th><th>Amount</th><th>Waiver</th><th>Fine</th><th></th></tr></thead>
<tbody id="items">
@php $rows = $invoice ? $invoice->items : collect([(object)['id'=>'','name'=>'Monthly Fee','amount'=>'','waiver'=>0,'fine'=>0]]); @endphp
@foreach($rows as $i=>$item)
<tr><td><input type="hidden" name="items[{{ $i }}][id]" value="{{ $item->id }}"><input name="items[{{ $i }}][name]" class="form-control" value="{{ $item->name }}" required></td>
<td><input type="number" step="0.01" min="0" name="items[{{ $i }}][amount]" class="form-control" value="{{ $item->amount }}" required></td>
<td><input type="number" step="0.01" min="0" name="items[{{ $i }}][waiver]" class="form-control" value="{{ $item->waiver ?? 0 }}"></td>
<td><input type="number" step="0.01" min="0" name="items[{{ $i }}][fine]" class="form-control" value="{{ $item->fine ?? 0 }}"></td>
<td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()">Remove</button></td></tr>
@endforeach
</tbody></table>
<button type="button" class="btn btn-light" id="addItem">Add Item</button>
<button class="btn btn-primary">{{ $invoice ? 'Save Changes' : 'Create Invoice' }}</button>
<a href="{{ route('fee-invoices.index') }}" class="btn btn-light">Back</a>
</form></div></div>
<script>
var idx={{ count($rows) }};
document.getElementById('addItem').onclick=function(){
 var tr=document.createElement('tr');
 tr.innerHTML='<td><input name="items['+idx+'][name]" class="form-control" required></td><td><input type="number" step="0.01" min="0" name="items['+idx+'][amount]" class="form-control" required></td><td><input type="number" step="0.01" min="0" name="items['+idx+'][waiver]" class="form-control" value="0"></td><td><input type="number" step="0.01" min="0" name="items['+idx+'][fine]" class="form-control" value="0"></td><td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest(\'tr\').remove()">Remove</button></td>';
 document.getElementById('items').appendChild(tr); idx++;
};
</script>
@endsection
