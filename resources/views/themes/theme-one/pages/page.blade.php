@extends('themes.theme-one.layouts.app')

@section('title', ($page->title ?? 'Page') . ' — ' . $siteName)

@section('content')
    @include('themes.theme-one.partials.page-hero', [
        'pageTitle' => $page->title ?? 'Page',
        'crumb' => $page->title ?? 'Page',
        'crumbParent' => 'School',
        'crumbParentUrl' => url('/') . '#about',
    ])

    <section class="section">
        <div class="wrap" style="max-width: 920px;">
            <article class="article">
                @if (!empty($page?->content))
                    <div class="article__body">
                        {!! $page->content !!}
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fa-regular fa-file-lines"></i>
                        <h3>Nothing published yet</h3>
                        <p>This page has no content at the moment. Please check back soon.</p>
                    </div>
                @endif
            </article>

            <div style="margin-top: 28px; display: flex; flex-wrap: wrap; gap: 12px;">
                <a href="{{ url('/') }}" class="btn btn--outline-dark btn--sm">
                    <i class="fa-solid fa-arrow-left"></i> Back to Home
                </a>
                <a href="{{ route('contact') }}" class="btn btn--navy btn--sm">
                    <i class="fa-solid fa-envelope"></i> Contact the Office
                </a>
            </div>
        </div>
    </section>
@endsection
