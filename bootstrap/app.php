<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'webhook/whatsapp',
            'webhook/whatsapp/*',
        ]);
        $middleware->alias([
            'tenant'      => \App\Http\Middleware\TenantMiddleware::class,
            'superadmin'  => \App\Http\Middleware\SuperAdminOnly::class,
            'admin-only'  => \App\Http\Middleware\AdminOnly::class,
            'permission'  => \App\Http\Middleware\PermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
