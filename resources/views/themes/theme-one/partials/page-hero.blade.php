{{--
    Inner page banner.
    Usage:
        @include('themes.theme-one.partials.page-hero', [
            'pageTitle' => 'About Us',
            'pageLede'   => 'Optional supporting line',
            'crumb'      => 'About',
        ])
--}}
<section class="page-hero">
    <div class="wrap page-hero__inner">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <i class="fa-solid fa-chevron-right"></i>
            @if (!empty($crumbParent))
                <a href="{{ $crumbParentUrl ?? url('/') }}">{{ $crumbParent }}</a>
                <i class="fa-solid fa-chevron-right"></i>
            @endif
            <span>{{ $crumb ?? ($pageTitle ?? 'Page') }}</span>
        </nav>

        <h1>{{ $pageTitle ?? '' }}</h1>

        @if (!empty($pageLede))
            <p>{{ $pageLede }}</p>
        @endif
    </div>
</section>
