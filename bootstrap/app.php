<?php

use App\Http\Middleware\CekPeran;
use App\Http\Middleware\WajibGantiPassword;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'peran'       => CekPeran::class,
            'wajib.ganti' => WajibGantiPassword::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Permintaan ke /api selalu dijawab JSON (termasuk 401 dan 404),
        // tidak dialihkan ke halaman login web
        $exceptions->shouldRenderJsonWhen(fn ($request, $e) => $request->is('api/*') || $request->expectsJson());
    })->create();