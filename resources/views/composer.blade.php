<form class="card" method="post" action="/posts" enctype="multipart/form-data">@csrf
<select name="kind">@foreach($kinds as $k => $label)<option value="{{ $k }}">{{ $label }}</option>@endforeach</select>
@isset($space)<input type="hidden" name="space_id" value="{{ $space }}">@endisset
<textarea name="body" placeholder="Write something" required>{{ old('body') }}</textarea>
@if(isset($kinds['reel']))<input type="file" name="video" accept="video/mp4,video/webm" required>@else<input type="file" name="image" accept="image/jpeg,image/png,image/webp,application/pdf">@endif
@if(isset($kinds['listing']))<input type="number" name="price" min="0" step="0.01" placeholder="Price" required>@endif
<select name="visibility"><option value="friends">Friends</option><option value="public">Public</option></select>
<button name="action" value="post">{{ $siteTitles['page.publish'] ?? 'পোস্ট প্রকাশ করুন' }}</button>
</form>
