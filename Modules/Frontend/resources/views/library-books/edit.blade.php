@extends('layouts.backend')
@section('page_title_breadcrumb') Edit Library Book @endsection
@section('content')
<div class="card p-4">
<h3>Edit Book</h3>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<form method="post" action="{{ route('library-books.update', $book->id) }}" enctype="multipart/form-data" class="row g-2">@csrf @method('PUT')
<div class="col-md-4"><label class="form-label">Title *</label><input name="title" class="form-control" required value="{{ old('title', $book->title) }}"></div>
<div class="col-md-3"><label class="form-label">Author</label><input name="author" class="form-control" value="{{ old('author', $book->author) }}"></div>
<div class="col-md-2"><label class="form-label">Category</label><input name="category" class="form-control" value="{{ old('category', $book->category) }}"></div>
<div class="col-md-3"><label class="form-label">Status</label><select name="is_active" class="form-select"><option value="1" @if($book->is_active) selected @endif>Active</option><option value="0" @if(!$book->is_active) selected @endif>Inactive</option></select></div>
<div class="col-md-6"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description', $book->description) }}</textarea></div>
<div class="col-md-3"><label class="form-label">Replace Cover Image</label><input type="file" name="cover" accept="image/*" class="form-control">
@if($book->cover_path)<img src="{{ asset('storage/'.$book->cover_path) }}" alt="" style="width:60px;height:82px;object-fit:cover;border-radius:4px;margin-top:8px">@endif</div>
<div class="col-md-3"><label class="form-label">Replace PDF (max 50 MB)</label><input type="file" name="pdf" accept="application/pdf" class="form-control">
<div class="small mt-2">Current: <a href="{{ asset('storage/'.$book->pdf_path) }}" target="_blank" rel="noopener">{{ $book->pdf_name ?: 'Open PDF' }}</a></div></div>
<div class="col-md-12 d-flex gap-2"><button class="btn btn-primary">Save Book</button><a href="{{ route('library-books.index') }}" class="btn btn-secondary">Back</a></div>
</form>
</div>
@endsection
