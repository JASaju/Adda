<?php

namespace App\Http\Controllers;

use App\Models\SiteTitle;
use App\Support\SiteTitles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SiteTitleController
{
    public function index(): View
    {
        return view('admin.site-titles', [
            'titles' => SiteTitle::query()->orderBy('locale')->orderBy('slug')->get(),
        ]);
    }

    public function update(Request $request, SiteTitles $siteTitles): RedirectResponse
    {
        $values = $request->validate([
            'titles' => ['required', 'array', 'min:1'],
            'titles.*' => ['required', 'string', 'max:500'],
        ])['titles'];

        $rows = SiteTitle::query()
            ->whereIn('id', array_keys($values))
            ->get()
            ->keyBy(fn (SiteTitle $title): string => (string) $title->id);

        abort_unless($rows->count() === count($values), 404);

        DB::transaction(function () use ($rows, $values): void {
            foreach ($values as $id => $value) {
                $title = $rows->get((string) $id);
                $title->value = $value;
                $title->save();
            }
        });

        $siteTitles->clear();

        return back()->with('status', 'শিরোনামগুলো আপডেট হয়েছে।');
    }
}
