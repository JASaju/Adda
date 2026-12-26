<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Makes the new "Friends" labels editable on the site-title page. No table changes. */
return new class extends Migration
{
    private const TITLES = ['nav.friends' => 'বন্ধু', 'page.friends' => 'বন্ধু তালিকা'];

    public function up(): void
    {
        if (! Schema::hasTable('site_titles')) {
            return;
        }
        foreach (self::TITLES as $slug => $value) {
            DB::table('site_titles')->insertOrIgnore([
                'slug' => $slug, 'locale' => 'bn', 'value' => $value,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('site_titles')) {
            DB::table('site_titles')->whereIn('slug', array_keys(self::TITLES))->delete();
        }
    }
};
