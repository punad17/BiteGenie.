<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {
        // Laravel's built-in web and auth middleware are used by the route definitions.
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Keep framework defaults; production errors are hidden by APP_DEBUG=false.
    })->create();
