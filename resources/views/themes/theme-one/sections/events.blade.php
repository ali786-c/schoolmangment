@php
    $eventList = collect($data['events'] ?? []);
@endphp

@if ($eventList->count())
    <section class="section section--cream" id="events">
        <div class="wrap">
            <div class="section-head section-head--center" data-reveal>
                <span class="eyebrow">Campus Life</span>
                <h2 class="section-title">Events &amp; activities</h2>
                <p class="section-lede">
                    Sports days, competitions, religious gatherings and parent meetings — there is
                    always something happening at {{ $siteName }}.
                </p>
            </div>

            <div class="grid grid--3">
                @foreach ($eventList as $event)
                    @php
                        $eventImage =
                            $event->image && file_exists(public_path('storage/events/' . $event->image))
                                ? asset('storage/events/' . $event->image)
                                : null;
                        $start = $event->start_date ? \Carbon\Carbon::parse($event->start_date) : null;
                    @endphp

                    <article class="event" data-reveal>
                        <div class="event__media">
                            @if ($eventImage)
                                <img src="{{ $eventImage }}" alt="{{ $event->name }}">
                            @endif

                            @if ($start)
                                <div class="event__date">
                                    <b>{{ $start->format('d') }}</b>
                                    <span>{{ $start->format('M') }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="event__body">
                            @if ($event->location)
                                <div class="event__meta">
                                    <i class="fa-solid fa-location-dot"></i>
                                    {{ $event->location }}
                                </div>
                            @endif

                            <h3>{{ $event->name }}</h3>

                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($event->details), 120) }}</p>

                            <a href="{{ route('event-details', $event->id) }}" class="link-arrow">
                                Read More <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
