@extends('layout')
@section('title', $user->name)
@section('body')
@include('slideshow')
<div class="person-id profile-head">@include('avatar', ['person' => $user, 'size' => 96])<div><h1>{{ $user->name }}</h1><p>{{ $user->bio }}</p></div></div>
@if($user->showsDetailsTo(auth()->user()) && ($user->mobile || $user->address || $user->birth_date || $user->gender))
<dl class="card details">
@if($user->mobile)<dt>Mobile</dt><dd><a href="tel:{{ str_replace([' ', '-'], '', $user->mobile) }}">{{ $user->mobile }}</a></dd>@endif
@if($user->address)<dt>Address</dt><dd>{{ $user->address }}</dd>@endif
@if($user->birth_date)<dt>Date of birth</dt><dd>{{ $user->birth_date->format('j F Y') }}</dd>@endif
@if($user->gender)<dt>Gender</dt><dd>{{ ucfirst($user->gender) }}</dd>@endif
@if($user->id === auth()->id())<dt>Visible to</dt><dd>{{ ['private' => 'Only me', 'friends' => 'Friends', 'public' => 'All members'][$user->details_visibility] ?? 'Only me' }}</dd>@endif
</dl>
@endif
@if($friendship === 'self')
<p><a href="/friends">{{ $friendCount }} {{ Str::plural('friend', $friendCount) }}</a></p>
<p class="actions"><a class="btn" href="/profile/edit">Edit profile</a> <a class="btn" href="/headers">Header pictures</a></p>
@else
<div class="actions">
@if($friendship === 'friends')<a class="btn" href="/chat/{{ $user->id }}">Send message</a>@endif
@include('friend-buttons', ['person' => $user, 'state' => $friendship])
</div>
@endif
@include('posts')
@endsection
