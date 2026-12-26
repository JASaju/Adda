<?php
namespace App\Http\Controllers;
use App\Models\{HeaderImage, Note, Post};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};

class ExtraController
{
    private function posts(Request $r)
    {
        return Post::visibleTo($r->user())->forCards($r->user())->latest();
    }
    private function list(string $title, $q, array $kinds = [], ?int $space = null, ?string $titleKey = null)
    {
        return view('list', [
            'title' => $title,
            'titleKey' => $titleKey,
            'posts' => $q->paginate(10),
            'kinds' => $kinds,
            'space' => $space,
        ]);
    }
    public function show(Request $r, int $post) { return $this->list('Post', $this->posts($r)->whereKey($post), titleKey: 'page.post'); }
    public function reels(Request $r) { return $this->list('Reels', $this->posts($r)->where('kind','reel'), ['reel' => 'Reel'], titleKey: 'page.reels'); }
    public function market(Request $r) { return $this->list('Marketplace', $this->posts($r)->where('kind','listing'), ['listing' => 'Item for sale'], titleKey: 'page.market'); }
    public function spaces(Request $r)
    {
        if ($r->isMethod('post')) {
            $d = $r->validate(['name' => 'required|string|max:80', 'type' => 'required|in:group,page',
                'header_images' => 'nullable|array|max:'.HeaderImage::MAX, 'header_images.*' => HeaderController::RULE]);
            unset($d['header_images']);
            $id = DB::table('spaces')->insertGetId($d + ['user_id' => $r->user()->id, 'created_at' => now()]);
            DB::table('space_user')->insert(['space_id' => $id, 'user_id' => $r->user()->id]);
            HeaderImage::add($r->file('header_images', []), $r->user()->id, $id);
            return redirect('/spaces/'.$id);
        }
        return view('spaces', ['spaces' => DB::table('spaces')->orderByDesc('id')->paginate(30)]);
    }
    public function space(Request $r, int $id)
    {
        $s = DB::table('spaces')->find($id) ?? abort(404);
        $member = DB::table('space_user')->where('space_id',$id)->where('user_id',$r->user()->id)->exists();
        $canPost = $s->type === 'group' ? $member : $s->user_id == $r->user()->id;
        return $this->list($s->name, $this->posts($r)->where('space_id',$id), $canPost ? ['post' => 'Post'] : [], $id)
            ->with('join', !$member)
            ->with('slides', HeaderImage::slides((int) $s->user_id, $id))
            ->with('owned', (int) $s->user_id === $r->user()->id);
    }
    public function rename(Request $r, int $id)
    {
        $this->owner($r, $id);
        DB::table('spaces')->where('id', $id)->update($r->validate(['name' => 'required|string|max:80']) + ['updated_at' => now()]);
        return back()->with('status', 'Name updated.');
    }
    /** Deleting a group or page also removes its posts and header pictures. */
    public function destroy(Request $r, int $id)
    {
        $this->owner($r, $id);
        $posts = DB::table('posts')->where('space_id', $id)->get(['id', 'image']);
        $files = $posts->pluck('image')->merge(DB::table('header_images')->where('space_id', $id)->pluck('path'))->filter()->all();
        foreach ($posts as $post) Note::forgetPost($post->id);
        DB::table('spaces')->where('id', $id)->delete();
        Storage::disk('local')->delete($files);
        return redirect('/spaces')->with('status', 'Deleted.');
    }
    private function owner(Request $r, int $id): void
    {
        $s = DB::table('spaces')->find($id) ?? abort(404);
        abort_unless((int) $s->user_id === $r->user()->id, 403);
    }
    public function join(Request $r, int $id)
    {
        abort_unless(DB::table('spaces')->where('id',$id)->exists(), 404);
        DB::table('space_user')->insertOrIgnore(['space_id' => $id, 'user_id' => $r->user()->id]);
        return back();
    }
    public function live(Request $r)
    {
        return view('live', ['room' => 'https://meet.jit.si/adda-'.bin2hex(random_bytes(12))]);
    }
}
