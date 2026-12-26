@extends('layout')
@section('title', $siteTitles['page.notifications'] ?? 'নোটিফিকেশন')
@section('body')
<h1>{{ $siteTitles['page.notifications'] ?? 'নোটিফিকেশন' }}</h1>
<nav class="tabs" aria-label="Notification filter">
<a href="/notes" @class(['active' => $filter === 'all'])>All</a>
<a href="/notes?filter=unread" @class(['active' => $filter === 'unread'])>Unread ({{ $unread }})</a>
</nav>
<div class="actions toolbar">
@if($unread)<form method="post" action="/notes/read-all">@csrf<button>Mark all as read</button></form>@endif
@if($notes->total())<form method="post" action="/notes" data-confirm="Delete ALL your notifications? This cannot be undone.">@csrf @method('DELETE')<button class="secondary">Delete all</button></form>@endif
</div>
@forelse($notes as $n)
<div @class(['card', 'note', 'unread' => ! $n->seen])>
<form class="note-open" method="post" action="/notes/{{ $n->id }}/open">@csrf
<button><span>@unless($n->seen)<i class="dot" title="Unread"></i>@endunless{{ $n->text }}</span><small>{{ $n->created_at?->diffForHumans() }}</small></button>
</form>
<details class="menu"><summary aria-label="Notification options">⋯</summary><div>
<form method="post" action="/notes/{{ $n->id }}">@csrf @method('PATCH')<button>{{ $n->seen ? 'Mark as unread' : 'Mark as read' }}</button></form>
<form method="post" action="/notes/{{ $n->id }}">@csrf @method('DELETE')<button>Delete</button></form>
</div></details>
</div>
@empty
<p class="empty">{{ $filter === 'unread' ? 'No unread notifications.' : 'No notifications yet.' }}</p>
@endforelse
{{ $notes->links() }}
@endsection
