@php
    $teacherList = collect($data['teachers'] ?? []);

    $initials = function (?string $name): string {
        $name = trim((string) $name);
        if ($name === '') {
            return 'AI';
        }
        $parts = preg_split('/\s+/', $name);
        $first = mb_substr($parts[0] ?? '', 0, 1);
        $last = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';
        return mb_strtoupper($first . $last);
    };
@endphp

@if ($teacherList->count() || $sitePrincipal)
    <section class="section section--cream" id="faculty">
        <div class="wrap">
            <div class="section-head section-head--center" data-reveal>
                <span class="eyebrow">Our Faculty</span>
                <h2 class="section-title">The people your child learns from</h2>
                <p class="section-lede">
                    Experienced, approachable teachers who know each student by name and keep
                    parents informed throughout the year.
                </p>
            </div>

            <div class="grid grid--4">
                @if ($sitePrincipal)
                    <article class="person person--lead" data-reveal>
                        <div class="person__photo">
                            <span class="person__initials">{{ $initials($sitePrincipal) }}</span>
                        </div>
                        <div class="person__body">
                            <h3>{{ $sitePrincipal }}</h3>
                            <p class="person__role">Principal</p>
                        </div>
                    </article>
                @endif

                @foreach ($teacherList as $teacher)
                    @php
                        $userImage = $teacher->user?->image;
                        $photo =
                            $userImage && file_exists(public_path('storage/users/' . $userImage))
                                ? asset('storage/users/' . $userImage)
                                : null;
                    @endphp

                    <article class="person" data-reveal>
                        <div class="person__photo">
                            @if ($photo)
                                <img src="{{ $photo }}" alt="{{ $teacher->user?->name }}">
                            @else
                                <span class="person__initials">{{ $initials($teacher->user?->name) }}</span>
                            @endif
                        </div>
                        <div class="person__body">
                            <h3>{{ $teacher->user?->name ?? 'Teacher' }}</h3>
                            <p class="person__role">{{ $teacher->designation ?: 'Teacher' }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
