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
        
        // Remove ValidatePostSize middleware to allow large uploads
        $middleware->remove(\Illuminate\Http\Middleware\ValidatePostSize::class);
        
        // Tambahkan alias untuk RoleMiddleware Anda di sini
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'admin' => \App\Http\Middleware\IsAdmin::class,
            'verifikator' => \App\Http\Middleware\VerifikatorMiddleware::class,
            'keuangan' => \App\Http\Middleware\KeuanganMiddleware::class,
            'admin.verifikator' => \App\Http\Middleware\AdminOrVerifikator::class,
        ]);
        
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();