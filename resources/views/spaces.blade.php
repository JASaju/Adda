@extends('layout')
@section('title', $siteTitles['page.spaces'] ?? 'গ্রুপ ও পেজ')
@section('body')
<h1>{{ $siteTitles['page.spaces'] ?? 'গ্রুপ ও পেজ' }}</h1>
<form class="card" method="post">@csrf<input name="name" placeholder="Name" required><select name="type"><option value="group">Group</option><option value="page">Page</option></select><button>Create</button></form>
@foreach($spaces as $s)<p><a href="/spaces/{{ $s->id }}">{{ $s->name }}</a> ({{ $s->type }})</p>@endforeach
@endsection
