@php
    $public = request()->routeIs('home');
    $siteName = $siteTitles['site.name'] ?? 'Adda';
    $pageTitle = trim($__env->yieldContent('title', $siteName));
    $pageTitle = html_entity_decode($pageTitle, ENT_QUOTES);
    if ($public) $pageTitle = $siteTitles['seo.title'] ?? $pageTitle;
    $fullTitle = str_contains($pageTitle, $siteName) ? $pageTitle : $pageTitle.' | '.$siteName;
    $description = html_entity_decode(trim($__env->yieldContent('description', 'বাংলাদেশের গল্প, ছবি, বন্ধুত্ব আর প্রাণবন্ত কথোপকথনের জন্য আপনার নিজের আড্ডা।')), ENT_QUOTES);
    if ($public) $description = $siteTitles['seo.description'] ?? $description;
    $canonical = \App\Support\Seo::url(request()->path() === '/' ? '' : request()->path());
    $image = \App\Support\Seo::url('images/bangladesh/cox-bazar.jpg');
@endphp
<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ $public ? 'index,follow,max-image-preview:large' : 'noindex,nofollow' }}">
@if($public)
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="bn_BD">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:alt" content="সূর্যাস্তে কক্সবাজার সমুদ্রসৈকত">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">
@if(config('services.google.site_verification'))<meta name="google-site-verification" content="{{ config('services.google.site_verification') }}">@endif
<script type="application/ld+json">{!! \App\Support\Seo::jsonLd($siteName, $description) !!}</script>
@endif
