@extends('layouts.backend')
@section('page_title_breadcrumb') {{ $title }} @endsection
@section('content')
<div class="card p-4">
<h3>{{ $title }}</h3>
<p>Login number and password list. Edit one by one, set one default password for all, or export and import through Excel.</p>
@if($summary)
<div class="alert alert-info">Imported: {{ $summary['imported'] }}, Skipped: {{ $summary['skipped'] }}, Failed: {{ $summary['failed'] }}
@foreach($summary['details'] as $d)<div>{{ $d }}</div>@endforeach</div>
@endif
<div class="d-flex flex-wrap gap-2 mb-3">
@if($type==='student')
<form method="get" class="d-flex gap-2">
<select name="class_id" class="form-select"><option value="">All Classes</option>
@foreach($classes as $c)<option value="{{ $c->id }}" @selected($classId==$c->id)>{{ $c->class_name }}</option>@endforeach</select>
<button class="btn btn-primary">Filter</button></form>
@endif
<a class="btn btn-success" href="{{ route($type.'-logins.export',['class_id'=>$classId]) }}">Export Excel</a>
<form method="post" action="{{ route($type.'-logins.import') }}" enctype="multipart/form-data" class="d-flex gap-2">@csrf
<input type="file" name="file" accept=".xlsx,.csv" class="form-control" required>
<button class="btn btn-warning">Import Excel</button></form>
<form method="post" action="{{ route($type.'-logins.set-all') }}" class="d-flex gap-2">@csrf
<input type="hidden" name="class_id" value="{{ $classId }}">
<input name="password" value="123456" class="form-control" style="width:120px" required>
<button class="btn btn-danger">Set Default Password For All</button></form>
</div>
<table class="table"><thead><tr><th>Name</th><th>{{ $type==='student'?'Class':'Type' }}</th><th>Roll</th><th>Login Number</th><th>Password</th><th></th></tr></thead><tbody>
@forelse($rows as $row)
<tr><form method="post" action="{{ route($type.'-logins.update') }}">@csrf
<input type="hidden" name="id" value="{{ $row->id }}"><input type="hidden" name="tbl" value="{{ $row->tbl ?? '' }}">
<td>{{ $row->name }}</td><td>{{ $row->class_name }}</td><td>{{ $row->roll }}</td>
<td><input name="login" value="{{ $row->login ?: $row->record_phone }}" class="form-control" required></td>
<td><input name="password" value="{{ $row->password }}" class="form-control" required></td>
<td><button class="btn btn-sm btn-primary">Save</button></td></form></tr>
@empty<tr><td colspan="6">No records found.</td></tr>@endforelse
</tbody></table>
</div>
@endsection
