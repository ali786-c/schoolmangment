@extends('layouts.backend')
@section('page_title_breadcrumb') Fee Structure @endsection
@section('content')
<div class="card p-4">
<h3>Fee Structure</h3>
<p>School classes, Madrasa aur Academy ki fees yahan add karo. Ye fees website ke Fee Structure page par show hongi.</p>
<form method="post" action="{{ route('fee-structures.store') }}" class="row g-2 mb-4">@csrf
<div class="col-md-2"><select name="category" class="form-select" required><option>School</option><option>Madrasa</option><option>Academy</option></select></div>
<div class="col-md-3"><input name="class_name" class="form-control" placeholder="Class / Course, masalan Class 1" required></div>
<div class="col-md-2"><input name="amount" type="number" min="0" step="0.01" class="form-control" placeholder="Amount Rs." required></div>
<div class="col-md-2"><select name="period" class="form-select"><option>Monthly</option><option>Yearly</option><option>Admission</option></select></div>
<div class="col-md-2"><input name="note" class="form-control" placeholder="Note (optional)"></div>
<div class="col-md-1"><button class="btn btn-primary w-100">Add</button></div>
</form>
<table class="table"><thead><tr><th>Category</th><th>Class / Course</th><th>Fee</th><th>Period</th><th>Note</th><th>Action</th></tr></thead><tbody>
@forelse($fees as $fee)
<tr>
<form method="post" action="{{ route('fee-structures.update',$fee->id) }}">@csrf @method('PUT')
<td><select name="category" class="form-select form-select-sm">@foreach(['School','Madrasa','Academy'] as $c)<option @if($fee->category==$c) selected @endif>{{ $c }}</option>@endforeach</select></td>
<td><input name="class_name" value="{{ $fee->class_name }}" class="form-control form-control-sm"></td>
<td><input name="amount" type="number" min="0" step="0.01" value="{{ $fee->amount }}" class="form-control form-control-sm"></td>
<td><select name="period" class="form-select form-select-sm">@foreach(['Monthly','Yearly','Admission'] as $p)<option @if($fee->period==$p) selected @endif>{{ $p }}</option>@endforeach</select></td>
<td><input name="note" value="{{ $fee->note }}" class="form-control form-control-sm"></td>
<td class="d-flex gap-1"><button class="btn btn-sm btn-success">Save</button></form>
<form method="post" action="{{ route('fee-structures.destroy',$fee->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td>
</tr>
@empty<tr><td colspan="6">Abhi koi fee add nahi hui.</td></tr>@endforelse
</tbody></table>
</div>
@endsection
