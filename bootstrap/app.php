<?php

use App\Http\Middleware\CheckUserSession;
use App\Http\Middleware\IsEmployer;
use App\Http\Middleware\IsApplicant;
use App\Http\Middleware\IsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register custom middleware alias here
        $middleware->alias([
            'checkUser' => CheckUserSession::class,
            'employer' => IsEmployer::class,
            'applicant' => IsApplicant::class,
            'admin' => IsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
