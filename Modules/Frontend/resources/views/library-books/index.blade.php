@extends('layouts.backend')
@section('page_title_breadcrumb') Library Books @endsection
@section('content')
<div class="card p-4">
<h3>Library Books</h3>
<p>Add PDF books here. Active books will be shown on the website Library page, where anyone can read or download them.</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<form method="post" action="{{ route('library-books.store') }}" enctype="multipart/form-data" class="row g-2 mb-4">@csrf
<div class="col-md-4"><label class="form-label">Title *</label><input name="title" class="form-control" required value="{{ old('title') }}"></div>
<div class="col-md-3"><label class="form-label">Author</label><input name="author" class="form-control" value="{{ old('author') }}"></div>
<div class="col-md-2"><label class="form-label">Category</label><input name="category" class="form-control" placeholder="e.g. Islamiyat" value="{{ old('category') }}"></div>
<div class="col-md-3"><label class="form-label">Status</label><select name="is_active" class="form-select"><option value="1">Active</option><option value="0">Inactive</option></select></div>
<div class="col-md-6"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea></div>
<div class="col-md-3"><label class="form-label">Cover Image (optional)</label><input type="file" name="cover" accept="image/*" class="form-control"></div>
<div class="col-md-3"><label class="form-label">PDF File * (max 50 MB)</label><input type="file" name="pdf" accept="application/pdf" class="form-control" required></div>
<div class="col-md-12"><button class="btn btn-primary">Add Book</button></div>
</form>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Cover</th><th>Title</th><th>Author</th><th>Category</th><th>Status</th><th>PDF</th><th>Action</th></tr></thead><tbody>
@forelse($books as $book)
<tr>
<td>@if($book->cover_path)<img src="{{ asset('storage/'.$book->cover_path) }}" alt="" style="width:44px;height:60px;object-fit:cover;border-radius:4px">@else<span class="text-muted">No cover</span>@endif</td>
<td><b>{{ $book->title }}</b>@if($book->description)<div class="text-muted small">{{ \Illuminate\Support\Str::limit($book->description, 80) }}</div>@endif</td>
<td>{{ $book->author ?: '-' }}</td>
<td>{{ $book->category ?: '-' }}</td>
<td>@if($book->is_active)<span class="badge bg-success">Active</span>@else<span class="badge bg-secondary">Inactive</span>@endif</td>
<td><a href="{{ asset('storage/'.$book->pdf_path) }}" target="_blank" rel="noopener">Open PDF</a></td>
<td class="d-flex gap-1"><a href="{{ route('library-books.edit', $book->id) }}" class="btn btn-sm btn-primary">Edit</a>
<form method="post" action="{{ route('library-books.destroy', $book->id) }}" onsubmit="return confirm('Delete this book?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td>
</tr>
@empty<tr><td colspan="7">No books added yet.</td></tr>@endforelse
</tbody></table></div>
</div>
@endsection
