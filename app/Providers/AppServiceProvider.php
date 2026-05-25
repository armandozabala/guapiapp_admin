<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        if ($this->app->environment('production') || env('APP_ENV') === 'production') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        Carbon::setLocale('es');

        Gate::define('manage-clients',    fn(User $user) => $user->hasPermission('manage_businesses'));
        Gate::define('manage-users',      fn(User $user) => $user->hasPermission('manage_users'));
        Gate::define('view-whatsapp',     fn(User $user) => $user->hasPermission('view_whatsapp'));
        Gate::define('manage-employees',  fn(User $user) => $user->hasPermission('manage_employees'));
        Gate::define('manage-services',   fn(User $user) => $user->hasPermission('manage_services'));

        Gate::define('access-client', function (User $user, Client $client) {
            if ($user->isSuperAdmin()) return true;

            $assignments = $user->loadMissing('scopeAssignments')->scopeAssignments;

            if ($user->isAdmin() && $assignments->isEmpty()) {
                // Legacy admin with no tenant_id can access any client
                if (is_null($user->tenant_id)) return true;
                return $client->tenant_id === $user->tenant_id;
            }

            return $user->getScopedClientIds()->contains($client->id);
        });
    }
}
