@php
    $quotes = collect($data['testimonials'] ?? []);

    $initials = function (?string $name): string {
        $name = trim((string) $name);
        if ($name === '') {
            return 'P';
        }
        $parts = preg_split('/\s+/', $name);
        return mb_strtoupper(mb_substr($parts[0] ?? '', 0, 1) . (count($parts) > 1 ? mb_substr(end($parts), 0, 1) : ''));
    };
@endphp

@if ($quotes->count())
    <section class="section" id="testimonials">
        <div class="wrap">
            <div class="section-head section-head--center" data-reveal>
                <span class="eyebrow">Parent Voices</span>
                <h2 class="section-title">What our families say</h2>
            </div>

            <div class="grid grid--3">
                @foreach ($quotes as $testimonial)
                    @php
                        $avatar =
                            $testimonial->thumbnail_image &&
                            file_exists(public_path('storage/testimonials/' . $testimonial->thumbnail_image))
                                ? asset('storage/testimonials/' . $testimonial->thumbnail_image)
                                : null;
                    @endphp

                    <article class="quote" data-reveal>
                        <div class="quote__mark">&ldquo;</div>

                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($testimonial->description), 190) }}</p>

                        @if ((int) $testimonial->ratting > 0)
                            <div class="quote__stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="{{ $i <= (int) $testimonial->ratting ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                                @endfor
                            </div>
                        @endif

                        <div class="quote__person">
                            <div class="quote__avatar">
                                @if ($avatar)
                                    <img src="{{ $avatar }}" alt="{{ $testimonial->name }}">
                                @else
                                    {{ $initials($testimonial->name) }}
                                @endif
                            </div>
                            <div>
                                <div class="quote__name">{{ $testimonial->name }}</div>
                                <div class="quote__note">{{ $testimonial->note ?: 'Parent' }}</div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
