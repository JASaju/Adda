<?php
namespace App\Http\Controllers;
use App\Models\{Note, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FriendController
{
    public function index(Request $r)
    {
        $me = $r->user();
        $tab = in_array($r->query('tab'), ['requests', 'sent', 'find'], true) ? $r->query('tab') : 'all';
        $q = trim((string) $r->query('q'));
        $friendIds = $me->friendIds();
        $receivedIds = $me->requestsReceivedIds();
        $sentIds = $me->requestsSentIds();
        $mutual = $this->mutualCounts($me->id, $friendIds);

        $people = User::query()->whereKeyNot($me->id);
        if ($q !== '') $people->where('name', 'like', '%'.addcslashes($q, '%_\\').'%');
        match ($tab) {
            'requests' => $people->whereIn('id', $receivedIds),
            'sent' => $people->whereIn('id', $sentIds),
            // Without a search, only suggest people who share a friend with you.
            'find' => $q !== '' ? $people : $people->whereIn('id', array_diff(array_keys($mutual), $friendIds, $receivedIds, $sentIds)),
            default => $people->whereIn('id', $friendIds),
        };

        return view('friends', [
            'tab' => $tab,
            'q' => $q,
            'people' => $people->orderBy('name')->paginate(20)->withQueryString(),
            'counts' => ['all' => count($friendIds), 'requests' => count($receivedIds), 'sent' => count($sentIds)],
            'status' => fn (User $u): string => match (true) {
                in_array($u->id, $friendIds) => 'friends',
                in_array($u->id, $receivedIds) => 'received',
                in_array($u->id, $sentIds) => 'sent',
                default => 'none',
            },
            'mutual' => $mutual,
        ]);
    }

    /** Send a request, or accept one that is already waiting from this person. */
    public function store(Request $r, User $user)
    {
        $me = $r->user();
        abort_if($user->id === $me->id, 422);

        $status = $me->friendshipStatus($user);
        if ($status === 'received') {
            DB::table('friendships')->where('user_id', $user->id)->where('friend_id', $me->id)->update(['accepted' => 1]);
            Note::where('user_id', $me->id)->where('url', '/u/'.$user->id)->update(['seen' => 1]);
            Note::send($user->id, $me->name.' accepted your friend request', '/u/'.$me->id);
            return back()->with('status', 'You and '.$user->name.' are now friends.');
        }
        if ($status === 'none' && DB::table('friendships')->insertOrIgnore(['user_id' => $me->id, 'friend_id' => $user->id])) {
            Note::send($user->id, $me->name.' sent you a friend request', '/u/'.$me->id);
            return back()->with('status', 'Friend request sent.');
        }
        return back();
    }

    /** Unfriend, cancel your request, or decline theirs. */
    public function destroy(Request $r, User $user)
    {
        $me = $r->user();
        $status = $me->friendshipStatus($user);
        DB::table('friendships')
            ->where(fn ($q) => $q->where('user_id', $me->id)->where('friend_id', $user->id))
            ->orWhere(fn ($q) => $q->where('user_id', $user->id)->where('friend_id', $me->id))
            ->delete();
        // Drop the now-outdated "friend request" notifications on both sides.
        Note::where('text', 'like', '%friend request%')->where(fn ($q) => $q
            ->where(fn ($a) => $a->where('user_id', $me->id)->where('url', '/u/'.$user->id))
            ->orWhere(fn ($a) => $a->where('user_id', $user->id)->where('url', '/u/'.$me->id)))
            ->delete();

        return back()->with('status', match ($status) {
            'friends' => 'Removed '.$user->name.' from your friends.',
            'sent' => 'Friend request cancelled.',
            'received' => 'Friend request declined.',
            default => 'Nothing to remove.',
        });
    }

    /** [user id => number of friends you have in common] */
    private function mutualCounts(int $me, array $friendIds): array
    {
        $counts = [];
        $rows = DB::table('friendships')->where('accepted', 1)
            ->where(fn ($q) => $q->whereIn('user_id', $friendIds)->orWhereIn('friend_id', $friendIds))->get();
        foreach ($rows as $f) {
            foreach ([[$f->user_id, $f->friend_id], [$f->friend_id, $f->user_id]] as [$friend, $other]) {
                if ($other != $me && in_array($friend, $friendIds)) $counts[$other] = ($counts[$other] ?? 0) + 1;
            }
        }
        return $counts;
    }
}
