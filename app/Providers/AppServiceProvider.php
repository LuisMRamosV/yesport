<?php

namespace App\Providers;

use App\Models\SuperCategoria;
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
        View::composer('layouts.web', function ($view) {
            $supercategorias = SuperCategoria::all();
            $view->with('supercategorias', $supercategorias);
        });
    }
}
