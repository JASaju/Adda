<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Auth;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Auth
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'bio', 'avatar', 'mobile', 'address', 'birth_date', 'gender', 'details_visibility'];

    protected $hidden = ['password', 'remember_token', 'two_factor_secret', 'two_factor_codes', 'mobile', 'address', 'birth_date', 'gender'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'two_factor_secret' => 'encrypted', 'two_factor_codes' => 'array', 'is_admin' => 'boolean', 'birth_date' => 'date'];
    }

    public function friendIds(): array
    {
        return DB::table('friendships')->where('accepted', 1)
            ->where(fn ($q) => $q->where('user_id', $this->id)->orWhere('friend_id', $this->id))
            ->get()->map(fn ($f) => $f->user_id == $this->id ? $f->friend_id : $f->user_id)->all();
    }

    public function requestsReceivedIds(): array
    {
        return DB::table('friendships')->where('friend_id', $this->id)->where('accepted', 0)->pluck('user_id')->all();
    }

    public function requestsSentIds(): array
    {
        return DB::table('friendships')->where('user_id', $this->id)->where('accepted', 0)->pluck('friend_id')->all();
    }

    /** May $viewer see this person's mobile, address, birth date and gender? */
    public function showsDetailsTo(User $viewer): bool
    {
        return $viewer->id === $this->id
            || $this->details_visibility === 'public'
            || ($this->details_visibility === 'friends' && in_array($viewer->id, $this->friendIds()));
    }

    /** self, friends, sent, received or none */
    public function friendshipStatus(User $other): string
    {
        return match (true) {
            $other->id === $this->id => 'self',
            in_array($other->id, $this->friendIds()) => 'friends',
            in_array($other->id, $this->requestsReceivedIds()) => 'received',
            in_array($other->id, $this->requestsSentIds()) => 'sent',
            default => 'none',
        };
    }
}
