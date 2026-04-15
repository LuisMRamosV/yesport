<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware(['auth', 'role:SUPER ADMINISTRADOR|ADMINISTRADOR'])->group(function () {


    Route::get('/home', [App\Http\Controllers\AdminController::class, 'index'])->name('home');

    Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index');

    //Ruta de los ajustes del sistema
    Route::get('/admin/ajustes', [App\Http\Controllers\AjusteController::class, 'index'])->name('admin.ajustes.index');
    Route::post('/admin/ajustes/create', [App\Http\Controllers\AjusteController::class, 'store'])->name('admin.ajustes.store');


    //Rutas para roles
    Route::get('/admin/roles', [App\Http\Controllers\RoleController::class, 'index'])->name('admin.roles.index');
    Route::get('/admin/roles/create', [App\Http\Controllers\RoleController::class, 'create'])->name('admin.roles.create');
    Route::post('/admin/roles/create', [App\Http\Controllers\RoleController::class, 'store'])->name('admin.roles.store');
    Route::get('/admin/rol/{id}', [App\Http\Controllers\RoleController::class, 'show'])->name('admin.roles.show');
    Route::get('/admin/rol/{id}/edit', [App\Http\Controllers\RoleController::class, 'edit'])->name('admin.roles.edit');
    Route::put('/admin/rol/{id}', [App\Http\Controllers\RoleController::class, 'update'])->name('admin.roles.update');
    Route::delete('/admin/rol/{id}', [App\Http\Controllers\RoleController::class, 'destroy'])->name('admin.roles.destroy');

    //Rutas para usuarios
    Route::get('/admin/usuarios', [App\Http\Controllers\UsuarioController::class, 'index'])->name('admin.usuarios.index');
    Route::get('/admin/usuarios/create', [App\Http\Controllers\UsuarioController::class, 'create'])->name('admin.usuarios.create');
    Route::post('/admin/usuarios/create', [App\Http\Controllers\UsuarioController::class, 'store'])->name('admin.usuarios.store');
    Route::get('/admin/usuario/{id}', [App\Http\Controllers\UsuarioController::class, 'show'])->name('admin.usuarios.show');
    Route::get('/admin/usuario/{id}/edit', [App\Http\Controllers\UsuarioController::class, 'edit'])->name('admin.usuarios.edit');
    Route::put('/admin/usuario/{id}', [App\Http\Controllers\UsuarioController::class, 'update'])->name('admin.usuarios.update');
    Route::delete('/admin/usuario/{id}', [App\Http\Controllers\UsuarioController::class, 'destroy'])->name('admin.usuarios.destroy');
    Route::post('/admin/usuario/{id}/restaurar', [App\Http\Controllers\UsuarioController::class, 'restore'])->name('admin.usuarios.restore');

    //Rutas para categorias header
    Route::get('/admin/supercategorias', [App\Http\Controllers\SuperCategoriaController::class, 'index'])->name('admin.supercategorias.index');
    Route::get('/admin/supercategorias/create', [App\Http\Controllers\SuperCategoriaController::class, 'create'])->name('admin.supercategorias.create');
    Route::post('/admin/supercategorias/create', [App\Http\Controllers\SuperCategoriaController::class, 'store'])->name('admin.supercategorias.store');
    Route::get('/admin/supercategoria/{id}', [App\Http\Controllers\SuperCategoriaController::class, 'show'])->name('admin.supercategorias.show');
    Route::get('/admin/supercategoria/{id}/edit', [App\Http\Controllers\SuperCategoriaController::class, 'edit'])->name('admin.supercategorias.edit');
    Route::put('/admin/supercategorias/{id}', [App\Http\Controllers\SuperCategoriaController::class, 'update'])->name('admin.supercategorias.update');
    Route::delete('/admin/supercategoria/{id}', [App\Http\Controllers\SuperCategoriaController::class, 'destroy'])->name('admin.supercategorias.destroy');

    //Rutas para Subcategorias
    Route::get('/admin/subcategorias/create', [App\Http\Controllers\SubCategoriaController::class, 'create'])->name('admin.subcategorias.create');
    Route::post('/admin/subcategorias/create', [App\Http\Controllers\SubCategoriaController::class, 'store'])->name('admin.subcategorias.store');
    Route::get('/admin/subcategoria/{id}', [App\Http\Controllers\SubCategoriaController::class, 'show'])->name('admin.subcategorias.show');
    Route::get('/admin/subcategoria/{id}/edit', [App\Http\Controllers\SubCategoriaController::class, 'edit'])->name('admin.subcategorias.edit');
    Route::put('/admin/subcategoria/{id}', [App\Http\Controllers\SubCategoriaController::class, 'update'])->name('admin.subcategorias.update');
    Route::delete('/admin/subcategoria/{id}', [App\Http\Controllers\SubCategoriaController::class, 'destroy'])->name('admin.subcategorias.destroy');




    //Rutas para categorias
    Route::get('/admin/categorias', [App\Http\Controllers\CategoriaController::class, 'index'])->name('admin.categorias.index');
    Route::get('/admin/categorias/create', [App\Http\Controllers\CategoriaController::class, 'create'])->name('admin.categorias.create');
    Route::post('/admin/categorias/create', [App\Http\Controllers\CategoriaController::class, 'store'])->name('admin.categorias.store');
    Route::get('/admin/categoria/{id}', [App\Http\Controllers\CategoriaController::class, 'show'])->name('admin.categorias.show');
    Route::get('/admin/categoria/{id}/edit', [App\Http\Controllers\CategoriaController::class, 'edit'])->name('admin.categorias.edit');
    Route::put('/admin/categoria/{id}', [App\Http\Controllers\CategoriaController::class, 'update'])->name('admin.categorias.update');
    Route::delete('/admin/categoria/{id}', [App\Http\Controllers\CategoriaController::class, 'destroy'])->name('admin.categorias.destroy');


    //Rutas para productos
    Route::get('/admin/productos', [App\Http\Controllers\ProductoController::class, 'index'])->name('admin.productos.index');
    Route::get('/admin/productos/create', [App\Http\Controllers\ProductoController::class, 'create'])->name('admin.productos.create');
    Route::post('/admin/productos/create', [App\Http\Controllers\ProductoController::class, 'store'])->name('admin.productos.store');

    Route::delete('/admin/productos/eliminar-masivo', [App\Http\Controllers\ProductoController::class, 'eliminarMasivo'])->name('admin.productos.eliminarMasivo');

    Route::get('/admin/producto/{id}', [App\Http\Controllers\ProductoController::class, 'show'])->name('admin.productos.show');
    Route::get('/admin/producto/{id}/imagenes', [App\Http\Controllers\ProductoController::class, 'imagenes'])->name('admin.productos.imagenes');
    Route::post('/admin/producto/{id}/upload_imagen', [App\Http\Controllers\ProductoController::class, 'upload_imagen'])->name('admin.productos.upload_imagen');
    Route::delete('/admin/producto/imagen/{id}/destroy_imagen', [App\Http\Controllers\ProductoController::class, 'destroy_imagen'])->name('admin.productos.destroy_imagen');
    Route::get('/admin/producto/{id}/edit', [App\Http\Controllers\ProductoController::class, 'edit'])->name('admin.productos.edit');
    Route::put('/admin/producto/{id}', [App\Http\Controllers\ProductoController::class, 'update'])->name('admin.productos.update');
    Route::delete('/admin/producto/{id}', [App\Http\Controllers\ProductoController::class, 'destroy'])->name('admin.productos.destroy');
    Route::delete('/admin/producto/imagenes/eliminar', [ProductoController::class, 'eliminarImagenesMasivo'])->name('admin.productos.imagenes.eliminarMasivo');
});


//////////////////////Rutas Web/////////////////////////////////////
Route::get('/', [App\Http\Controllers\WebController::class, 'index'])->name('web.index');
Route::get('/producto/{id}', [App\Http\Controllers\ProductoController::class, 'detalle_producto'])->name('web.detalle_producto');
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('web.dashboard');
Route::get('/carrito', [App\Http\Controllers\DashboardController::class, 'carrito'])->name('web.carrito');
Route::get('/web/login', [App\Http\Controllers\DashboardController::class, 'login'])->name('web.login');
Route::post('/web/login', [App\Http\Controllers\DashboardController::class, 'autenticacion'])->name('web.autenticacion');
Route::get('/web/registro', [App\Http\Controllers\DashboardController::class, 'registro'])->name('web.registro');
Route::post('/web/registro', [App\Http\Controllers\DashboardController::class, 'crear_cuenta'])->name('web.crear_cuenta');
Route::get('/buscar', [App\Http\Controllers\WebController::class, 'buscar_producto'])->name('web.buscar_producto');
Route::get('/favoritos', [App\Http\Controllers\ProductoFavoritoController::class, 'index'])->name('web.favoritos.index');
Route::post('/favoritos', [App\Http\Controllers\ProductoFavoritoController::class, 'store'])->name('web.favoritos.store');
Route::delete('/favorito/{id}', [App\Http\Controllers\ProductoFavoritoController::class, 'destroy'])->name('web.favoritos.destroy');


//////////////////////Carrito/////////////////////////////////////
Route::get('/carrito', [App\Http\Controllers\CarritoController::class, 'index'])->name('web.carrito.index');
Route::post('/carrito/agregar', [App\Http\Controllers\CarritoController::class, 'store'])->name('web.carrito.store');
Route::put('/carrito/actualizar', [App\Http\Controllers\CarritoController::class, 'update'])->name('web.carrito.update');
Route::delete('/carrito/{id}', [App\Http\Controllers\CarritoController::class, 'destroy'])->name('web.carrito.destroy');
Route::post('/carrito/limpiar', [App\Http\Controllers\CarritoController::class, 'limpiar'])->name('web.carrito.limpiar');







//Vista error 404
Route::fallback(function () {
    if (request()->is('admin*')) {
        return response()->view('errors.404-admin', [], 404);
    }

    return response()->view('errors.404', [], 404);
});
