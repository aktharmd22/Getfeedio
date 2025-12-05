<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__.'/../routes/web.php',
            __DIR__.'/../routes/admin.php',
            __DIR__.'/../routes/app.php',
            __DIR__.'/../routes/onboarding.php',
        ],
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Middleware Aliases
        $middleware->alias([
            'superadmin' => \App\Http\Middleware\SuperAdminMiddleware::class,
            'business'   => \App\Http\Middleware\BusinessMiddleware::class,
            'onboarded' => \App\Http\Middleware\EnsureBusinessOnboarded::class,
        ]);



    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // future exception handling
    })
    ->create();
