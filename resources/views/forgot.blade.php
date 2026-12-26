@extends('layout')
@section('title', $siteTitles['page.forgot_password'] ?? 'পাসওয়ার্ড রিসেট')
@section('body')
<h1>{{ $siteTitles['page.forgot_password'] ?? 'পাসওয়ার্ড রিসেট' }}</h1>
<form class="card" method="post">@csrf<input type="email" name="email" placeholder="Email" required><button>Send reset link</button></form>
@endsection
