<?php

use App\Http\Middleware\CheckMinimumAge;
use App\Http\Middleware\CheckStudentLevel;
use App\Http\Middleware\VerifyCampusKey;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'campus.key' => VerifyCampusKey::class,
            'age' => CheckMinimumAge::class,
            'level' => CheckStudentLevel::class
        ]);
        // Ajout global du midlleware sur toute nos route
        // $middleware->append(VerifyCampusKey::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
