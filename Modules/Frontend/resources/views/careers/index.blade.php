@extends('layouts.backend')
@section('page_title_breadcrumb') {{ _lang('Career Applications') }} @endsection
@section('content')
<div class="row"><div class="col-lg-12">
@if($applications->isEmpty())<p>No career applications yet.</p>@else
<table class="table table-bordered">
<thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Position</th><th>Message</th><th>CV</th><th>Date</th><th>Status</th></tr></thead>
<tbody>
@foreach($applications as $app)
<tr>
<td>{{ $app->name }}</td><td>{{ $app->email }}</td><td>{{ $app->phone }}</td>
<td>{{ $app->position }}</td><td>{{ $app->message }}</td>
<td>@if($app->cv_path)<a href="{{ asset('storage/'.$app->cv_path) }}" target="_blank">Download CV</a>@endif</td>
<td>{{ $app->created_at }}</td>
<td>@if($app->is_seen) Seen @else <form method="POST" action="{{ route('career-applications.seen', $app->id) }}">@csrf<button class="btn btn-sm btn-primary">Mark Seen</button></form> @endif</td>
</tr>
@endforeach
</tbody></table>
@endif
</div></div>
@endsection
