@extends('themes.theme-one.layouts.app')

@section('title', 'Contact Us — ' . $siteName)

@php
    $mapUrl = trim((string) ($settings['map_url'] ?? ($settings['google_map'] ?? '')));
    if ($mapUrl === '') {
        $mapUrl = 'https://maps.google.com/maps?q=' . urlencode($siteAddress) . '&output=embed';
    }
@endphp

@section('content')
    @include('themes.theme-one.partials.page-hero', [
        'pageTitle' => 'Contact Us',
        'pageLede' => 'Visit the campus, call the office during working hours, or send us a message — we usually reply within one working day.',
        'crumb' => 'Contact',
    ])

    <section class="section">
        <div class="wrap">
            <div class="split" style="align-items: start; gap: 44px;">

                {{-- FORM --}}
                <div class="form-card" style="padding: 0; border: 0; box-shadow: none;">
                    @if (session('success'))
                        <div class="alert alert--success">
                            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert--error">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                        </div>
                    @endif

                    <span class="eyebrow">Send a Message</span>
                    <h2 class="section-title" style="font-size: 1.8rem;">How can we help?</h2>
                    <p class="section-lede" style="margin-bottom: 26px;">
                        Fill in the form and the office will get back to you.
                    </p>

                    <form action="{{ route('contact.submit') }}" method="POST" class="form-card">
                        @csrf

                        <div class="form-grid">
                            <div class="field">
                                <label for="contact-name">Your Name <span class="req">*</span></label>
                                <input id="contact-name" type="text" name="name" value="{{ old('name') }}"
                                    required placeholder="Full name">
                                @error('name')
                                    <span class="field__error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="contact-email">Email <span class="req">*</span></label>
                                <input id="contact-email" type="email" name="email" value="{{ old('email') }}"
                                    required placeholder="you@example.com">
                                @error('email')
                                    <span class="field__error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="contact-phone">Phone <span class="req">*</span></label>
                                <input id="contact-phone" type="text" name="phone" value="{{ old('phone') }}"
                                    required placeholder="03xx xxxxxxx">
                                @error('phone')
                                    <span class="field__error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="contact-subject">Subject</label>
                                <input id="contact-subject" type="text" name="subject"
                                    value="{{ old('subject') }}" placeholder="Admission enquiry">
                            </div>

                            <div class="field field--full">
                                <label for="contact-message">Message <span class="req">*</span></label>
                                <textarea id="contact-message" name="message" required
                                    placeholder="Write your question here…">{{ old('message') }}</textarea>
                                @error('message')
                                    <span class="field__error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn--gold" style="margin-top: 22px;">
                            <i class="fa-solid fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>

                {{-- INFO --}}
                <div>
                    <div class="info-tile">
                        <i class="fa-solid fa-location-dot"></i>
                        <div>
                            <h4>Campus Address</h4>
                            <p>{{ $siteAddress }}</p>
                        </div>
                    </div>

                    <div class="info-tile" style="margin-top: 14px;">
                        <i class="fa-solid fa-phone"></i>
                        <div>
                            <h4>Office Telephone</h4>
                            @if ($sitePhone)
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $sitePhone) }}">{{ $sitePhone }}</a>
                            @else
                                <p>Add a phone number in the admin settings.</p>
                            @endif
                            <p style="font-size: 13px; color: var(--ink-400); margin-top: 4px;">
                                {{ $siteOfficeHours }}
                            </p>
                        </div>
                    </div>

                    @if ($siteEmail)
                        <div class="info-tile" style="margin-top: 14px;">
                            <i class="fa-solid fa-envelope"></i>
                            <div>
                                <h4>Email</h4>
                                <a href="mailto:{{ $siteEmail }}">{{ $siteEmail }}</a>
                            </div>
                        </div>
                    @endif

                    @if ($sitePrincipal)
                        <div class="info-tile" style="margin-top: 14px;">
                            <i class="fa-solid fa-user-tie"></i>
                            <div>
                                <h4>Principal</h4>
                                <p>{{ $sitePrincipal }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="map-frame" style="margin-top: 20px;">
                        <iframe src="{{ $mapUrl }}" title="Campus location map" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
