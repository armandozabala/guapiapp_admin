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
        Carbon::setLocale('es');

        Gate::define('manage-clients', fn(User $user) => $user->hasPermission('manage_businesses'));
        Gate::define('manage-users',   fn(User $user) => $user->hasPermission('manage_users'));
        Gate::define('view-whatsapp',  fn(User $user) => $user->hasPermission('view_whatsapp'));

        Gate::define('access-client', function (User $user, Client $client) {
            if ($user->isSuperAdmin()) return true;

            // Admin with no scope assignments keeps tenant-wide access (migration compat)
            if ($user->isAdmin() && !$user->scopeAssignments()->exists()) {
                // Legacy: admin with no tenant_id can access any client
                if (is_null($user->tenant_id)) return true;
                return $client->tenant_id === $user->tenant_id;
            }

            return $user->getScopedClientIds()->contains($client->id);
        });
    }
}
