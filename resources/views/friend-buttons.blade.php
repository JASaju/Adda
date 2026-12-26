<div class="actions">
@if($state === 'friends')
<form method="post" action="/friends/{{ $person->id }}" data-confirm="Remove {{ $person->name }} from your friends?">@csrf @method('DELETE')<button class="secondary">Unfriend</button></form>
@elseif($state === 'received')
<form method="post" action="/friends/{{ $person->id }}">@csrf<button>Accept</button></form>
<form method="post" action="/friends/{{ $person->id }}">@csrf @method('DELETE')<button class="secondary">Decline</button></form>
@elseif($state === 'sent')
<small>Request sent</small>
<form method="post" action="/friends/{{ $person->id }}">@csrf @method('DELETE')<button class="secondary">Cancel request</button></form>
@else
<form method="post" action="/friends/{{ $person->id }}">@csrf<button>Add friend</button></form>
@endif
</div>
