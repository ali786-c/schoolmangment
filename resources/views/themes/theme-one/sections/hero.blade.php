@php
    $heroSlides = collect($data['banners'] ?? [])->filter(function ($banner) {
        return $banner->image && file_exists(public_path('storage/banners/' . $banner->image));
    });
    $heroAwards = $data['awards'] ?? collect();
    $awardSlot = function ($category) use ($heroAwards) {
        return collect($heroAwards->get($category, collect()))->first();
    };
@endphp

<section class="hero hero--pillars" data-hero-slider>
    @foreach ($heroSlides as $i => $slide)
        <div class="hero__bg" data-hero-slide
            style="background-image:url('{{ asset('storage/banners/' . $slide->image) }}'); opacity: {{ $i === 0 ? '.3' : '0' }}; transition: opacity .8s ease;">
        </div>
    @endforeach

    <div class="wrap hero-grid">
        <figure class="hero-person hero-area-principal">
            <img src="{{ !empty($settings['principal_photo']) && file_exists(public_path('storage/hero-people/'.$settings['principal_photo'])) ? asset('storage/hero-people/'.$settings['principal_photo']) : asset('assets/theme/principal.webp') }}" alt="Principal Miss Azra Israr Mughal">
            <figcaption>
                <span class="hero-person__role">Principal</span>
                <b>Miss Azra Israr Mughal</b>
                <a href="tel:03325146697">0332-5146697</a>
            </figcaption>
        </figure>

        @foreach (['teacher_of_month' => 'Teacher of the Month', 'teacher_of_year' => 'Teacher of the Year', 'student_of_month' => 'Student of the Month', 'student_of_year' => 'Student of the Year'] as $category => $label)
            @php $award = $awardSlot($category); @endphp
            <figure class="hero-award hero-area-{{ str_replace('_', '-', $category) }}">
                @if ($award && $award->photo && file_exists(public_path('storage/awards/' . $award->photo)))
                    <img src="{{ asset('storage/awards/' . $award->photo) }}" alt="{{ $award->name }}">
                @else
                    <span class="hero-award__empty"><i class="fa-solid fa-trophy"></i></span>
                @endif
                <figcaption>
                    <span>{{ $label }}</span>
                    @if ($award)<b>{{ $award->name }}</b>@endif
                </figcaption>
            </figure>
        @endforeach

        <div class="hero-main hero-area-welcome">
            <div class="hero-bismillah" dir="rtl">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
            <h1>Welcome to Al Islam Educational Complex</h1>
            <p class="hero-pillars-title">Three Pillars of Education</p>
        </div>

        <a class="hero-pillar-box hero-area-pillar1" href="{{ url('/page/madrasa-details') }}">
            <b>Madrasa Jamia Amna</b>
            <p>Only for Girls<br>Hifz, Nazra, Dars e Nizami</p>
            <span class="hero-pillar-more">Details dekhen &rarr;</span>
        </a>
        <a class="hero-pillar-box hero-area-pillar2" href="{{ url('/page/school-details') }}">
            <b>English Medium School</b>
            <p>Play Group to SSC<br>6th to 10th Girls Only</p>
            <span class="hero-pillar-more">Details dekhen &rarr;</span>
        </a>
        <a class="hero-pillar-box hero-area-pillar3" href="{{ url('/page/academy-details') }}">
            <b>Computer Academy</b>
            <p>Basic Computer Courses</p>
            <span class="hero-pillar-more">Details dekhen &rarr;</span>
        </a>

        <figure class="hero-person hero-area-organizer">
            <img src="{{ !empty($settings['organizer_photo']) && file_exists(public_path('storage/hero-people/'.$settings['organizer_photo'])) ? asset('storage/hero-people/'.$settings['organizer_photo']) : asset('assets/theme/organizer.webp') }}" alt="Organizer Israr Mughal">
            <figcaption>
                <span class="hero-person__role">Organizer</span>
                <b>Israr Mughal</b>
                <a href="tel:03134072805">0313-4072805</a>
            </figcaption>
        </figure>

        <div class="hero__actions hero-area-actions">
            @if ($admissionEnabled)
                <a href="{{ route('admission-form-page') }}" class="btn btn--gold">Online Admission</a>
            @endif
            <a href="{{ route('result-page') }}" class="btn btn--outline">Check Results</a>
        </div>
    </div>
</section>
