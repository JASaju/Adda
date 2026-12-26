<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Note extends Model
{
    public $timestamps = false;
    protected $fillable = ['user_id','text','url','seen','created_at'];
    protected function casts(): array
    {
        return ['seen' => 'boolean', 'created_at' => 'datetime'];
    }
    public static function send(int $to, string $text, string $url): void
    {
        // created_at is set here so it uses the app clock, like every other table.
        if ($to !== auth()->id()) static::create(['user_id' => $to, 'text' => mb_substr($text, 0, 200), 'url' => $url, 'created_at' => now()]);
    }
    /** Remove every notification that points at a post or at one of its comments. */
    public static function forgetPost(int $postId): void
    {
        static::where('url', '/p/'.$postId)->orWhere('url', 'like', '/p/'.$postId.'#%')->delete();
    }
}
