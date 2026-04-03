<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();

        if (!$user || $user->isSuperAdmin()) {
            return $next($request);
        }

        if (!$user->tenant_id) {
            abort(403, 'Sin organización asignada.');
        }

        $tenant = Tenant::withoutGlobalScopes()->find($user->tenant_id);

        if (!$tenant) {
            abort(403, 'Organización no encontrada.');
        }

        if (!$tenant->active) {
            abort(403, 'Cuenta suspendida.');
        }

        app()->instance('currentTenant', $tenant);

        return $next($request);
    }
}
