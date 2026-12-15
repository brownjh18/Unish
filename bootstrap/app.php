<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'tenant.verified' => \App\Http\Middleware\EnsureTenantIsVerified::class,
        ]);

        // Pesapal IPN requests are server-to-server and carry no CSRF token.
        $middleware->validateCsrfTokens(except: [
            'pesapal/ipn',
            'pesapal/callback',
            'register/payment/ipn',
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\SetTenantContext::class,
            \App\Http\Middleware\EnsureTenantIsVerified::class,
            \App\Http\Middleware\LogActivity::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
