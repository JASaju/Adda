@if($slides->count())
<div class="slides" data-slides>
<div class="slides-track">
@foreach($slides as $slide)
<figure><img src="/headers/{{ $slide->id }}/image?v={{ crc32($slide->path) }}" alt="{{ $slide->caption ?? 'Header picture '.$loop->iteration }}">@if($slide->caption)<figcaption>{{ $slide->caption }}</figcaption>@endif</figure>
@endforeach
</div>
@if($slides->count() > 1)
<button type="button" class="slides-prev" data-slide="-1" aria-label="Previous picture">‹</button>
<button type="button" class="slides-next" data-slide="1" aria-label="Next picture">›</button>
@endif
</div>
@endif
