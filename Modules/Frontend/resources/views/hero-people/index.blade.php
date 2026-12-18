@extends('layouts.backend')
@section('page_title_breadcrumb') {{ _lang('Principal & Organizer Photos') }} @endsection
@section('content')
<div class="row"><div class="col-lg-12">
<form method="POST" action="{{ route('hero-people.update') }}" enctype="multipart/form-data">
@csrf
<div class="form-group">
<label>Principal Photo</label>
@if(!empty($photos['principal_photo']))<div><img src="{{ asset('storage/hero-people/'.$photos['principal_photo']) }}" width="120"></div>@endif
<input type="file" name="principal_photo" class="form-control" accept="image/*">
</div>
<div class="form-group">
<label>Organizer Photo</label>
@if(!empty($photos['organizer_photo']))<div><img src="{{ asset('storage/hero-people/'.$photos['organizer_photo']) }}" width="120"></div>@endif
<input type="file" name="organizer_photo" class="form-control" accept="image/*">
</div>
<button type="submit" class="btn btn-primary">Save Photos</button>
</form>
</div></div>
@endsection
