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
            'role.admin' => \App\Http\Middleware\EnsureRoleIsAdmin::class,
            'role.siswa' => \App\Http\Middleware\EnsureRoleIsSiswa::class,
        ]);

        $middleware->redirectTo(
            guests: '/login',
            users: function () {
                if (auth()->check() && auth()->user()->isAdmin()) {
                    return route('admin.dashboard');
                }
                return route('siswa.dashboard');
            }
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
