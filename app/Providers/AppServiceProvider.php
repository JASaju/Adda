<?php

namespace App\Providers;

use App\Models\Note;
use App\Models\User;
use App\Support\SiteTitles;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(SiteTitles::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::define('manage-site-titles', fn (User $user): bool => (bool) $user->is_admin);

        // Badges in the top menu.
        View::composer('layout', function ($view): void {
            $me = auth()->user();
            $view->with([
                // rescue(): a missing table must not take down every page.
                'unreadNotes' => $me ? rescue(fn () => Note::where('user_id', $me->id)->where('seen', 0)->count(), 0, false) : 0,
                'pendingFriends' => $me ? rescue(fn () => count($me->requestsReceivedIds()), 0, false) : 0,
            ]);
        });

        View::composer('*', function ($view): void {
            $view->with('siteTitles', app(SiteTitles::class)->all());
        });
    }
}
