@php
    // Awards come from the admin panel (CMS → Awards). Nothing hardcoded here:
    // if the admin adds/edits/deletes an award, this section follows automatically.
    // Layout (client requirement):
    //   Row 1 — Students: Student of the Month + Student of the Year side by side
    //   Row 2 — Teachers:  Teacher of the Month  + Teacher of the Year  side by side
    $awardsByCategory = $data['awards'] ?? collect();

    $awardRows = [
        [
            'key' => 'students',
            'title' => 'Student Stars',
            'icon' => 'fa-solid fa-user-graduate',
            'categories' => [
                'student_of_month' => ['label' => 'Student of the Month', 'icon' => 'fa-solid fa-star', 'accent' => 'award--gold'],
                'student_of_year' => ['label' => 'Student of the Year', 'icon' => 'fa-solid fa-trophy', 'accent' => 'award--trophy'],
            ],
        ],
        [
            'key' => 'teachers',
            'title' => 'Teacher Stars',
            'icon' => 'fa-solid fa-chalkboard-user',
            'categories' => [
                'teacher_of_month' => ['label' => 'Teacher of the Month', 'icon' => 'fa-solid fa-chalkboard-user', 'accent' => 'award--navy'],
                'teacher_of_year' => ['label' => 'Teacher of the Year', 'icon' => 'fa-solid fa-medal', 'accent' => 'award--medal'],
            ],
        ],
    ];

    // Flatten each row into a list of award cards (keeps admin's sort order,
    // supports multiple winners per category if admin adds more).
    $awardRowCards = [];
    foreach ($awardRows as $row) {
        $cards = collect();
        foreach ($row['categories'] as $category => $group) {
            foreach ($awardsByCategory->get($category, collect()) as $award) {
                $cards->push(['award' => $award, 'group' => $group]);
            }
        }
        $awardRowCards[$row['key']] = $cards;
    }
    $hasAnyAward = $awardRowCards['students']->isNotEmpty() || $awardRowCards['teachers']->isNotEmpty();
@endphp

@if ($hasAnyAward)
    {{-- =========================================================
         AWARDS — Students in one row, Teachers in one row (admin-managed)
    =========================================================== --}}
    <section class="section section--cream awards" id="awards">
        <div class="wrap">
            <div class="section-head section-head--center" data-reveal>
                <span class="eyebrow">Wall of Honour</span>
                <h2 class="section-title">Our pride — stars of the campus</h2>
                <p class="section-lede">
                    Every month and every year we celebrate the students and teachers who
                    inspire the whole school community.
                </p>
            </div>

            @foreach ($awardRows as $row)
                @php $cards = $awardRowCards[$row['key']]; @endphp

                @if ($cards->isNotEmpty())
                    <div class="awards__row" data-reveal>
                        <h3 class="awards__group-title awards__row-title">
                            <i class="{{ $row['icon'] }}"></i> {{ $row['title'] }}
                        </h3>

                        <div class="awards__row-grid {{ $cards->count() === 1 ? 'awards__row-grid--single' : '' }}">
                            @foreach ($cards as $card)
                                @php
                                    $award = $card['award'];
                                    $group = $card['group'];
                                    $photoUrl =
                                        $award->photo && file_exists(public_path('storage/awards/' . $award->photo))
                                            ? asset('storage/awards/' . $award->photo)
                                            : null;
                                    $initials = strtoupper(
                                        substr(trim((string) $award->name), 0, 1) .
                                        substr(strrchr(trim((string) $award->name), ' ') ?: '', 1, 1),
                                    );
                                @endphp

                                <article class="card award {{ $group['accent'] }}">
                                    <div class="award__photo">
                                        @if ($photoUrl)
                                            <img src="{{ $photoUrl }}" alt="{{ $award->name }}">
                                        @else
                                            <span class="award__initials">{{ $initials ?: '★' }}</span>
                                        @endif
                                        <span class="award__badge">
                                            <i class="{{ $group['icon'] }}"></i>
                                        </span>
                                    </div>

                                    <div class="award__body">
                                        <p class="award__category">
                                            <i class="{{ $group['icon'] }}"></i> {{ $group['label'] }}
                                        </p>

                                        <h3>{{ $award->name }}</h3>

                                        @if ($award->subtitle)
                                            <p class="award__subtitle">{{ $award->subtitle }}</p>
                                        @endif

                                        @if ($award->period_label)
                                            <p class="award__period">
                                                <i class="fa-regular fa-calendar"></i> {{ $award->period_label }}
                                            </p>
                                        @endif

                                        @if ($award->description)
                                            <p class="award__desc">{{ \Illuminate\Support\Str::limit($award->description, 140) }}</p>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </section>
@endif
