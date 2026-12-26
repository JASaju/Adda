@extends('layout')
@section('title', $siteTitles['page.reset_password'] ?? 'পাসওয়ার্ড রিসেট')
@section('body')
<h1>{{ $siteTitles['page.reset_password'] ?? 'পাসওয়ার্ড রিসেট' }}</h1>
<form class="card" method="post" action="/reset">@csrf<input type="hidden" name="token" value="{{ $token }}">
<input type="email" name="email" value="{{ request('email') }}" required>
<input type="password" name="password" placeholder="New password" required>
<input type="password" name="password_confirmation" placeholder="Repeat it" required><button>Change password</button></form>
@endsection
