@php
    $staffList = collect($data['staffs'] ?? []);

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

@if ($staffList->count())
    <section class="section" id="team">
        <div class="wrap">
            <div class="section-head" data-reveal>
                <span class="eyebrow">Our Team</span>
                <h2 class="section-title">Supporting every classroom</h2>
                <p class="section-lede">
                    Administrators, coordinators and support staff who keep the school running
                    smoothly every day.
                </p>
            </div>

            <div class="grid grid--4">
                @foreach ($staffList as $staff)
                    @php
                        $userImage = $staff->user?->image;
                        $photo =
                            $userImage && file_exists(public_path('storage/users/' . $userImage))
                                ? asset('storage/users/' . $userImage)
                                : null;
                    @endphp

                    <article class="person" data-reveal>
                        <div class="person__photo">
                            @if ($photo)
                                <img src="{{ $photo }}" alt="{{ $staff->user?->name }}">
                            @else
                                <span class="person__initials">{{ $initials($staff->user?->name) }}</span>
                            @endif
                        </div>
                        <div class="person__body">
                            <h3>{{ $staff->user?->name ?? 'Staff' }}</h3>
                            <p class="person__role">{{ $staff->designation ?: 'Staff' }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
