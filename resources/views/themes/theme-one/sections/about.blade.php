@php
    $about = $data['about'] ?? null;
    $aboutImage =
        $about && $about->image && file_exists(public_path('storage/about_us/' . $about->image))
            ? asset('storage/about_us/' . $about->image)
            : null;
@endphp

{{-- =========================================================
     ABOUT
========================================================== --}}
<section class="section" id="about">
    <div class="wrap">
        <div class="split">
            <div data-reveal>
                <div class="media-frame">
                    @if ($aboutImage)
                        <img src="{{ $aboutImage }}" alt="{{ $about->title }}">
                    @else
                        <img class="media-frame__crest" src="{{ $crestUrl }}" alt="{{ $siteName }} crest">
                    @endif

                    <div class="media-frame__badge">
                        <i class="fa-solid fa-quote-left"></i>
                        <span>
                            {{ $settings['about_badge'] ?? 'A safe, disciplined and caring campus where every child is known by name.' }}
                        </span>
                    </div>
                </div>
            </div>

            <div data-reveal>
                <span class="eyebrow">About Our School</span>
                <h2 class="section-title">
                    {{ $about->title ?? 'Welcome to ' . $siteName }}
                </h2>

                <div class="prose" style="margin-top: 18px;">
                    @if (!empty($about->description))
                        {!! $about->description !!}
                    @else
                        <p>
                            {{ $siteName }} is a community school serving families in Neelam Town and
                            Sharifabad, Islamabad. We combine a strong academic programme with
                            character building, so children leave us prepared for the board
                            examinations and for life beyond the classroom.
                        </p>
                    @endif
                </div>

                {{-- Only render the fallback checklist when the stored about
                     text does not already contain its own list — otherwise the
                     same four points appeared twice (seeded <ul> + this list). --}}
                @if (empty($about->description) || strpos($about->description, '<li') === false)
                    <ul class="checklist">
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Qualified, subject-specialist teachers for every class level.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Small class groups with regular parent–teacher communication.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Islamic values, discipline and co-curricular activities side by side.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-circle-check"></i>
                            <span>
                                Office open {{ $siteOfficeHours }} — visit us at {{ $siteAddress }}.
                            </span>
                        </li>
                    </ul>
                @endif

                <a href="{{ route('contact') }}" class="btn btn--navy">
                    <i class="fa-solid fa-phone"></i> Talk to the Office
                </a>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     WHY CHOOSE US
========================================================== --}}
@if (($data['whyChooseUs'] ?? collect())->count())
    <section class="section section--cream" id="why-us">
        <div class="wrap">
            <div class="section-head section-head--center" data-reveal>
                <span class="eyebrow">Why Parents Choose Us</span>
                <h2 class="section-title">An environment built for learning</h2>
                <p class="section-lede">
                    Four things families tell us again and again when they visit our campus.
                </p>
            </div>

            <div class="grid grid--4">
                @foreach ($data['whyChooseUs'] as $item)
                    @php
                        $iconImage =
                            $item->icon && file_exists(public_path('storage/why_choose_us/' . $item->icon))
                                ? asset('storage/why_choose_us/' . $item->icon)
                                : null;
                        $fallbackIcons = [
                            'fa-solid fa-chalkboard-user',
                            'fa-solid fa-user-graduate',
                            'fa-solid fa-flask',
                            'fa-solid fa-heart',
                        ];
                    @endphp

                    <article class="card feature" data-reveal>
                        <div class="feature__icon">
                            @if ($iconImage)
                                <img src="{{ $iconImage }}" alt="">
                            @else
                                <i class="{{ $fallbackIcons[$loop->index % count($fallbackIcons)] }}"></i>
                            @endif
                        </div>

                        <h3>{{ $item->title }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($item->description), 130) }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
