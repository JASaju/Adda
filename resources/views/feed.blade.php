@extends('layout')
@section('title', $siteTitles['feed.page_title'] ?? 'বন্ধুদের আড্ডা')
@section('body')
<div class="app-heading"><div><span class="eyebrow">{{ $siteTitles['feed.kicker'] ?? 'আপনার কমিউনিটি' }}</span><h1>{{ $siteTitles['feed.page_title'] ?? 'বন্ধুদের আড্ডা' }}</h1><p>{{ $siteTitles['feed.description'] ?? 'নতুন পোস্ট, গল্প আর বন্ধুদের আপডেট একসঙ্গে দেখুন।' }}</p></div><form class="search-form"><input name="q" value="{{ request('q') }}" placeholder="{{ $siteTitles['feed.search'] ?? 'নামের মাধ্যমে খুঁজুন' }}" aria-label="{{ $siteTitles['feed.search'] ?? 'নামের মাধ্যমে খুঁজুন' }}"><button aria-label="খুঁজুন">⌕</button></form></div>
@foreach($found as $u)<p><a href="/u/{{ $u->id }}">{{ $u->name }}</a></p>@endforeach
@foreach($requests as $u)
<div class="card person"><div class="person-id">@include('avatar', ['person' => $u])<div><a href="/u/{{ $u->id }}"><b>{{ $u->name }}</b></a> <small>sent you a friend request</small></div></div>@include('friend-buttons', ['person' => $u, 'state' => 'received'])</div>
@endforeach
@if($stories->count())<h2>{{ $siteTitles['feed.stories'] ?? 'গল্প' }}</h2><div class="row">@foreach($stories as $s)<a class="card" href="/p/{{ $s->id }}">{{ $s->user->name }}</a>@endforeach</div>@endif
@include('composer',['kinds'=>['post'=>'Post','story'=>'Story (24 hours)']])
@include('posts')
@endsection
