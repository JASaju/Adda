<?php
namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
            $d = $r->validate(['name' => 'required|string|max:80', 'type' => 'required|in:group,page']);
            $id = DB::table('spaces')->insertGetId($d + ['user_id' => $r->user()->id, 'created_at' => now()]);
            DB::table('space_user')->insert(['space_id' => $id, 'user_id' => $r->user()->id]);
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
            ->with('join', !$member);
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
