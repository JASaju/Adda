<?php
namespace App\Http\Controllers;
use App\Models\{Message, Note, Post, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};

class SocialController
{
    public function feed(Request $r)
    {
        $me = $r->user();
        $q = trim((string) $r->query('q'));
        return view('feed', [
            'posts' => Post::visibleTo($me)->where('kind','post')->forCards($me)->latest()->paginate(15),
            'stories' => Post::visibleTo($me)->where('kind','story')->with('user')->latest()->limit(30)->get(),
            'found' => $q ? User::where('name','like','%'.addcslashes($q,'%_\\').'%')->limit(10)->get() : [],
            'requests' => User::whereIn('id', DB::table('friendships')->where('friend_id',$me->id)->where('accepted',0)->pluck('user_id'))->get(),
        ]);
    }
    public function profile(Request $r, User $user)
    {
        return view('profile', [
            'user' => $user,
            'friendship' => $r->user()->friendshipStatus($user),
            'friendCount' => count($user->friendIds()),
            'posts' => Post::visibleTo($r->user())->where('user_id',$user->id)->where('kind','post')->forCards($r->user())->latest()->paginate(15),
        ]);
    }
    public function store(Request $r)
    {
        $d = $r->validate([
            'body' => 'required|string|max:5000',
            'kind' => 'required|in:post,story,reel,listing',
            'space_id' => 'nullable|integer|exists:spaces,id',
            'price' => 'required_if:kind,listing|nullable|numeric|min:0|max:999999999',
            'video' => 'required_if:kind,reel|nullable|mimetypes:video/mp4,video/webm|max:51200',
            'visibility' => 'required|in:public,friends',
            'image' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:4096',
        ]);
        if ($id = $d['space_id'] ?? null) {
            $s = DB::table('spaces')->find($id);
            $ok = $s->type === 'page' ? $s->user_id == $r->user()->id
                : DB::table('space_user')->where('space_id',$id)->where('user_id',$r->user()->id)->exists();
            abort_unless($ok && $d['kind'] === 'post', 403);
        }
        unset($d['video']);
        $d['image'] = $r->file($d['kind'] === 'reel' ? 'video' : 'image')?->store('posts','local');
        $post = Post::create($d + ['user_id' => $r->user()->id]);
        // Tell friends about new timeline posts (not stories, and not group or page posts).
        if (empty($d['space_id']) && $post->kind !== 'story') {
            $what = ['post' => 'shared a new post', 'reel' => 'shared a new reel', 'listing' => 'listed an item for sale'][$post->kind];
            foreach ($r->user()->friendIds() as $friend) Note::send($friend, $r->user()->name.' '.$what, '/p/'.$post->id);
        }
        return back()->with('status', 'Published.');
    }
    private function visible(Request $r, Post $post): Post
    {
        return Post::visibleTo($r->user())->findOrFail($post->id);
    }
    public function image(Request $r, Post $post)
    {
        $p = $this->visible($r, $post);
        abort_unless($p->image, 404);
        $path = Storage::disk('local')->path($p->image);
        return str_ends_with($p->image, '.pdf') ? response()->download($path, 'post-'.$p->id.'.pdf') : response()->file($path);
    }
    public function like(Request $r, Post $post)
    {
        $x = $this->visible($r, $post)->likes()->toggle($r->user()->id);
        $text = $r->user()->name.' liked your post';
        // Remove the old notice first so like / unlike / like does not stack up.
        Note::where('user_id', $post->user_id)->where('url', '/p/'.$post->id)->where('text', $text)->delete();
        if ($x['attached']) Note::send($post->user_id, $text, '/p/'.$post->id);
        return back()->withFragment('post-'.$post->id);
    }
    public function comment(Request $r, Post $post)
    {
        $comment = $this->visible($r, $post)->comments()->create($r->validate(['body' => 'required|string|max:1000']) + ['user_id' => $r->user()->id]);
        Note::send($post->user_id, $r->user()->name.' commented on your post', '/p/'.$post->id.'#c'.$comment->id);
        return back()->withFragment('c'.$comment->id);
    }
    private function owned(Request $r, Post $post): Post
    {
        abort_unless((int) $post->user_id === $r->user()->id, 403);
        return $post;
    }
    public function edit(Request $r, Post $post)
    {
        return view('post-edit', ['post' => $this->owned($r, $post)]);
    }
    public function update(Request $r, Post $post)
    {
        $this->owned($r, $post);
        $reel = $post->kind === 'reel';
        $d = $r->validate([
            'body' => 'required|string|max:5000',
            'visibility' => ($post->space_id ? 'nullable' : 'required').'|in:public,friends',
            'price' => ($post->kind === 'listing' ? 'required' : 'nullable').'|numeric|min:0|max:999999999',
            'image' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:4096',
            'video' => 'nullable|mimetypes:video/mp4,video/webm|max:51200',
            'remove_image' => 'nullable|boolean',
        ]);
        $changes = ['body' => $d['body']];
        if (! $post->space_id) $changes['visibility'] = $d['visibility'];
        if ($post->kind === 'listing') $changes['price'] = $d['price'];

        $old = $post->image;
        if ($file = $r->file($reel ? 'video' : 'image')) $changes['image'] = $file->store('posts', 'local');
        elseif (! $reel && $r->boolean('remove_image')) $changes['image'] = null;

        $post->update($changes);
        // Delete the replaced file only after the new row is saved.
        if ($old && $old !== $post->image) Storage::disk('local')->delete($old);

        return redirect('/p/'.$post->id)->with('status', 'Post updated.');
    }
    public function destroy(Request $r, Post $post)
    {
        $this->owned($r, $post);
        $file = $post->image;
        Note::forgetPost($post->id);
        $post->delete();
        if ($file) Storage::disk('local')->delete($file);
        // The post's own page would be empty now, so go to the feed instead.
        $from = (string) parse_url(url()->previous(), PHP_URL_PATH);
        $gone = preg_match('#/(p/'.$post->id.'|posts/'.$post->id.'/edit)$#', $from);
        return ($gone ? redirect('/feed') : back())->with('status', 'Post deleted.');
    }
    public function chat(Request $r, User $user)
    {
        $me = $r->user();
        abort_unless(in_array($user->id, $me->friendIds()), 403);
        if ($r->isMethod('post')) {
            Message::create($r->validate(['body' => 'required|string|max:2000']) + ['sender_id' => $me->id, 'receiver_id' => $user->id]);
            Note::send($user->id, $me->name.' sent you a message', '/chat/'.$me->id);
            return back();
        }
        $msgs = Message::where(fn ($q) => $q->where('sender_id',$me->id)->where('receiver_id',$user->id))
            ->orWhere(fn ($q) => $q->where('sender_id',$user->id)->where('receiver_id',$me->id))
            ->latest('id')->limit(100)->get()->reverse();
        return view('chat', compact('user','msgs'));
    }
}
