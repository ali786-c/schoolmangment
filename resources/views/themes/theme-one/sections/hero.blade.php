@php
    $heroSlides = collect($data['banners'] ?? [])->filter(function ($banner) {
        return $banner->image && file_exists(public_path('storage/banners/' . $banner->image));
    });
@endphp

<section class="hero hero--pillars" data-hero-slider>
    @foreach ($heroSlides as $i => $slide)
        <div class="hero__bg" data-hero-slide
            style="background-image:url('{{ asset('storage/banners/' . $slide->image) }}'); opacity: {{ $i === 0 ? '.3' : '0' }}; transition: opacity .8s ease;">
        </div>
    @endforeach

    <div class="wrap hero-pillars">
        <figure class="hero-person">
            <img src="{{ asset('assets/theme/principal.webp') }}" alt="Principal Miss Azra Israr Mughal">
            <figcaption>
                <span class="hero-person__role">Principal</span>
                <b>Miss Azra Israr Mughal</b>
                <a href="tel:03325146697">0332-5146697</a>
            </figcaption>
        </figure>

        <div class="hero-main">
            <div class="hero-bismillah" dir="rtl">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
            <h1>Nurturing Minds with <em>Faith, Knowledge</em> &amp; Modern Skills</h1>
            <p class="hero__lede">
                Welcome to <b>AL ISLAM EDUCATIONAL COMPLEX</b> — an integrated center of excellence uniting a complete
                <b class="gold">English Medium School</b>, a dedicated <b class="gold">Girls' Madrisa</b>,
                and an evening <b class="gold">Academic &amp; Computer Training Academy</b>.
            </p>
            <div class="hero__actions">
                @if ($admissionEnabled)
                    <a href="{{ route('admission-form-page') }}" class="btn btn--gold">Online Admission</a>
                @endif
                <a href="{{ route('contact') }}" class="btn btn--teal">Generate Fee Challan</a>
                <a href="{{ route('result-page') }}" class="btn btn--outline">Check Results</a>
            </div>
        </div>

        <aside class="hero-pillars-card">
            <div class="hero-pillars-card__head">
                <div>
                    <h3>Three Pillars of Education</h3>
                    <p>Under One Disciplined Campus</p>
                </div>
                <span>Morning &amp; Evening</span>
            </div>
            <div class="pillar">
                <b>1. English Medium School</b>
                <p>Play Group to 5th (Co-Education) • 6th to 10th (Only for Girls)</p>
            </div>
            <div class="pillar">
                <b>2. Girls' Madrisa Wing (Exclusively Girls)</b>
                <p>Nazra, Hifz, Aama, Khasa, Aliya &amp; Almiya (Awal &amp; Doyam)</p>
            </div>
            <div class="pillar">
                <b>3. Coaching &amp; IT Academy</b>
                <p>Up to Matric Full Coaching • 3-Month Computer Course (Male &amp; Female)</p>
            </div>
        </aside>

        <figure class="hero-person">
            <img src="{{ asset('assets/theme/organizer.webp') }}" alt="Organizer Israr Mughal">
            <figcaption>
                <span class="hero-person__role">Organizer</span>
                <b>Israr Mughal</b>
                <a href="tel:03134072805">0313-4072805</a>
            </figcaption>
        </figure>
    </div>
</section>
