@php
    // Client requirement: Welcome ke neeche 3 tabs — Private School, Madrisa, NGO School.
    // Ye content abhi hardcode hai (client ne confirm kiya).
    $streams = [
        [
            'id' => 'private',
            'label' => 'Private School',
            'icon' => 'fa-solid fa-school',
            'title' => 'Play Group to Matric — under one roof',
            'description' =>
                'A complete schooling journey for your child: Play Group to Class 5 is co-educational, ' .
                'and Classes 6 to Matric are exclusively for girls — so every stage gets the right environment.',
            'points' => [
                'PG to 5th — Co-education (boys & girls together)',
                '6th to Matric — Only for girls',
                'Taught by qualified, caring teachers',
                'Strong academics with Islamic values side by side',
            ],
            'note' => 'Admissions open — visit the office (8:00 AM – 2:00 PM) or apply online.',
        ],
        [
            'id' => 'madrisa',
            'label' => 'Madrisa',
            'icon' => 'fa-solid fa-mosque',
            'title' => 'Qur’an, Nazra & Islamic studies',
            'description' =>
                'Alongside modern schooling, students learn Qur’an recitation, daily duas, ' .
                'Islamic manners and Seerah — building faith and character from an early age.',
            'points' => [
                'Qur’an memorisation and correct recitation (Nazra)',
                'Daily duas, adab and Islamic studies',
                'Qualified, experienced religious teachers',
                'Separate, comfortable arrangement for girls',
            ],
            'note' => 'Ask the office about madrisa timings and batches.',
        ],
        [
            'id' => 'ngo',
            'label' => 'NGO School',
            'icon' => 'fa-solid fa-hand-holding-heart',
            'title' => 'Education doors open for every child',
            'description' =>
                'Through our NGO school initiative, deserving children from the community are given ' .
                'a real chance to study — because no child should be left behind for financial reasons.',
            'points' => [
                'Seats reserved for deserving & orphan students',
                'Community-focused, low-cost education',
                'Same caring teachers, same campus facilities',
                'Support for books and learning materials',
            ],
            'note' => 'Contact the office to learn about NGO seats and eligibility.',
        ],
    ];

    $activeStream = request('stream', 'private');
    if (!in_array($activeStream, array_column($streams, 'id'), true)) {
        $activeStream = 'private';
    }
@endphp

{{-- =========================================================
     OUR STREAMS — Private School / Madrisa / NGO School (3 tabs)
========================================================== --}}
<section class="section streams" id="streams">
    <div class="wrap">
        <div class="section-head section-head--center" data-reveal>
            <span class="eyebrow">One Campus, Three Paths</span>
            <h2 class="section-title">Choose the path that fits your child</h2>
            <p class="section-lede">
                Al Islam Educational Complex serves families through three streams under one roof —
                pick a tab to see how each one works.
            </p>
        </div>

        <div class="streams__tabs" role="tablist" aria-label="Our streams" data-reveal>
            @foreach ($streams as $stream)
                <button type="button" role="tab"
                    class="streams__tab {{ $activeStream === $stream['id'] ? 'is-active' : '' }}"
                    data-stream-tab="{{ $stream['id'] }}"
                    aria-selected="{{ $activeStream === $stream['id'] ? 'true' : 'false' }}">
                    <i class="{{ $stream['icon'] }}"></i> {{ $stream['label'] }}
                </button>
            @endforeach
        </div>

        @foreach ($streams as $stream)
            <div class="streams__panel {{ $activeStream === $stream['id'] ? 'is-active' : '' }}"
                data-stream-panel="{{ $stream['id'] }}" role="tabpanel" data-reveal>
                <div class="streams__card">
                    <div class="streams__icon"><i class="{{ $stream['icon'] }}"></i></div>

                    <div class="streams__body">
                        <h3>{{ $stream['title'] }}</h3>
                        <p>{{ $stream['description'] }}</p>

                        <ul class="checklist streams__list">
                            @foreach ($stream['points'] as $point)
                                <li>
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <p class="streams__note">
                            <i class="fa-solid fa-circle-info"></i> {{ $stream['note'] }}
                        </p>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- Computer Academy — client note: separate classes for boys & girls --}}
        <div class="streams__academy" data-reveal>
            <div class="streams__academy-icon">
                <i class="fa-solid fa-laptop-code"></i>
            </div>
            <div>
                <h3>Computer Academy</h3>
                <p>
                    Practical computer classes running alongside schooling — with
                    <b>separate classes for boys and girls</b>, so every student learns comfortably
                    and confidently.
                </p>
            </div>
            <a href="{{ route('contact') }}" class="btn btn--gold btn--sm">
                Ask About Computer Classes <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
