@extends('layout')
@section('title', $siteTitles['page.friends'] ?? 'বন্ধু তালিকা')
@section('body')
<h1>{{ $siteTitles['page.friends'] ?? 'বন্ধু তালিকা' }}</h1>
<nav class="tabs" aria-label="Friend lists">
<a href="/friends" @class(['active' => $tab === 'all'])>All friends ({{ $counts['all'] }})</a>
<a href="/friends?tab=requests" @class(['active' => $tab === 'requests'])>Requests ({{ $counts['requests'] }})</a>
<a href="/friends?tab=sent" @class(['active' => $tab === 'sent'])>Sent ({{ $counts['sent'] }})</a>
<a href="/friends?tab=find" @class(['active' => $tab === 'find'])>Find people</a>
</nav>
<form class="search-form" action="/friends">
@if($tab !== 'all')<input type="hidden" name="tab" value="{{ $tab }}">@endif
<input name="q" value="{{ $q }}" placeholder="Search by name" aria-label="Search by name"><button aria-label="Search">⌕</button>
</form>
@forelse($people as $person)
<div class="card person">
<div class="person-id">@include('avatar', ['size' => 48])<div><a href="/u/{{ $person->id }}"><b>{{ $person->name }}</b></a>
@if($mutual[$person->id] ?? 0)<small>{{ $mutual[$person->id] }} mutual {{ Str::plural('friend', $mutual[$person->id]) }}</small>@endif
@if($person->bio)<p class="muted">{{ $person->bio }}</p>@endif
</div></div>
<div class="actions">
@if($status($person) === 'friends')<a class="btn" href="/chat/{{ $person->id }}">Message</a>@endif
@include('friend-buttons', ['state' => $status($person)])
</div>
</div>
@empty
<p class="empty">
@if($q !== '')No one matches “{{ $q }}”.
@elseif($tab === 'requests')No friend requests right now.
@elseif($tab === 'sent')You have no requests waiting.
@elseif($tab === 'find')Search by name to find people.
@else You have no friends yet. <a href="/friends?tab=find">Find people</a>.
@endif
</p>
@endforelse
{{ $people->links() }}
@endsection
