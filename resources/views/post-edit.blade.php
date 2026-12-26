@extends('layout')
@section('title', 'Edit post')
@section('body')
<h1>Edit post</h1>
<form class="card edit-post" method="post" action="/posts/{{ $post->id }}" enctype="multipart/form-data">@csrf @method('PUT')
<label>Text<textarea name="body" rows="6" maxlength="5000" required>{{ old('body', $post->body) }}</textarea></label>
@if($post->kind === 'listing')<label>Price (৳)<input type="number" name="price" min="0" step="0.01" value="{{ old('price', $post->price) }}" required></label>@endif
@unless($post->space_id)
<label>Who can see it<select name="visibility">
<option value="friends" @selected(old('visibility', $post->visibility) === 'friends')>Friends</option>
<option value="public" @selected(old('visibility', $post->visibility) === 'public')>Public</option>
</select></label>
@endunless
@if($post->kind === 'reel')
<label>Replace video (optional)<input type="file" name="video" accept="video/mp4,video/webm"></label>
@else
<label>{{ $post->image ? 'Replace the attachment (optional)' : 'Add a photo, PDF or video (optional)' }}<input type="file" name="image" accept="image/jpeg,image/png,image/webp,application/pdf{{ in_array($post->kind, ['post', 'story']) ? ',video/mp4,video/webm' : '' }}"></label>
@if($post->image)<label class="check"><input type="checkbox" name="remove_image" value="1"> Remove the current attachment</label>@endif
@endif
<div class="actions"><button>Save changes</button><a href="/p/{{ $post->id }}">Cancel</a></div>
</form>
@endsection
