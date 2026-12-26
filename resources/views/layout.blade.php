<!doctype html>
<html lang="bn"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', $siteTitles['site.name'] ?? 'Adda') | {{ $siteTitles['site.name'] ?? 'Adda' }}</title>
<meta name="description" content="@yield('description','বাংলাদেশের গল্প, ছবি, বন্ধুত্ব আর প্রাণবন্ত কথোপকথনের জন্য আপনার নিজের আড্ডা।')">
<meta name="robots" content="{{ auth()->check() ? 'noindex,nofollow' : 'index,follow' }}">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:title" content="@yield('title', $siteTitles['site.name'] ?? 'Adda') | {{ $siteTitles['site.name'] ?? 'Adda' }}"><meta property="og:type" content="website">
<meta property="og:description" content="@yield('description','বাংলাদেশের গল্প, ছবি, বন্ধুত্ব আর প্রাণবন্ত কথোপকথনের জন্য আপনার নিজের আড্ডা।')">
<meta property="og:image" content="{{ asset('images/bangladesh/cox-bazar.jpg') }}">
<meta name="theme-color" content="#123a33">
<link rel="icon" href="{{ asset('favicon.ico') }}">
<link rel="stylesheet" href="{{ asset('app.css') }}?v={{ filemtime(public_path('app.css')) }}">
@stack('head')
</head><body>
<header class="site-header">
    <a class="brand" href="{{ route('home') }}"><span class="brand-mark"><i></i><i></i><i></i></span><span><b>{{ $siteTitles['site.name'] ?? 'Adda' }}</b><small>{{ $siteTitles['site.tagline'] ?? 'বাংলাদেশের আড্ডা' }}</small></span></a>
    <button class="nav-toggle" type="button" aria-label="মেনু খুলুন" aria-expanded="false" aria-controls="site-nav"><span></span><span></span><span></span></button>
    <nav class="site-nav" id="site-nav" aria-label="প্রধান নেভিগেশন">
        @auth
            <a href="/feed" class="{{ request()->routeIs('feed') ? 'active' : '' }}">{{ $siteTitles['nav.feed'] ?? 'ফিড' }}</a>
            <a href="/reels">{{ $siteTitles['nav.reels'] ?? 'রিলস' }}</a><a href="/market">{{ $siteTitles['nav.market'] ?? 'মার্কেট' }}</a><a href="/spaces">{{ $siteTitles['nav.spaces'] ?? 'কমিউনিটি' }}</a><a href="/live">{{ $siteTitles['nav.live'] ?? 'লাইভ' }}</a>
            <a href="/friends" class="{{ request()->is('friends') ? 'active' : '' }}">{{ $siteTitles['nav.friends'] ?? 'বন্ধু' }}@if($pendingFriends)<span class="badge" aria-label="{{ $pendingFriends }} friend requests">{{ $pendingFriends > 99 ? '99+' : $pendingFriends }}</span>@endif</a>
            <a href="/notes" class="{{ request()->is('notes') ? 'active' : '' }}">{{ $siteTitles['nav.notifications'] ?? 'নোটিফিকেশন' }}@if($unreadNotes)<span class="badge" aria-label="{{ $unreadNotes }} unread">{{ $unreadNotes > 99 ? '99+' : $unreadNotes }}</span>@endif</a><a href="/security">{{ $siteTitles['nav.security'] ?? 'নিরাপত্তা' }}</a><a href="/u/{{ auth()->id() }}">{{ $siteTitles['nav.profile'] ?? 'প্রোফাইল' }}</a>
            @can('manage-site-titles')<a href="{{ route('admin.site-titles.index') }}">{{ $siteTitles['nav.site_titles'] ?? 'শিরোনাম সম্পাদনা' }}</a>@endcan
            <form method="post" action="/logout">@csrf<button class="nav-login" type="submit">{{ $siteTitles['nav.logout'] ?? 'লগ আউট' }}</button></form>
        @else
            <a href="#about">{{ $siteTitles['nav.about'] ?? 'পরিচিতি' }}</a><a href="#destinations">{{ $siteTitles['nav.destinations'] ?? 'বাংলাদেশ' }}</a><a class="nav-login" href="/login">{{ $siteTitles['nav.login'] ?? 'প্রবেশ করুন' }}</a>
        @endauth
    </nav>
</header>
<main class="{{ request()->routeIs('home') ? 'page-home' : 'page-app' }}">
@if(session('status'))<p role="status">{{ session('status') }}</p>@endif
@if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
@yield('body')
</main>
<footer class="site-footer"><div><a class="brand brand-footer" href="{{ route('home') }}"><span class="brand-mark"><i></i><i></i><i></i></span><span><b>{{ $siteTitles['site.name'] ?? 'Adda' }}</b><small>{{ $siteTitles['site.tagline'] ?? 'বাংলাদেশের আড্ডা' }}</small></span></a><p>{{ $siteTitles['site.footer_tagline'] ?? 'কথা বলুন, গল্প ভাগ করুন, আপনজন খুঁজে নিন।' }}</p></div><span>{{ $siteTitles['site.footer_location'] ?? 'বাংলাদেশ থেকে, সবার জন্য' }} <i class="footer-heart">♥</i></span></footer>
<script src="{{ asset('app.js') }}?v={{ filemtime(public_path('app.js')) }}" defer></script>
@stack('scripts')
</body></html>
