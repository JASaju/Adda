@extends('layout')
@section('title', $siteTitles['page.chat'] ?? 'চ্যাট')
@section('body')
<h1>{{ $user->name }}</h1>
@foreach($msgs as $m)<p class="{{ $m->sender_id === auth()->id() ? 'mine' : '' }}">{{ $m->body }}</p>@endforeach
<form method="post">@csrf<input name="body" placeholder="Message" required><button>Send</button></form>
@endsection
