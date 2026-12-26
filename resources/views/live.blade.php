@extends('layout')
@section('title', $siteTitles['page.live'] ?? 'লাইভ ভিডিও')
@section('body')
<h1>{{ $siteTitles['page.live'] ?? 'লাইভ ভিডিও' }}</h1><p>{{ $siteTitles['page.live.description'] ?? 'একটি রুম শুরু করুন, তারপর তার লিংক পোস্ট বা চ্যাটে শেয়ার করুন।' }}</p>
<p><a href="{{ $room }}" target="_blank" rel="noopener noreferrer">{{ $siteTitles['page.live.start'] ?? 'লাইভ রুম শুরু করুন' }}</a></p><p>{{ $room }}</p>
@endsection
