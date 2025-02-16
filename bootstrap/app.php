<?php

use App\Http\Middleware\EnsureSessionActive;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\Admin\AdminOnly;
use App\Http\Middleware\Market\MarketOnly;
use App\Http\Middleware\MarketAndAdminOnly;
use  App\Http\Middleware\AdminOrOwnerMiddleware;
use  App\Http\Middleware\OwnerOnlyMiddleware;
use App\Http\Middleware\Access\AdminOrCollectorOrMarketMiddleware;
use App\Http\Middleware\Access\AdminOrCollectorMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            \Illuminate\Routing\Middleware\ThrottleRequests::class,
        ]);

        //this fixes the csrf error, we simply exclude the api routes from csrf token validation
        $middleware->validateCsrfTokens(except: ['api/*']);

        // Custome middleware are registered here ⬇
        $middleware->alias([
            'verified' => \App\Http\Middleware\EnsureEmailIsVerified::class,
            'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
            'session.active' => EnsureSessionActive::class,
            'admin.only' => AdminOnly::class, // AdminOnly middleware
            'market.only' => MarketOnly::class, // MarketOnly middleware
            'market.and.admin.only' => MarketAndAdminOnly::class, // MarketAndAdminOnly middleware
            'admin.or.owner' => AdminOrOwnerMiddleware::class,
            'owner.only' => OwnerOnlyMiddleware::class,
            'admin.or.collector' => AdminOrCollectorMiddleware::class,
            'admin.or.collector.or.market' => AdminOrCollectorOrMarketMiddleware::class,
        ]);

        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
