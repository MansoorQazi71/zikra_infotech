<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        // The 'web' key defines your public-facing routes (e.g., the onboarding flow).
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',

        // The 'then' closure is the correct place to register tenant-specific routes.
        then: function () {
            // All routes in 'routes/tenant.php' will be wrapped with these middlewares.
            Route::middleware([
                'web',
            ])->group(base_path('routes/tenant.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        // You can add global middleware or aliases here if needed, but the Spatie
        // middleware should be applied directly to the tenant routes as shown above.
        // For example, if you wanted to add a 'needs_tenant' alias:
        // $middleware->alias([
        //      'needs_tenant' => \Spatie\Multitenancy\Http\Middleware\NeedsTenant::class,
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();