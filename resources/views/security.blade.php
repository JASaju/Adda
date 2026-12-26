@extends('layout')
@section('title', $siteTitles['security.page_title'] ?? 'অ্যাকাউন্ট নিরাপত্তা')
@section('body')
@php
    $locatedEvents = $events->filter(fn ($event) => $event->hasCoordinates())->values();
@endphp
@push('head')
<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
@endpush
<div class="security-page">
    <div class="app-heading"><div><span class="eyebrow">আপনার অ্যাকাউন্ট</span><h1>{{ $siteTitles['security.heading'] ?? 'নিরাপত্তা ও সাম্প্রতিক প্রবেশ' }}</h1><p>{{ $siteTitles['security.description'] ?? 'অ্যাকাউন্ট সুরক্ষিত রাখুন এবং আপনার সফল প্রবেশের আনুমানিক অবস্থান দেখুন।' }}</p></div></div>
    <div class="security-grid">
        <section class="security-card">
            <span class="security-card-icon">◈</span><span class="eyebrow">অ্যাকাউন্ট সুরক্ষা</span><h2>{{ $siteTitles['security.two_factor'] ?? 'দুই-ধাপ যাচাইকরণ' }}</h2>
            @if($secret)
                <p>আপনার authenticator app-এ এই গোপন কোডটি যোগ করুন:</p><code class="secret-key">{{ $secret }}</code>
                <form class="security-form" method="post" action="/security">@csrf
                    <label for="security-code">৬ সংখ্যার যাচাইকরণ কোড</label><input id="security-code" name="code" inputmode="numeric" autocomplete="one-time-code" placeholder="000000" required>
                    <label for="security-password">আপনার পাসওয়ার্ড</label><input id="security-password" type="password" name="password" autocomplete="current-password" placeholder="পাসওয়ার্ড" required><button class="button-primary" type="submit">দুই-ধাপ যাচাইকরণ চালু করুন</button>
                </form>
            @else
                <p class="security-enabled"><i>✓</i> দুই-ধাপ যাচাইকরণ চালু আছে।</p>
                <form class="security-form" method="post" action="/security">@csrf @method('DELETE')
                    <label for="disable-password">নিশ্চিত করতে পাসওয়ার্ড দিন</label><input id="disable-password" type="password" name="password" autocomplete="current-password" placeholder="পাসওয়ার্ড" required><button class="button-secondary" type="submit">যাচাইকরণ বন্ধ করুন</button>
                </form>
            @endif
        </section>
        <section class="security-card security-location-card">
            <div class="security-location-heading"><div><span class="security-card-icon">⌖</span><span class="eyebrow">সাইন-ইন কার্যকলাপ</span><h2>{{ $siteTitles['security.map_title'] ?? 'প্রবেশের আনুমানিক অবস্থান' }}</h2></div><span class="map-status"><i></i> আপনার অ্যাকাউন্ট</span></div>
            <p class="location-disclosure">জনসাধারণের জন্য বরাদ্দ IP-এর আনুমানিক শহর/অবস্থান দেখাতে IP ঠিকানাটি <a href="https://ipwho.is/" target="_blank" rel="noopener noreferrer">ipwho.is</a>-এ পাঠানো হয়। লোকাল, private বা reserved IP কখনো lookup করা হয় না। VPN, মোবাইল নেটওয়ার্ক ও ISP-এর কারণে মানচিত্রের অবস্থান ভুল বা আনুমানিক হতে পারে।</p>
            @if($locatedEvents->isNotEmpty())
                <div id="login-map" class="login-map" data-events="{{ $locatedEvents->map(fn ($event) => ['lat' => $event->latitude, 'lng' => $event->longitude, 'label' => trim(implode(', ', array_filter([$event->city, $event->region, $event->country]))), 'ip' => $event->ip_address, 'time' => $event->created_at->format('d M Y, H:i')])->values()->toJson() }}"></div>
            @else
                <div class="map-empty"><span>⌖</span><strong>এখনও কোনো public-IP অবস্থান নেই</strong><p>এই লোকাল/loopback ঠিকানা থেকে public geolocation সম্ভব নয়। আপনার account-এর public deployment থেকে সাইন ইন করলে একটি আনুমানিক অবস্থান দেখা যাবে।</p></div>
            @endif
        </section>
    </div>
    <section class="security-card activity-card">
        <div class="activity-heading"><div><span class="eyebrow">সর্বশেষ ৩০টি কার্যকলাপ</span><h2>{{ $siteTitles['security.history'] ?? 'প্রবেশের ইতিহাস' }}</h2></div><span class="activity-count">{{ $events->count() }}টি</span></div>
        @if($events->isEmpty())
            <div class="activity-empty">এখনও কোনো সাইন-ইন কার্যকলাপ রেকর্ড হয়নি।</div>
        @else
            <div class="activity-list">
                @foreach($events as $event)
                    <article class="activity-row">
                        <span class="activity-symbol {{ str_contains($event->event_type, 'failed') ? 'activity-warning' : '' }}">{{ str_contains($event->event_type, 'failed') ? '!' : '✓' }}</span>
                        <div class="activity-detail"><strong>{{ str($event->event_type)->replace('.', ' · ')->headline() }}</strong><span>{{ $event->city ? $event->city.', ' : '' }}{{ $event->country ?: ($event->geo_status === 'private_or_reserved' ? 'Private / local network' : 'অবস্থান পাওয়া যায়নি') }}</span></div>
                        <code class="activity-ip">{{ $event->ip_address ?: '—' }}</code>
                        <time>{{ $event->created_at->format('d M Y, H:i') }}</time>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
    <section class="security-card security-integration">
        <span class="security-card-icon">⌘</span><span class="eyebrow">প্রশাসনিক নিরাপত্তা</span><h2>{{ $siteTitles['security.monitoring'] ?? 'Wazuh ও XDR পর্যবেক্ষণ' }}</h2>
        <p>Sign-in security events JSON format-এ <code>storage/logs/security.log</code>-এ লেখা হয়—Wazuh agent দিয়ে file monitoring চালু করা যায়। Wazuh alert-গুলো আপনার XDR-এ পাঠানোর setup notes এবং sample rules ডেলিভারির `docs/security-monitoring.md` ও `deploy/wazuh/`-এ আছে। XDR credentials না থাকায় কোনো vendor service-এ সংযোগ করা হয়নি।</p>
    </section>
</div>
@push('scripts')
<script src="{{ asset('vendor/leaflet/leaflet.js') }}" defer></script>
<script src="{{ asset('security-map.js') }}" defer></script>
@endpush
@endsection
