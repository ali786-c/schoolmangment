@extends('themes.theme-one.layouts.app')
@section('title','Library — '.$siteName)
@section('content')
@include('themes.theme-one.partials.page-hero',['pageTitle'=>'Library','pageLede'=>'Read and download books from our school library.','crumb'=>'Library'])
<section class="section"><div class="wrap">
<style>
.lib-filter{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:28px}
.lib-filter input,.lib-filter select{padding:12px 14px;border:1px solid #d8d0b8;border-radius:6px;background:#fff;font:inherit;min-width:220px}
.lib-filter input{flex:1}
.lib-filter button{background:#123524;color:#fff;border:0;border-radius:6px;padding:12px 26px;font-weight:700;cursor:pointer}
.lib-filter button:hover{background:#a9822f}
.lib-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:22px}
.lib-card{background:#fff;border:1px solid #e5e0cf;border-radius:8px;overflow:hidden;display:flex;flex-direction:column}
.lib-cover{height:300px;background:#123524;display:flex;align-items:center;justify-content:center}
.lib-cover img{width:100%;height:100%;object-fit:cover}
.lib-cover svg{width:84px;height:84px;color:#c6a355}
.lib-body{padding:18px;display:flex;flex-direction:column;gap:6px;flex:1}
.lib-cat{color:#a9822f;font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase}
.lib-title{font-family:Georgia,serif;font-size:20px;color:#123524;margin:0}
.lib-author{color:#5b6470;font-size:14px}
.lib-desc{color:#3d4652;font-size:14px;line-height:1.55}
.lib-actions{display:flex;gap:10px;margin-top:auto;padding-top:14px}
.lib-read,.lib-download{flex:1;display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 10px;border-radius:6px;font-weight:700;text-decoration:none;font-size:14px}
.lib-read{background:#123524;color:#fff}
.lib-read:hover{background:#a9822f;color:#fff}
.lib-download{border:2px solid #123524;color:#123524}
.lib-download:hover{background:#123524;color:#fff}
.lib-read svg,.lib-download svg{width:17px;height:17px}
.lib-empty{text-align:center;padding:48px 20px;background:#fff;border:1px solid #e5e0cf;border-radius:8px}
</style>
<form method="get" action="{{ route('library') }}" class="lib-filter">
<input type="search" name="search" value="{{ $search }}" placeholder="Search by title, author or category">
<select name="category">
<option value="">All Categories</option>
@foreach($categories as $cat)<option value="{{ $cat }}" @if($category === $cat) selected @endif>{{ $cat }}</option>@endforeach
</select>
<button type="submit">Search</button>
</form>
@if($books->isEmpty())
<div class="lib-empty">
<h2>No books found</h2>
<p>@if($search || $category)Try a different search or category.@else Books will be added to the library soon.@endif</p>
</div>
@else
<div class="lib-grid">
@foreach($books as $book)
<article class="lib-card">
<div class="lib-cover">
@if($book->cover_path && file_exists(public_path('storage/'.$book->cover_path)))
<img src="{{ asset('storage/'.$book->cover_path) }}" alt="{{ $book->title }} cover" loading="lazy">
@else
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
@endif
</div>
<div class="lib-body">
@if($book->category)<span class="lib-cat">{{ $book->category }}</span>@endif
<h3 class="lib-title">{{ $book->title }}</h3>
@if($book->author)<div class="lib-author">by {{ $book->author }}</div>@endif
@if($book->description)<p class="lib-desc">{{ \Illuminate\Support\Str::limit($book->description, 140) }}</p>@endif
<div class="lib-actions">
<a class="lib-read" href="{{ asset('storage/'.$book->pdf_path) }}" target="_blank" rel="noopener">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
Read</a>
<a class="lib-download" href="{{ asset('storage/'.$book->pdf_path) }}" download>
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
Download</a>
</div>
</div>
</article>
@endforeach
</div>
@endif
</div></section>
@endsection
