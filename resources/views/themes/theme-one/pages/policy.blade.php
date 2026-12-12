@php
    $policyTitles = [
        1 => 'Privacy Policy',
        2 => 'Cookies Policy',
        3 => 'Terms & Conditions',
        4 => 'Refund Policy',
        5 => 'Legal Notice',
    ];

    $policyTitle = $policyTitles[(int) ($data->type ?? 0)] ?? 'Policy';

    if (request()->routeIs('privacy-policy')) {
        $policyTitle = 'Privacy Policy';
    } elseif (request()->routeIs('terms-conditions')) {
        $policyTitle = 'Terms & Conditions';
    } elseif (request()->routeIs('refund-policy')) {
        $policyTitle = 'Refund Policy';
    } elseif (request()->routeIs('cookies-policy')) {
        $policyTitle = 'Cookies Policy';
    } elseif (request()->routeIs('legal')) {
        $policyTitle = 'Legal Notice';
    }
@endphp

@extends('themes.theme-one.layouts.app')

@section('title', $policyTitle . ' — ' . $siteName)

@section('content')
    @include('themes.theme-one.partials.page-hero', [
        'pageTitle' => $policyTitle,
        'pageLede' => 'How ' . $siteName . ' handles your information and our website terms.',
        'crumb' => $policyTitle,
    ])

    <section class="section">
        <div class="wrap" style="max-width: 920px;">
            <article class="article">
                @if (!empty($data?->description))
                    <div>
                        {!! $data->description !!}
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fa-regular fa-file-lines"></i>
                        <h3>{{ $policyTitle }} is being prepared</h3>
                        <p>
                            This policy has not been published yet. For any question about your data,
                            please contact the office on {{ $sitePhone ?: $siteEmail ?: 'our contact page' }}.
                        </p>
                    </div>
                @endif
            </article>

            <div style="margin-top: 28px; display: flex; flex-wrap: wrap; gap: 12px;">
                <a href="{{ route('privacy-policy') }}" class="btn btn--outline-dark btn--sm">Privacy</a>
                <a href="{{ route('terms-conditions') }}" class="btn btn--outline-dark btn--sm">Terms</a>
                <a href="{{ route('refund-policy') }}" class="btn btn--outline-dark btn--sm">Refunds</a>
                <a href="{{ route('contact') }}" class="btn btn--navy btn--sm">Contact Us</a>
            </div>
        </div>
    </section>
@endsection
