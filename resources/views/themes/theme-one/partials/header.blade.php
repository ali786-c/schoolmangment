{{-- =========================================================
     TOP BAR — contact strip
========================================================== --}}
<div class="topbar">
    <div class="wrap topbar__inner">
        <div class="topbar__group topbar__group--info">
            @if ($sitePhone)
                <span class="topbar__item">
                    <i class="fa-solid fa-phone"></i>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $sitePhone) }}">{{ $sitePhone }}</a>
                </span>
            @endif

            @if ($siteEmail)
                <span class="topbar__item">
                    <i class="fa-solid fa-envelope"></i>
                    <a href="mailto:{{ $siteEmail }}">{{ $siteEmail }}</a>
                </span>
            @endif

            <span class="topbar__item">
                <i class="fa-regular fa-clock"></i>
                Office: {{ $siteOfficeHours }}
            </span>
        </div>

        <div class="topbar__group">
            <span class="topbar__item">
                <i class="fa-solid fa-location-dot"></i>
                {{ \Illuminate\Support\Str::limit($siteAddress, 44) }}
            </span>

            <div class="topbar__social">
                @if (!empty($settings['facebook_link']))
                    <a href="{{ $settings['facebook_link'] }}" target="_blank" rel="noopener" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                @endif
                @if (!empty($settings['youtube_link']))
                    <a href="{{ $settings['youtube_link'] }}" target="_blank" rel="noopener" aria-label="YouTube">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                @endif
                {{-- Hidden from public theme (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
                @if (!empty($settings['whats_app_link']))
                    <a href="{{ $settings['whats_app_link'] }}" target="_blank" rel="noopener" aria-label="WhatsApp">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                @endif
                --}}
                @if (!empty($settings['linkedin_link']))
                    <a href="{{ $settings['linkedin_link'] }}" target="_blank" rel="noopener" aria-label="LinkedIn">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- =========================================================
     HEADER — brand + primary navigation
========================================================== --}}
<header class="site-header" id="siteHeader">
    <div class="wrap site-header__inner">
        <a href="{{ url('/') }}" class="brand" aria-label="{{ $siteName }} — home">
            <span class="brand__mark">
                <img src="{{ $brandMarkUrl }}" alt="{{ $siteName }} logo">
            </span>
            <span class="brand__text">
                <span class="brand__name">{{ $siteName }}</span>
                <span class="brand__tagline">{{ $siteTagline }}</span>
            </span>
        </a>

        <nav class="site-nav" aria-label="Primary">
            <a href="{{ url('/') }}"
                class="site-nav__link {{ request()->is('/') ? 'is-active' : '' }}">Home</a>

            @if ($navPages->count())
                <div class="has-dropdown">
                    <button type="button" class="site-nav__link">
                        School <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="dropdown">
                        @foreach ($navPages as $navPage)
                            <a href="{{ route('website.page', $navPage->slug) }}">{{ $navPage->title }}</a>
                        @endforeach
                    </div>
                </div>
            @endif

            <a href="{{ url('/') }}#about" class="site-nav__link">About</a>
            <a href="{{ url('/') }}#academics" class="site-nav__link">Academics</a>
            <a href="{{ route('academic-images') }}" class="site-nav__link">Gallery</a>
            <a href="{{ url('/') }}#notices" class="site-nav__link">Notices</a>
            <a href="{{ route('fee-structure') }}" class="site-nav__link {{ request()->routeIs('fee-structure') ? 'is-active' : '' }}">Fee Structure</a>
            <a href="{{ route('result-page') }}" class="site-nav__link">Results</a>
            <a href="{{ route('careers') }}" class="site-nav__link {{ request()->routeIs('careers') ? 'is-active' : '' }}">Careers</a>


            <a href="{{ route('contact') }}"
                class="site-nav__link {{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact</a>
        </nav>

        <div class="header__actions">
            <div class="header__contact">
                <a href="{{ url('/login') }}" class="header__login">Login</a>
                @if ($sitePhone)
                    <div class="header__phone">
                        <i class="fa-solid fa-phone-volume"></i>
                        <div>
                            <b>{{ $sitePhone }}</b>
                            <b><a href="tel:03134072805" style="color:inherit;text-decoration:none;">03134072805</a></b>
                        </div>
                    </div>
                @endif
            </div>

            @if ($admissionEnabled)
                <a href="{{ route('admission-form-page') }}" class="btn btn--gold btn--sm">Apply Now</a>
            @endif

            <button type="button" class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </div>
</header>

{{-- =========================================================
     MOBILE DRAWER
========================================================== --}}
<div class="overlay" id="navOverlay"></div>

<aside class="drawer" id="navDrawer" aria-hidden="true">
    <div class="drawer__head">
        <strong>{{ $siteName }}</strong>
        <button type="button" class="drawer__close" id="navClose" aria-label="Close menu">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'is-active' : '' }}">Home <i class="fa-solid fa-chevron-right"></i></a>
    <a href="{{ url('/') }}#about">About <i class="fa-solid fa-chevron-right"></i></a>
    <a href="{{ url('/') }}#academics">Academics <i class="fa-solid fa-chevron-right"></i></a>
    <a href="{{ route('academic-images') }}">Gallery <i class="fa-solid fa-chevron-right"></i></a>
    <a href="{{ url('/') }}#notices">Notices <i class="fa-solid fa-chevron-right"></i></a>
    <a href="{{ route('fee-structure') }}">Fee Structure <i class="fa-solid fa-chevron-right"></i></a>
    <a href="{{ route('result-page') }}">Results <i class="fa-solid fa-chevron-right"></i></a>
    <a href="{{ route('careers') }}">Careers <i class="fa-solid fa-chevron-right"></i></a>



    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact <i class="fa-solid fa-chevron-right"></i></a>

    <span class="drawer__sub" style="font-weight:700;">School</span>
    @foreach ($navPages as $navPage)
        <a href="{{ route('website.page', $navPage->slug) }}" class="drawer__sub">{{ $navPage->title }}</a>
    @endforeach

    <div class="drawer__phone">
        Call the office
        <b>{{ $sitePhone ?: $siteOfficeHours }}</b>
    </div>

    <a href="{{ url('/login') }}" class="btn btn--gold btn--block" style="margin-top: 18px;">
        <i class="fa-solid fa-right-to-bracket"></i> Portal Login
    </a>
</aside>
