<?php
namespace App\Http\Controllers;
use App\Models\HeaderImage;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Validation\ValidationException;

class HeaderController
{
    public const RULE = 'image|mimes:jpg,jpeg,png,webp|max:4096';

    /** Only the owner may manage a group's or page's header pictures. */
    private function space(Request $r, ?int $id): ?object
    {
        if (! $id) return null;
        $space = DB::table('spaces')->find($id) ?? abort(404);
        abort_unless((int) $space->user_id === $r->user()->id, 403);
        return $space;
    }
    private function own(Request $r, HeaderImage $header): HeaderImage
    {
        abort_unless((int) $header->user_id === $r->user()->id, 403);
        return $header;
    }
    public function index(Request $r, ?int $space = null)
    {
        $s = $this->space($r, $space);
        return view('headers', ['space' => $s, 'slides' => HeaderImage::slides($r->user()->id, $s?->id)]);
    }
    public function store(Request $r)
    {
        $d = $r->validate([
            'space_id' => 'nullable|integer',
            'header_images' => 'required|array|min:1|max:'.HeaderImage::MAX,
            'header_images.*' => self::RULE,
        ]);
        $space = $this->space($r, $d['space_id'] ?? null);
        if (HeaderImage::slides($r->user()->id, $space?->id)->count() + count($d['header_images']) > HeaderImage::MAX) {
            throw ValidationException::withMessages(['header_images' => 'You can have at most '.HeaderImage::MAX.' header pictures. Delete one first.']);
        }
        HeaderImage::add($d['header_images'], $r->user()->id, $space?->id);
        return back()->with('status', 'Header picture added.');
    }
    public function update(Request $r, HeaderImage $header)
    {
        $this->own($r, $header);
        $d = $r->validate(['caption' => 'nullable|string|max:120', 'image' => 'nullable|'.self::RULE]);
        $old = $header->path;
        $header->caption = $d['caption'] ?? null;
        if ($file = $r->file('image')) $header->path = $file->store('headers', 'local');
        $header->save();
        if ($old !== $header->path) Storage::disk('local')->delete($old);
        return back()->with('status', 'Header picture updated.');
    }
    /** Move a slide one place earlier or later. */
    public function move(Request $r, HeaderImage $header)
    {
        $this->own($r, $header);
        $step = $r->validate(['direction' => 'required|in:earlier,later'])['direction'] === 'earlier' ? -1 : 1;
        $ids = HeaderImage::slides($header->user_id, $header->space_id)->pluck('id')->all();
        $i = array_search($header->id, $ids);
        if (isset($ids[$i + $step])) {
            [$ids[$i], $ids[$i + $step]] = [$ids[$i + $step], $ids[$i]];
            foreach ($ids as $position => $id) HeaderImage::whereKey($id)->update(['position' => $position + 1]);
        }
        return back();
    }
    public function destroy(Request $r, HeaderImage $header)
    {
        $this->own($r, $header);
        $header->delete();
        Storage::disk('local')->delete($header->path);
        return back()->with('status', 'Header picture deleted.');
    }
    public function image(HeaderImage $header)
    {
        return Media::send($header->path);
    }
}
