@extends('layout')
@section('title', 'Header pictures')
@section('body')
<h1>Header pictures{{ $space ? ': '.$space->name : '' }}</h1>
<p><a href="{{ $space ? '/spaces/'.$space->id : '/u/'.auth()->id() }}">← Back to {{ $space ? $space->type : 'my profile' }}</a></p>
@include('slideshow')
@if($slides->count() < \App\Models\HeaderImage::MAX)
<form class="card edit-post" method="post" action="/headers" enctype="multipart/form-data">@csrf
@if($space)<input type="hidden" name="space_id" value="{{ $space->id }}">@endif
<label>Add pictures (JPG, PNG or WEBP, up to {{ \App\Support\Media::limitMb(4) }} MB each, {{ \App\Models\HeaderImage::MAX - $slides->count() }} more allowed)<input type="file" name="header_images[]" accept="image/jpeg,image/png,image/webp" multiple required></label>
<div class="actions"><button>Upload</button></div>
</form>
@endif
@foreach($slides as $slide)
<div class="card slide-row">
<img src="/headers/{{ $slide->id }}/image?v={{ crc32($slide->path) }}" alt="Picture {{ $loop->iteration }}">
<form class="slide-edit" method="post" action="/headers/{{ $slide->id }}" enctype="multipart/form-data">@csrf @method('PUT')
<input name="caption" value="{{ $slide->caption }}" maxlength="120" placeholder="Caption (optional)" aria-label="Caption">
<label>Replace picture<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
<button>Save</button>
</form>
<div class="actions">
@unless($loop->first)<form method="post" action="/headers/{{ $slide->id }}/move">@csrf<input type="hidden" name="direction" value="earlier"><button class="secondary">Move earlier</button></form>@endunless
@unless($loop->last)<form method="post" action="/headers/{{ $slide->id }}/move">@csrf<input type="hidden" name="direction" value="later"><button class="secondary">Move later</button></form>@endunless
<form method="post" action="/headers/{{ $slide->id }}" data-confirm="Delete this header picture?">@csrf @method('DELETE')<button class="secondary">Delete</button></form>
</div>
</div>
@endforeach
@endsection
