@extends('themes.theme-one.layouts.app')

@section('title', ($data?->name ?? 'Event') . ' — ' . $siteName)

@section('content')
    @include('themes.theme-one.partials.page-hero', [
        'pageTitle' => $data?->name ?? 'Event',
        'pageLede' => 'Campus activities, scheduled celebrations and the details families need to know.',
        'crumb' => $data?->name ?? 'Event',
    ])

    <section class="section">
        <div class="wrap" style="max-width: 1000px;">
            <article class="event-slip">
                @if (!empty($data?->image) && file_exists(public_path('storage/events/' . $data->image)))
                    <div class="event-hero-img">
                        <img src="{{ asset('storage/events/' . $data->image) }}" alt="{{ $data->name }}">
                    </div>
                @else
                    <div class="event-hero-img">
                        <img src="{{ $crestUrl }}" alt="{{ $siteName }}" style="max-height: 220px; opacity: .85;">
                    </div>
                @endif

                <div style="padding: 34px 34px 40px;">
                    <div class="meta-row">
                        <span class="meta-chip">
                            <i class="fa-regular fa-calendar"></i>
                            {{ $data?->start_date ? \Carbon\Carbon::parse($data->start_date)->format('d M Y') : 'Date to be announced' }}
                        </span>

                        @if (!empty($data?->end_date))
                            <span class="meta-chip">
                                <i class="fa-regular fa-clock"></i>
                                Ends {{ \Carbon\Carbon::parse($data->end_date)->format('d M Y') }}
                            </span>
                        @endif

                        @if (!empty($data?->location))
                            <span class="meta-chip">
                                <i class="fa-solid fa-location-dot"></i>
                                {{ $data->location }}
                            </span>
                        @endif
                    </div>

                    <div class="prose" style="margin-top: 26px;">
                        @if (!empty($data?->details))
                            {!! $data->details !!}
                        @else
                            <p>No event description has been posted yet.</p>
                        @endif
                    </div>

                    <div style="margin-top: 32px; display: flex; flex-wrap: wrap; gap: 12px;">
                        <a href="{{ url('/') }}#events" class="btn btn--outline-dark btn--sm">
                            <i class="fa-solid fa-arrow-left"></i> All Events
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn--navy btn--sm">
                            <i class="fa-solid fa-phone"></i> Ask About This Event
                        </a>
                    </div>
                </div>
            </article>
        </div>
    </section>
@endsection
