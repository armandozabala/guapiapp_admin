<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOnly
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();

        if (!$user || !($user->isAdmin() || $user->isSuperAdmin())) {
            abort(403);
        }

        return $next($request);
    }
}
