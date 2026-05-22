<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request; // Importamos la clase Request para la redirección
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Mantenemos tus alias de Spatie para roles y permisos
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
        ]);

        // AGREGADO: Redirección condicional para usuarios no autenticados
        $middleware->redirectTo(function (Request $request) {
            // Si intentan entrar a la administración sin loguearse, van al login de admin
            if ($request->is('admin') || $request->is('admin/*')) {
                return route('login');
            }
            
            // Si es en la tienda o cualquier otra parte pública, van al login de la web
            return route('web.login');
        });

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();