<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\LogSlowPanelRequests;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Railway (ve diğer cloud platformları) reverse proxy arkasında çalışır.
        // TrustProxies olmadan HTTPS algılanamaz ve login/session sorunları oluşur.
        $middleware->trustProxies(at: '*');

        $middleware->appendToGroup('web', [
            LogSlowPanelRequests::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
