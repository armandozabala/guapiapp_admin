<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Carbon::setLocale('es');

        Gate::define('manage-clients', fn(User $user) => $user->isAdmin());
        Gate::define('manage-users', fn(User $user) => $user->isAdmin());

        Gate::define('access-client', function (User $user, Client $client) {
            if ($user->isAdmin()) return true;
            return $user->clients()->where('clients.id', $client->id)->exists();
        });
    }
}
