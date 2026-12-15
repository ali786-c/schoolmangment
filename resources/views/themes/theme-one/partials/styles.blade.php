{{--
    Public website <head> assets.
    Offline-safe: local fonts + Font Awesome + the theme stylesheet only.
    Tailwind is intentionally not loaded here — the public theme ships its own
    self-contained stylesheet (public/assets/theme/site.css).
--}}
@include('partials.local-assets.head', ['font' => 'inter', 'skipTailwind' => true])

<link rel="stylesheet" href="{{ asset('assets/theme/site.css') }}?v={{ @filemtime(public_path('assets/theme/site.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/theme/site-v2.css') }}?v={{ @filemtime(public_path('assets/theme/site-v2.css')) }}">

@if ($hasLogo ?? false)
    <link rel="icon" type="image/png"
        href="{{ asset('storage/institute_image_settings/' . $instituteImage->favicon) }}">
@else
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/theme/crest.svg') }}">
@endif

<style>
    /* Serif display fallback: only used if a local serif font is present. */
    :root {
        --brand-navy: #123524;
        --brand-gold: #a9822f;
    }

    body {
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }
</style>
