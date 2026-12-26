@extends('layout')

@section('title', $siteTitles['landing.page_title'] ?? 'বাংলাদেশের আড্ডা')
@section('description', 'Adda-তে বাংলাদেশের মানুষ, গল্প আর সংস্কৃতির সঙ্গে যুক্ত হোন। বন্ধুদের সঙ্গে কথা বলুন, নিজের মুহূর্ত ভাগ করুন, নতুন কমিউনিটি খুঁজে নিন।')

@section('body')
<section class="hero">
    <img class="hero-photo" src="{{ asset('images/bangladesh/cox-bazar.jpg') }}" alt="সূর্যাস্তে কক্সবাজার সমুদ্রসৈকত" fetchpriority="high">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <span class="hero-kicker"><i></i> {{ $siteTitles['landing.hero.kicker'] ?? 'বাংলাদেশকে ঘিরে, মানুষের জন্য' }}</span>
        <h1>{{ $siteTitles['landing.hero.title_first'] ?? 'গল্পের টানে,' }}<br><em>{{ $siteTitles['landing.hero.title_second'] ?? 'আড্ডার ঠিকানায়।' }}</em></h1>
        <p>{{ $siteTitles['landing.hero.description'] ?? 'নিজের মানুষদের খুঁজে নিন, প্রতিদিনের গল্প ভাগ করুন, আর বাংলাদেশের নানা প্রান্তের সঙ্গে যুক্ত থাকুন।' }}</p>
        <div class="hero-actions">
            <a class="button-light" href="/login">{{ $siteTitles['landing.hero.cta'] ?? 'আপনার আড্ডা শুরু করুন' }} <span>→</span></a>
            <a class="hero-link" href="#about">{{ $siteTitles['landing.hero.discover'] ?? 'আরও জানুন' }} <span>↓</span></a>
        </div>
        <div class="hero-footnote"><span class="hero-dot"></span> {{ $siteTitles['landing.hero.footnote'] ?? 'পরিচিত মানুষ, নতুন গল্প, এক উষ্ণ কমিউনিটি' }}</div>
    </div>
    <div class="hero-photo-credit"><a href="{{ $places[0]['source'] }}" target="_blank" rel="noopener noreferrer">{{ $places[0]['name'] }} · {{ $places[0]['credit'] }}</a></div>
    <div class="hero-index"><b>01</b><span>/ 04</span><i></i><span>{{ $siteTitles['landing.hero.index'] ?? 'বাংলাদেশের গল্প' }}</span></div>
</section>

<section class="welcome-band" id="about">
    <div class="welcome-symbol"><span>আ</span><i>✳</i></div>
    <div class="welcome-copy"><span class="eyebrow">{{ $siteTitles['landing.welcome.kicker'] ?? 'Adda-তে স্বাগতম' }}</span><h2>{{ $siteTitles['landing.welcome.title_first'] ?? 'কথা হোক আপন ভাষায়,' }}<br>{{ $siteTitles['landing.welcome.title_second'] ?? 'সম্পর্ক থাকুক আপনজনের।' }}</h2></div>
    <p>{{ $siteTitles['landing.welcome.description'] ?? 'Adda হলো বন্ধুত্ব, কমিউনিটি আর নিজের মতো করে গল্প বলার একটি সহজ জায়গা। বন্ধুদের সঙ্গে যুক্ত হোন, ছবি-ভিডিও ভাগ করুন, আপনার আগ্রহের গ্রুপে যোগ দিন—সবকিছু বাংলার প্রাণখোলা আন্তরিকতায়।' }}</p>
</section>

<section class="features-section" aria-labelledby="feature-heading">
    <div class="section-heading">
        <div><span class="eyebrow">{{ $siteTitles['landing.features.kicker'] ?? 'এক আড্ডায় অনেক কিছু' }}</span><h2 id="feature-heading">{{ $siteTitles['landing.features.title_first'] ?? 'আপনার জগত,' }}<br>{{ $siteTitles['landing.features.title_second'] ?? 'আপনার মানুষের সঙ্গে।' }}</h2></div>
        <p>{{ $siteTitles['landing.features.description'] ?? 'বন্ধুদের খবর থেকে নতুন কমিউনিটি—Adda-তে আপনার পছন্দের সব কথোপকথন একসঙ্গে।' }}</p>
    </div>
    <div class="feature-grid">
        <a class="feature-card feature-card-large" href="/login">
            <span class="feature-icon">✳</span><span class="feature-count">০১ / ০৪</span>
            <div><h3>{{ $siteTitles['landing.feature.friends'] ?? 'বন্ধুদের সঙ্গে থাকুন' }}</h3><p>{{ $siteTitles['landing.feature.friends_description'] ?? 'পোস্ট, ছবি আর ছোট ছোট মুহূর্তে দিনটা ভাগ করে নিন।' }}</p></div><span class="feature-arrow">↗</span>
        </a>
        <a class="feature-card feature-card-warm" href="/login">
            <span class="feature-icon">◎</span><span class="feature-count">০২ / ০৪</span>
            <div><h3>{{ $siteTitles['landing.feature.community'] ?? 'নিজের কমিউনিটি গড়ুন' }}</h3><p>{{ $siteTitles['landing.feature.community_description'] ?? 'আগ্রহের মানুষদের নিয়ে গ্রুপ ও পেজে একসঙ্গে হন।' }}</p></div><span class="feature-arrow">↗</span>
        </a>
        <a class="feature-card feature-card-dark" href="/login">
            <span class="feature-icon">◉</span><span class="feature-count">০৩ / ০৪</span>
            <div><h3>{{ $siteTitles['landing.feature.chat'] ?? 'কথা বলুন সরাসরি' }}</h3><p>{{ $siteTitles['landing.feature.chat_description'] ?? 'প্রিয় মানুষদের সঙ্গে ব্যক্তিগত চ্যাটে যোগাযোগ রাখুন।' }}</p></div><span class="feature-arrow">↗</span>
        </a>
        <a class="feature-card feature-card-mint" href="/login">
            <span class="feature-icon">↗</span><span class="feature-count">০৪ / ০৪</span>
            <div><h3>{{ $siteTitles['landing.feature.discover'] ?? 'নতুন কিছু আবিষ্কার করুন' }}</h3><p>{{ $siteTitles['landing.feature.discover_description'] ?? 'রিলস, লাইভ আর শেয়ার করা গল্পে খুঁজে নিন নতুন অনুপ্রেরণা।' }}</p></div><span class="feature-arrow">↗</span>
        </a>
    </div>
</section>

<section class="places-section" id="destinations">
    <div class="section-heading places-heading">
        <div><span class="eyebrow">{{ $siteTitles['landing.places.kicker'] ?? 'আমাদের বাংলাদেশ' }}</span><h2>{{ $siteTitles['landing.places.title_first'] ?? 'এ দেশের গল্প' }}<br>{{ $siteTitles['landing.places.title_second'] ?? 'কখনো ফুরোয় না।' }}</h2></div>
        <p>{{ $siteTitles['landing.places.description'] ?? 'সমুদ্রের ঢেউ থেকে নদীর বুক, ইতিহাসের ইট থেকে বনের সবুজ—বাংলাদেশের প্রতিটি প্রান্তেই লুকিয়ে আছে ভাগ করে নেওয়ার মতো গল্প।' }}</p>
    </div>
    <div class="places-grid">
        @foreach($places as $index => $place)
            <article class="place-card {{ $index === 0 ? 'place-card-featured' : '' }}">
                <a class="place-image" href="{{ $place['source'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $place['name'] }} ছবির উৎস">
                    <img src="{{ asset($place['image']) }}" alt="{{ $place['name'] }} — {{ $place['region'] }}" loading="lazy">
                    <span class="place-number">{{ sprintf('%02d', $index + 1) }}</span>
                    <span class="place-open">↗</span>
                </a>
                @php($placeKey = $place['title_key'])
                <div class="place-copy"><span>{{ $siteTitles[$placeKey.'.region'] ?? $place['region'] }}</span><h3>{{ $siteTitles[$placeKey.'.title'] ?? $place['name'] }}</h3><p>{{ $siteTitles[$placeKey.'.description'] ?? $place['description'] }}</p></div>
            </article>
        @endforeach
    </div>
    <p class="places-note"><i>✳</i> {{ $siteTitles['landing.places.credit'] ?? 'ছবিগুলো Wikimedia Commons থেকে, সংশ্লিষ্ট Creative Commons লাইসেন্সে ব্যবহৃত।' }} <a href="{{ asset('images/bangladesh/ATTRIBUTION.txt') }}">{{ $siteTitles['landing.places.credits_link'] ?? 'ছবির স্বীকৃতি ও লাইসেন্স' }}</a></p>
</section>

<section class="join-banner">
    <img src="{{ asset('images/bangladesh/padma-river.jpg') }}" alt="" loading="lazy">
    <div class="join-banner-overlay"></div>
    <div class="join-banner-copy"><span class="eyebrow">{{ $siteTitles['landing.join.kicker'] ?? 'আপনার আড্ডার জায়গা' }}</span><h2>{{ $siteTitles['landing.join.title_first'] ?? 'একটা হ্যালো থেকেই' }}<br>{{ $siteTitles['landing.join.title_second'] ?? 'শুরু হোক নতুন গল্প।' }}</h2><p>{{ $siteTitles['landing.join.description'] ?? 'বন্ধুদের সঙ্গে যুক্ত হোন, নিজের কমিউনিটি গড়ুন, আর Adda-তে প্রতিদিনের গল্প ভাগ করুন।' }}</p><a class="button-light" href="/login">{{ $siteTitles['landing.join.cta'] ?? 'চলুন, শুরু করি' }} <span>→</span></a></div>
</section>
@endsection
