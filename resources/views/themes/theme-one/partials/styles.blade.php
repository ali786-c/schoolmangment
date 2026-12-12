{{--
    Public website <head> assets.
    Offline-safe: local fonts + Font Awesome + the theme stylesheet only.
    Tailwind is intentionally not loaded here — the public theme ships its own
    self-contained stylesheet (public/assets/theme/site.css).
--}}
@include('partials.local-assets.head', ['font' => 'poppins', 'skipTailwind' => true])

<link rel="stylesheet" href="{{ asset('assets/theme/site.css') }}?v={{ @filemtime(public_path('assets/theme/site.css')) }}">

@if ($hasLogo ?? false)
    <link rel="icon" type="image/png"
        href="{{ asset('storage/institute_image_settings/' . $instituteImage->favicon) }}">
@else
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/theme/crest.svg') }}">
@endif

<style>
    /* Serif display fallback: only used if a local serif font is present. */
    :root {
        --brand-navy: #0b2138;
        --brand-gold: #c9a227;
    }

    body {
        font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }
</style>
