<?php
namespace App\Support;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\ValidationException;

/** Uploaded files and shared links. */
class Media
{
    private const TYPES = [
        'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp',
        'pdf' => 'application/pdf', 'mp4' => 'video/mp4', 'm4v' => 'video/mp4', 'webm' => 'video/webm',
    ];

    /**
     * Save an upload and return its path.
     * Laravel's $file->store() opens getRealPath(), which some Windows setups return empty
     * ("Path cannot be empty"). getPathname() is the temporary file PHP actually wrote.
     */
    public static function store(UploadedFile $file, string $folder): string
    {
        $path = $folder.'/'.$file->hashName();
        $stream = @fopen($file->getPathname(), 'rb');
        $saved = $stream && Storage::disk('local')->put($path, $stream);
        if (is_resource($stream)) fclose($stream);
        if (! $saved) {
            throw ValidationException::withMessages(['file' => 'The file could not be saved on the server. Check that the upload folder is writable.']);
        }
        return $path;
    }

    public static function isVideo(?string $path): bool
    {
        return str_starts_with(self::TYPES[strtolower(pathinfo((string) $path, PATHINFO_EXTENSION))] ?? '', 'video/');
    }

    public static function exists(?string $path): bool
    {
        return $path && Storage::disk('local')->exists($path);
    }

    /** Send a private file. The type comes from the extension, so it does not depend on server extensions. */
    public static function send(?string $path)
    {
        abort_unless(self::exists($path), 404);
        $type = self::TYPES[strtolower(pathinfo($path, PATHINFO_EXTENSION))] ?? 'application/octet-stream';
        return response()->file(Storage::disk('local')->path($path), ['Content-Type' => $type]);
    }

    /** Largest upload, in MB, that this server accepts (capped at $cap). */
    public static function limitMb(int $cap): int
    {
        $limits = [$cap * 1048576];
        foreach (['upload_max_filesize', 'post_max_size'] as $key) {
            $bytes = ini_parse_quantity((string) ini_get($key));
            if ($bytes > 0) $limits[] = $bytes;
        }
        return max(1, intdiv(min($limits), 1048576));
    }

    public static function youtubeId(?string $text): ?string
    {
        $pattern = '~https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:[^\s#]*&)?v=|shorts/|live/|embed/)|youtu\.be/)([A-Za-z0-9_-]{11})(?![A-Za-z0-9_-])~';
        return preg_match($pattern, (string) $text, $m) ? $m[1] : null;
    }

    /** Escape text and turn web addresses into links. */
    public static function linkify(?string $text): HtmlString
    {
        $html = '';
        foreach (preg_split('~(https?://[^\s<>"\']+)~u', (string) $text, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [] as $i => $part) {
            $html .= $i % 2 ? '<a href="'.e($part).'" target="_blank" rel="noopener noreferrer nofollow">'.e($part).'</a>' : e($part);
        }
        return new HtmlString($html);
    }
}
