<?php

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'aktif' => EnsureUserIsActive::class,
        ]);

        // Pengguna yang sudah login dan membuka /login diarahkan ke dashboard role-nya.
        // Bila role akun tidak dikenal, dashboardRoute() jatuh ke 'login' sehingga terjadi redirect berulang
        // (login -> dashboard -> login). Akun seperti itu dikeluarkan dulu agar form login tampil.
        $middleware->redirectUsersTo(function () {
            $route = auth()->user()->dashboardRoute();
            if ($route === 'login') {
                auth()->logout();
            }

            return route($route);
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
