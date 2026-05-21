<?php

namespace App\Providers;

use App\Models\Ajuste;
use App\Models\Carrito;
use App\Models\ProductoFavorito;
use App\Models\SuperCategoria;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Compartir AJUSTES y SUPERCATEGORIAS en todas las vistas (web y admin)
        View::composer('*', function ($view) {
            // Usamos optional() o una validación simple por si la tabla está vacía
            // $ajuste = Ajuste::first();
            // $supercategorias = SuperCategoria::all();

            $view->with([
                'ajuste' => Ajuste::first(),
                'categorias_menu' => SuperCategoria::all()
            ]);
        });

        // 2. Compartir CONTADORES solo en las vistas de la web
        // Se aplica al layout 'web' y a cualquier vista dentro de la carpeta 'web'
        View::composer(['layouts.web', 'web.*'], function ($view) {
            if (Auth::check()) {
                $user = Auth::user();

                $view->with([
                    'user_auth' => $user, // Ahora tienes $user_auth disponible globalmente en la web
                    'cant_favs' => ProductoFavorito::where('usuario_id', $user->id)->count(),
                    'cant_cart' => Carrito::where('usuario_id', $user->id)->count()
                ]);
            } else {
                $view->with([
                    'user_auth' => null,
                    'cant_favs' => 0,
                    'cant_cart' => 0
                ]);
            }
        });
    }
}
