@php
    // ---------------------------------------------------------------
    // Branding for the public website. Shared by AppServiceProvider's view
    // composer (themes.*) so pages and sections can use it too; the null
    // coalescing here only guards against a composer-less render.
    // ---------------------------------------------------------------
    $siteName = $siteName ?? 'Al Islam Educational Complex';
    $siteTagline = $siteTagline ?? 'Sharifabad, Islamabad';
    $siteAddress = $siteAddress ?? 'Main Road, Neelam Town, Sharifabad, Islamabad';
    $sitePhone = $sitePhone ?? '';
    $siteEmail = $siteEmail ?? '';
    $siteOfficeHours = $siteOfficeHours ?? '8:00 AM – 2:00 PM';
    $sitePrincipal = $sitePrincipal ?? '';
    $siteOrganizer = $siteOrganizer ?? '';

    $crestUrl = $crestUrl ?? asset('assets/theme/crest.svg');
    $brandMarkUrl = $brandMarkUrl ?? $crestUrl;
    $hasLogo = $hasLogo ?? false;
    $hasFooterLogo = $hasFooterLogo ?? false;
    $footerLogoFile = $footerLogoFile ?? null;
    $navPages = $navPages ?? collect();
    $admissionEnabled = $admissionEnabled ?? false;
    $resultEnabled = $resultEnabled ?? false;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b2138">

    <title>@yield('title', $settings['site_title'] ?? $siteName)</title>
    <meta name="description"
        content="@yield('meta_description', $settings['meta_description'] ?? ($siteName . ' — quality education from Play Group to Matric in Sharifabad, Islamabad.'))">
    <meta name="keywords" content="{{ $settings['meta_keywords'] ?? '' }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="@yield('title', $settings['site_title'] ?? $siteName)">
    <meta property="og:description"
        content="@yield('meta_description', $settings['meta_description'] ?? $siteName)">

    @include('themes.theme-one.partials.styles')
</head>

<body>
    <a href="#main" class="skip-link">Skip to content</a>

    @include('themes.theme-one.partials.notice-bar')
    @include('themes.theme-one.partials.header')

    <main id="main">
        @yield('content')
    </main>

    @include('themes.theme-one.partials.footer')
    @include('themes.theme-one.partials.scripts')
    @yield('scripts')
</body>

</html>
