<?php
namespace App\Http\Controllers;
use App\Models\Note;
use Illuminate\Http\Request;

class NotificationController
{
    private function mine(Request $r)
    {
        return Note::where('user_id', $r->user()->id);
    }
    private function own(Request $r, Note $note): Note
    {
        abort_unless((int) $note->user_id === $r->user()->id, 404);
        return $note;
    }
    public function index(Request $r)
    {
        $filter = $r->query('filter') === 'unread' ? 'unread' : 'all';
        $q = $this->mine($r)->latest('id');
        if ($filter === 'unread') $q->where('seen', 0);
        return view('notes', [
            'notes' => $q->paginate(20)->withQueryString(),
            'filter' => $filter,
            'unread' => $this->mine($r)->where('seen', 0)->count(),
        ]);
    }
    public function open(Request $r, Note $note)
    {
        $this->own($r, $note)->update(['seen' => true]);
        // Only follow links inside this site.
        $local = str_starts_with($note->url, '/') && ! str_starts_with($note->url, '//');
        return redirect($local ? $note->url : '/notes');
    }
    public function toggle(Request $r, Note $note)
    {
        $this->own($r, $note)->update(['seen' => ! $note->seen]);
        return back();
    }
    public function readAll(Request $r)
    {
        $this->mine($r)->where('seen', 0)->update(['seen' => 1]);
        return back()->with('status', 'All notifications marked as read.');
    }
    public function destroy(Request $r, Note $note)
    {
        $this->own($r, $note)->delete();
        return back()->with('status', 'Notification deleted.');
    }
    public function clear(Request $r)
    {
        $this->mine($r)->delete();
        return redirect('/notes')->with('status', 'All notifications deleted.');
    }
}
