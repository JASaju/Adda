@forelse($posts as $p)
<article class="card" id="post-{{ $p->id }}">
<header class="post-head">
<div class="person-id">@include('avatar', ['person' => $p->user])<div><a href="/u/{{ $p->user_id }}"><b>{{ $p->user->name }}</b></a>
<small><a href="/p/{{ $p->id }}">{{ $p->created_at->diffForHumans() }}</a>@if($p->updated_at?->gt($p->created_at)) · Edited @endif @unless($p->space_id) · {{ $p->visibility === 'public' ? 'Public' : 'Friends' }}@endunless</small></div></div>
@if($p->user_id === auth()->id())
<details class="menu"><summary aria-label="Post options">⋯</summary><div>
<a href="/posts/{{ $p->id }}/edit">Edit post</a>
<form method="post" action="/posts/{{ $p->id }}" data-confirm="Delete this post and all its comments? This cannot be undone.">@csrf @method('DELETE')<button>Delete post</button></form>
</div></details>
@endif
</header>
<p class="post-body">{{ \App\Support\Media::linkify($p->body) }}</p>
@if($youtube = \App\Support\Media::youtubeId($p->body))
<iframe class="youtube" src="https://www.youtube-nocookie.com/embed/{{ $youtube }}" title="YouTube video" loading="lazy" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
@endif
@if($p->price !== null)<p><b>৳ {{ $p->price }}</b> <a href="/u/{{ $p->user_id }}">Contact seller</a></p>@endif
@if($p->image && ! \App\Support\Media::exists($p->image))<p class="muted">The attached file is missing on the server.</p>
@elseif(\App\Support\Media::isVideo($p->image))<video src="/posts/{{ $p->id }}/image?v={{ $p->updated_at?->timestamp }}" controls playsinline preload="metadata"></video>
@elseif(str_ends_with($p->image ?? '', '.pdf'))<p><a href="/posts/{{ $p->id }}/image">Download PDF</a></p>
@elseif($p->image)<img src="/posts/{{ $p->id }}/image?v={{ $p->updated_at?->timestamp }}" alt="Photo shared by {{ $p->user->name }}">@endif
<form method="post" action="/posts/{{ $p->id }}/like">@csrf<button @class(['secondary' => ! $p->liked])>{{ $p->liked ? 'Unlike' : 'Like' }} ({{ $p->likes_count }})</button></form>
<div class="comments">
@foreach($p->comments as $c)
<div class="comment" id="c{{ $c->id }}">
<p>@include('avatar', ['person' => $c->user, 'size' => 24]) <a href="/u/{{ $c->user_id }}"><b>{{ $c->user->name }}</b></a> {{ \App\Support\Media::linkify($c->body) }}</p>
<small>{{ $c->created_at?->diffForHumans() }}@if($c->updated_at?->gt($c->created_at)) · Edited @endif</small>
@if($c->user_id === auth()->id())
<details class="edit"><summary>Edit</summary>
<form method="post" action="/comments/{{ $c->id }}">@csrf @method('PUT')<input name="body" value="{{ $c->body }}" maxlength="1000" required aria-label="Edit your comment"><button>Save</button></form>
</details>
@endif
@if($c->user_id === auth()->id() || $p->user_id === auth()->id())
<form class="inline" method="post" action="/comments/{{ $c->id }}" data-confirm="Delete this comment?">@csrf @method('DELETE')<button class="link">Delete</button></form>
@endif
</div>
@endforeach
</div>
<form class="comment-new" method="post" action="/posts/{{ $p->id }}/comments">@csrf<input name="body" placeholder="Write a comment" maxlength="1000" required aria-label="Write a comment"><button>Comment</button></form>
</article>
@empty <p class="empty">{{ request()->is('p/*') ? 'This post is not available. It may have been deleted, or it is not shared with you.' : 'No posts yet.' }}</p>
@endforelse
{{ $posts->links() }}
