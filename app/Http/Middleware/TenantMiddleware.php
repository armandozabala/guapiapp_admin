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
            return redirect()->route('no-access', ['reason' => 'no_tenant']);
        }

        $tenant = Tenant::withoutGlobalScopes()->find($user->tenant_id);

        if (!$tenant) {
            return redirect()->route('no-access', ['reason' => 'not_found']);
        }

        if (!$tenant->active) {
            return redirect()->route('no-access', ['reason' => 'suspended']);
        }

        app()->instance('currentTenant', $tenant);

        return $next($request);
    }
}
