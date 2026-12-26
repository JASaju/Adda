<?php
namespace App\Http\Controllers;
use App\Support\Media;
use Illuminate\Support\Facades\{DB, Schema, Storage};

/** Admin page that shows why uploads might not appear on a server. */
class MediaCheckController
{
    public function __invoke()
    {
        $root = Storage::disk('local')->path('');
        $canWrite = rescue(function () {
            $disk = Storage::disk('local');
            $ok = $disk->put('.write-test', 'ok') && $disk->get('.write-test') === 'ok';
            $disk->delete('.write-test');
            return $ok;
        }, false, false);

        $missing = [];
        $total = 0;
        foreach ([['posts', 'image'], ['users', 'avatar'], ['header_images', 'path']] as [$table, $column]) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) continue;
            foreach (DB::table($table)->whereNotNull($column)->get(['id', $column]) as $row) {
                $total++;
                if (! Media::exists($row->$column)) $missing[] = "$table #{$row->id}: {$row->$column}";
            }
        }

        return view('admin.media', [
            'facts' => [
                'App folder' => base_path(),
                'Upload folder' => $root,
                'MEDIA_ROOT setting' => env('MEDIA_ROOT') ?: 'not set',
                'Can write to upload folder' => $canWrite ? 'Yes' : 'NO',
                'upload_max_filesize' => ini_get('upload_max_filesize'),
                'post_max_size' => ini_get('post_max_size'),
                'fileinfo extension' => extension_loaded('fileinfo') ? 'Yes' : 'NO',
                'Files listed in database' => $total,
                'Files missing on this server' => count($missing),
            ],
            'missing' => array_slice($missing, 0, 100),
        ]);
    }
}
