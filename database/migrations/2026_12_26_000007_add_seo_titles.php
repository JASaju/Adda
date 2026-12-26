<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Search-result title and description, editable on the site-title page. */
return new class extends Migration
{
    private const TITLES = [
        'seo.title' => 'Adda – বাংলাদেশের আড্ডা | বন্ধু, গল্প ও কমিউনিটি',
        'seo.description' => 'Adda বাংলাদেশের সামাজিক আড্ডা। বন্ধুদের সঙ্গে যুক্ত হোন, ছবি ও ভিডিও শেয়ার করুন, গ্রুপ ও পেজে নিজের কমিউনিটি গড়ুন।',
    ];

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
