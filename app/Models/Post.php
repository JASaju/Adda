<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['user_id','kind','space_id','price','body','image','visibility'];
    public function user() { return $this->belongsTo(User::class); }
    public function comments() { return $this->hasMany(Comment::class); }
    public function likes() { return $this->belongsToMany(User::class, 'likes'); }

    /** Everything the post card needs, loaded in a few queries. */
    public function scopeForCards($q, User $u)
    {
        return $q->with(['user', 'comments' => fn ($c) => $c->oldest('id'), 'comments.user'])
            ->withCount('likes')
            ->withExists(['likes as liked' => fn ($l) => $l->whereKey($u->id)]);
    }

    public function scopeVisibleTo($q, User $u)
    {
        $ids = [...$u->friendIds(), $u->id];
        $open = fn ($s) => $s->select('id')->from('spaces')->where('type', 'page');
        $mine = fn ($s) => $s->select('space_id')->from('space_user')->where('user_id', $u->id);
        return $q->where(fn ($w) => $w
            ->where(fn ($a) => $a->whereNull('space_id')->where(fn ($v) => $v->where('visibility', 'public')->orWhereIn('user_id', $ids)))
            ->orWhereIn('space_id', $open)->orWhereIn('space_id', $mine))
            ->where(fn ($w) => $w->where('kind', '!=', 'story')->orWhere('created_at', '>', now()->subDay()));
    }
}
