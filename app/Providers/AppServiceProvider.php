<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request): Limit {
            $username = Str::transliterate(Str::lower((string) $request->input('username_or_email')));

            return Limit::perMinute(5)->by($username.'|'.$request->ip());
        });

        Gate::define('view-dashboard', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-menu', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-order-history', fn (User $user): bool => $user->isAdmin());
    }
}
