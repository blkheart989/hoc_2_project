<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckUserOwnership;
use App\Http\Middleware\RegenerateSessionId;
use App\Http\Middleware\AdminAuth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register middleware aliases (for use in routes)
        $middleware->alias([
            'check.ownership' => CheckUserOwnership::class,
            'admin.auth' => AdminAuth::class,
        ]);
        
        // Register global middleware (runs on every request)
        $middleware->append([
            RegenerateSessionId::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();