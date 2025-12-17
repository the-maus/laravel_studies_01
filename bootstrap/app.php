<?php

use App\Http\Middleware\EndMiddleware;
use App\Http\Middleware\StartMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // add middleware to execute before for all current and future routes
        // $middleware->prepend([StartMiddleware::class]);

        // add middleware to execute after the response for all current and future routes
        // $middleware->append([EndMiddleware::class]);

        //create middleware group
        $middleware->prependToGroup('run_before', [StartMiddleware::class]);

        $middleware->appendToGroup('run_after', [EndMiddleware::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
