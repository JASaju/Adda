<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SiteTitles
{
    private ?array $titles = null;

    public function all(): array
    {
        if ($this->titles !== null) {
            return $this->titles;
        }

        if (! Schema::hasTable('site_titles')) {
            return $this->titles = [];
        }

        $this->titles = DB::table('site_titles')
            ->where('locale', 'bn')
            ->pluck('value', 'slug')
            ->all();

        if (app()->getLocale() !== 'bn') {
            $this->titles = array_replace(
                $this->titles,
                DB::table('site_titles')
                    ->where('locale', app()->getLocale())
                    ->pluck('value', 'slug')
                    ->all(),
            );
        }

        return $this->titles;
    }

    public function clear(): void
    {
        $this->titles = null;
    }
}
