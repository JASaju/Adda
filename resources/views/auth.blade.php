@extends('layout')
@section('title', $siteTitles['auth.page_title'] ?? 'প্রবেশ করুন')
@section('body')
<section class="auth-layout">
    <div class="auth-visual">
        <img src="{{ asset('images/bangladesh/ratargul.jpg') }}" alt="বাংলাদেশের রাতারগুল জলাবনের সবুজ প্রাকৃতিক দৃশ্য">
        <div class="auth-visual-shade"></div>
        <a class="auth-back" href="{{ route('home') }}">← মূল পাতায় ফিরে যান</a>
        <div class="auth-visual-copy"><span>{{ $siteTitles['auth.visual.kicker'] ?? 'বাংলাদেশের গল্প, আপনার ভাষায়' }}</span><h1>{{ $siteTitles['auth.visual.title_first'] ?? 'দূরত্ব কমুক,' }}<br>{{ $siteTitles['auth.visual.title_second'] ?? 'আড্ডা জমুক।' }}</h1><p>{{ $siteTitles['auth.visual.description'] ?? 'নিজের মানুষদের সঙ্গে থাকুন—দেশের যেখানেই থাকুন না কেন।' }}</p></div>
        <small class="image-credit"><a href="https://commons.wikimedia.org/wiki/File:Ratargul_0276.jpg" target="_blank" rel="noopener noreferrer">রাতারগুল · ছবি: Abdulmominbd · CC BY-SA 4.0</a></small>
    </div>
    <div class="auth-panel">
        <a class="brand auth-brand" href="{{ route('home') }}"><span class="brand-mark"><i></i><i></i><i></i></span><span><b>{{ $siteTitles['site.name'] ?? 'Adda' }}</b><small>{{ $siteTitles['site.tagline'] ?? 'বাংলাদেশের আড্ডা' }}</small></span></a>
        <div class="auth-heading"><span class="eyebrow">{{ $siteTitles['auth.welcome'] ?? 'আপনার কমিউনিটিতে স্বাগতম' }}</span><h2>{{ $siteTitles['auth.title'] ?? 'আড্ডায় যোগ দিন' }}</h2><p>{{ $siteTitles['auth.description'] ?? 'প্রবেশ করুন অথবা নতুন অ্যাকাউন্ট খুলুন।' }}</p></div>
        <form class="auth-form" method="post" action="/login">@csrf
            <label for="login-email">{{ $siteTitles['auth.email'] ?? 'ইমেইল' }}</label><input id="login-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required>
            <label for="login-password">{{ $siteTitles['auth.password'] ?? 'পাসওয়ার্ড' }}</label><input id="login-password" name="password" type="password" autocomplete="current-password" placeholder="আপনার পাসওয়ার্ড" required>
            <div class="auth-form-meta"><a href="/forgot">{{ $siteTitles['auth.forgot_password'] ?? 'পাসওয়ার্ড ভুলে গেছেন?' }}</a></div>
            <button class="button-primary" type="submit">{{ $siteTitles['auth.login_cta'] ?? 'প্রবেশ করুন' }} <span>→</span></button>
        </form>
        <div class="auth-divider"><span>{{ $siteTitles['auth.signup_prompt'] ?? 'অথবা নতুন করে শুরু করুন' }}</span></div>
        <form class="auth-form signup-form" method="post" action="/register">@csrf
            <div class="auth-form-row"><div><label for="signup-name">{{ $siteTitles['auth.name'] ?? 'আপনার নাম' }}</label><input id="signup-name" name="name" autocomplete="name" placeholder="পূর্ণ নাম" required></div><div><label for="signup-email">{{ $siteTitles['auth.email'] ?? 'ইমেইল' }}</label><input id="signup-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required></div></div>
            <div class="auth-form-row"><div><label for="signup-password">{{ $siteTitles['auth.password'] ?? 'পাসওয়ার্ড' }}</label><input id="signup-password" name="password" type="password" autocomplete="new-password" placeholder="কমপক্ষে ১২ অক্ষর" minlength="12" required></div><div><label for="signup-password-confirm">আবার লিখুন</label><input id="signup-password-confirm" name="password_confirmation" type="password" autocomplete="new-password" placeholder="পাসওয়ার্ড নিশ্চিত করুন" minlength="12" required></div></div>
            <button class="button-secondary" type="submit">{{ $siteTitles['auth.signup_cta'] ?? 'নতুন অ্যাকাউন্ট তৈরি করুন' }} <span>↗</span></button>
        </form>
        <p class="auth-privacy"><i>✓</i> {{ $siteTitles['auth.privacy'] ?? 'আপনার অ্যাকাউন্ট সুরক্ষিত রাখতে শক্তিশালী পাসওয়ার্ড ব্যবহার করুন।' }}</p>
    </div>
</section>
@endsection
