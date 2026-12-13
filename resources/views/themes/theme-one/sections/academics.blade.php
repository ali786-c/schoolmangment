@php
    $programmes = [
        [
            'stage' => 'Early Years',
            'title' => 'Play Group · Nursery · Prep',
            'text' =>
                'A warm, play-based start where children build language, number sense and confidence through stories, songs and structured activity.',
            'meta' => 'Ages 3–5 · Small groups',
            'icon' => 'fa-solid fa-shapes',
        ],
        [
            'stage' => 'Primary',
            'title' => 'Class 1 – Class 5',
            'text' =>
                'English, Urdu, Mathematics, Islamiyat, General Science and Computer, taught with weekly assessment and reading practice.',
            'meta' => 'Ages 6–10 · Foundation years',
            'icon' => 'fa-solid fa-pencil',
        ],
        [
            'stage' => 'Middle',
            'title' => 'Class 6 – Class 8',
            'text' =>
                'Subject-specialist teaching with lab work, project assignments and exam technique, preparing students for board-level study.',
            'meta' => 'Ages 11–13 · Subject specialists',
            'icon' => 'fa-solid fa-flask',
        ],
        [
            'stage' => 'Secondary',
            'title' => 'Class 9 – Class 10 (Matric)',
            'text' =>
                'Complete Matric preparation with Science and Arts groups, past-paper practice, tests and result-focused revision.',
            'meta' => 'Ages 14–15 · Board preparation',
            'icon' => 'fa-solid fa-graduation-cap',
        ],
    ];
@endphp

<section class="section" id="academics">
    <div class="wrap">
        <div class="section-head section-head--center" data-reveal>
            <span class="eyebrow">Academics</span>
            <h2 class="section-title">From first steps to Matric</h2>
            <p class="section-lede">
                A continuous academic path under one roof — so your child never has to change
                schools to keep progressing.
            </p>
        </div>

        <div class="grid grid--4">
            @foreach ($programmes as $programme)
                <article class="program" data-reveal>
                    <div class="program__icon"><i class="{{ $programme['icon'] }}"></i></div>
                    <span class="program__stage">{{ $programme['stage'] }}</span>
                    <h3>{{ $programme['title'] }}</h3>
                    <p>{{ $programme['text'] }}</p>
                    <div class="program__meta">
                        <i class="fa-regular fa-clock"></i>
                        {{ $programme['meta'] }}
                    </div>
                </article>
            @endforeach
        </div>

        <div style="display:flex; flex-wrap:wrap; gap:14px; justify-content:center; margin-top:40px;">
            <a href="{{ route('contact') }}" class="btn btn--navy">
                <i class="fa-solid fa-map-location-dot"></i> Visit the Campus
            </a>
            @if ($admissionEnabled)
                <a href="{{ route('admission-form-page') }}" class="btn btn--outline-dark">
                    <i class="fa-solid fa-file-pen"></i> Admission Form
                </a>
            @endif
        </div>
    </div>
</section>
