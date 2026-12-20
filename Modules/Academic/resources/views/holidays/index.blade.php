@extends('layouts.backend')
@section('page_title_breadcrumb') Holidays Calendar @endsection
@section('content')
<div class="card p-4">
<h3>Holidays Calendar</h3>
<p>Sunday har haftay khud Holiday show hoga. Govt holidays neechay add karo, Eid waghera ki dates bhi yahin add hongi. Attendance mein holiday walay din sab khud Holiday select ho jayenge.</p>
<form method="post" action="{{ route('holidays.store') }}" class="row g-2 mb-4">@csrf
<div class="col-md-4"><input type="date" name="date" class="form-control" required></div>
<div class="col-md-6"><input type="text" name="title" class="form-control" placeholder="Holiday name, masalan Eid ul Fitr" required></div>
<div class="col-md-2"><button class="btn btn-primary w-100">Add Holiday</button></div>
</form>
<table class="table"><thead><tr><th>Date</th><th>Day</th><th>Holiday</th><th></th></tr></thead><tbody>
@foreach($holidays as $h)
<tr><td>{{ \Carbon\Carbon::parse($h->date)->format('d M Y') }}</td><td>{{ \Carbon\Carbon::parse($h->date)->format('l') }}</td><td>{{ $h->title }}</td>
<td><form method="post" action="{{ route('holidays.destroy',$h->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>
@endforeach
</tbody></table>
</div>
@endsection
