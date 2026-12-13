@php
    // Banner images that actually exist on disk — never render a broken <img>.
    $heroSlides = collect($data['banners'] ?? [])->filter(function ($banner) {
        return $banner->image && file_exists(public_path('storage/banners/' . $banner->image));
    });

    $heroTitle = trim((string) ($settings['hero_title'] ?? ''));
    $heroLede = trim((string) ($settings['hero_subtitle'] ?? ''));
    $heroBadge = trim((string) ($settings['hero_badge'] ?? ''));
@endphp

<section class="hero" data-hero-slider>
    @foreach ($heroSlides as $i => $slide)
        <div class="hero__bg" data-hero-slide
            style="background-image:url('{{ asset('storage/banners/' . $slide->image) }}'); opacity: {{ $i === 0 ? '.3' : '0' }}; transition: opacity .8s ease;">
        </div>
    @endforeach

    <div class="wrap hero__inner">
        <div class="hero__content">
            <span class="hero__eyebrow">
                <i class="fa-solid fa-graduation-cap"></i>
                {{ $heroBadge ?: 'Admissions Open ' . date('Y') . '–' . (date('Y') + 1) }}
            </span>

            @if ($heroTitle)
                <h1>{!! $heroTitle !!}</h1>
            @else
                <h1>Building Character,<br>Delivering <em>Academic Excellence</em></h1>
            @endif

            <p class="hero__lede">
                {{ $heroLede ?: $siteName . ' nurtures confident, disciplined learners from Play Group to Matric — through strong academics, Islamic values and individual attention in the heart of Sharifabad, Islamabad.' }}
            </p>

            <div class="hero__actions">
                @if ($admissionEnabled)
                    <a href="{{ route('admission-form-page') }}" class="btn btn--gold">
                        <i class="fa-solid fa-pen-to-square"></i> Apply for Admission
                    </a>
                @endif
                <a href="{{ url('/') }}#academics" class="btn btn--outline">
                    <i class="fa-solid fa-book-open"></i> Our Programmes
                </a>
            </div>

            @if ($heroSlides->count() > 1)
                <div class="hero__slider-nav">
                    @foreach ($heroSlides as $i => $slide)
                        <button type="button" class="hero__dot {{ $i === 0 ? 'is-active' : '' }}"
                            data-hero-dot aria-label="Banner {{ $i + 1 }}"></button>
                    @endforeach
                </div>
            @endif

            <div class="hero__trust">
                <span><i class="fa-solid fa-shield-halved"></i> Safe, disciplined campus</span>
                <span><i class="fa-solid fa-mosque"></i> Islamic values &amp; character</span>
                <span><i class="fa-solid fa-phone"></i> Office {{ $siteOfficeHours }}</span>
            </div>
        </div>

        {{-- School details card — real contact info, not decorative --}}
        <aside class="hero__card">
            <img class="hero__crest" src="{{ $crestUrl }}" alt="{{ $siteName }} crest">

            <h3>{{ $siteName }}</h3>
            <p>Play Group to Matric · Sharifabad, Islamabad</p>

            <div class="hero__facts">
                @if ($sitePrincipal)
                    <div class="hero__fact">
                        <i class="fa-solid fa-user-tie"></i>
                        <div>
                            <b>Principal</b>
                            <span>{{ $sitePrincipal }}</span>
                        </div>
                    </div>
                @endif

                @if ($siteOrganizer)
                    <div class="hero__fact">
                        <i class="fa-solid fa-user-shield"></i>
                        <div>
                            <b>Organizer</b>
                            <span>{{ $siteOrganizer }}</span>
                        </div>
                    </div>
                @endif

                <div class="hero__fact">
                    <i class="fa-regular fa-clock"></i>
                    <div>
                        <b>Office Hours</b>
                        <span>{{ $siteOfficeHours }}</span>
                    </div>
                </div>

                <div class="hero__fact">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>
                        <b>Address</b>
                        <span>{{ $siteAddress }}</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</section>
