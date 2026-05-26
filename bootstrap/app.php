<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth; // Tambahkan ini

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // 1. Daftarkan alias middleware role
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        // 2. ATUR REDIRECT KHUSUS (Mencegah terlempar ke homelogin)
        $middleware->redirectUsersTo(function () {
            if (Auth::check()) {
                if (Auth::user()->role === 'admin') {
                    return route('admin.dashboard');
                } elseif (Auth::user()->role === 'petugas') {
                    return route('petugas.dashboard');
                }
            }
            return '/homelogin';
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();