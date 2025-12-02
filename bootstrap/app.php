<?php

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
            'role' => \App\Http\Middleware\CheckRole::class,
            'role.old' => \App\Http\Middleware\RoleMiddleware::class,
            'check.role' => \App\Http\Middleware\CheckRolePermission::class,
            'c' => \App\Http\Middleware\JWTAuthWeb::class,
            'log.action' => \App\Http\Middleware\LogUserAction::class,
        ]);
        
        // Apply logging middleware to web routes
        $middleware->appendToGroup('web', [
            \App\Http\Middleware\LogUserAction::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthenticated'
                ], 401);
            }
        });
    })->create();
