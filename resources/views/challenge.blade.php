@extends('layout')
@section('title', $siteTitles['page.challenge'] ?? 'আপনার কোড লিখুন')
@section('body')
<h1>{{ $siteTitles['page.challenge'] ?? 'আপনার কোড লিখুন' }}</h1>
<form class="card" method="post">@csrf<input name="code" placeholder="6-digit or recovery code" autocomplete="one-time-code" required><button>Verify</button></form>
@endsection
