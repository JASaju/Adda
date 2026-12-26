<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class HeaderImage extends Model
{
    public const MAX = 5;
    protected $fillable = ['user_id', 'space_id', 'path', 'caption', 'position'];

    /** The slides of one profile ($spaceId null) or of one group or page. */
    public static function slides(int $userId, ?int $spaceId = null)
    {
        return static::query()
            ->when($spaceId, fn ($q) => $q->where('space_id', $spaceId), fn ($q) => $q->whereNull('space_id')->where('user_id', $userId))
            ->orderBy('position')->orderBy('id')->get();
    }

    /** @param \Illuminate\Http\UploadedFile[] $files */
    public static function add(array $files, int $userId, ?int $spaceId): void
    {
        $position = (int) static::slides($userId, $spaceId)->max('position');
        foreach ($files as $file) {
            static::create(['user_id' => $userId, 'space_id' => $spaceId, 'position' => ++$position,
                'path' => \App\Support\Media::store($file, 'headers')]);
        }
    }
}
