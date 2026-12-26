@extends('layout')
@section('title', $siteTitles['page.spaces'] ?? 'গ্রুপ ও পেজ')
@section('body')
<h1>{{ $siteTitles['page.spaces'] ?? 'গ্রুপ ও পেজ' }}</h1>
<form class="card edit-post" method="post" enctype="multipart/form-data">@csrf
<label>Name<input name="name" value="{{ old('name') }}" maxlength="80" required></label>
<label>Type<select name="type"><option value="group">Group</option><option value="page">Page</option></select></label>
<label>Header pictures (optional, up to 5, shown as a slideshow)<input type="file" name="header_images[]" accept="image/jpeg,image/png,image/webp" multiple></label>
<div class="actions"><button>Create</button></div>
</form>
@foreach($spaces as $s)<p><a href="/spaces/{{ $s->id }}">{{ $s->name }}</a> ({{ $s->type }})</p>@endforeach
{{ $spaces->links() }}
@endsection
