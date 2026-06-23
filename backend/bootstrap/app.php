<?php

use App\Http\Middleware\ContextScopeMiddleware;
use App\Http\Middleware\PreventDatabaseWritesMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Schedule;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'context.scope' => ContextScopeMiddleware::class,
            'prevent.db.writes' => PreventDatabaseWritesMiddleware::class,
        ]);
    })
    ->withSchedule(function () {
        Schedule::command('attendance:sync-snapshots')->dailyAt('00:00');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
