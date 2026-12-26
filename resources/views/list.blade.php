@extends('layout')
@section('title', ($titleKey && isset($siteTitles[$titleKey])) ? $siteTitles[$titleKey] : $title)
@section('body')
@if($space)@include('slideshow', ['slides' => $slides])@endif
<h1>{{ ($titleKey && isset($siteTitles[$titleKey])) ? $siteTitles[$titleKey] : $title }}</h1>
@if($owned ?? false)
<div class="actions owner-tools"><a class="btn" href="/spaces/{{ $space }}/headers">Header pictures</a>
<details class="menu"><summary aria-label="Page options">⋯</summary><div>
<form method="post" action="/spaces/{{ $space }}">@csrf @method('PUT')<input name="name" value="{{ $title }}" maxlength="80" required aria-label="Name"><button>Rename</button></form>
<form method="post" action="/spaces/{{ $space }}" data-confirm="Delete this and ALL posts in it? This cannot be undone.">@csrf @method('DELETE')<button>Delete</button></form>
</div></details></div>
@endif
@if($join ?? false)<form method="post" action="/spaces/{{ $space }}/join">@csrf<button>Join or follow</button></form>@endif
@if($kinds)@include('composer')@endif
@include('posts')
@endsection
