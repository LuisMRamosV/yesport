<?php

use Illuminate\Support\Facades\{
    Auth
};
use Illuminate\Support\Facades\{
    Route
};
use App\Http\Controllers\{
    AdminController,
    AdminOrdenController,
    AjusteController,
    RoleController,
    UsuarioController,
    SuperCategoriaController,
    SubCategoriaController,
    CategoriaController,
    ProductoController,
    WebController,
    DashboardController,
    ProductoFavoritoController,
    CarritoController,
    ConfiguracionController,
    OrdenController,
    TiendaController
};
// --- RUTA RAIZ ---
Route::get('/', [WebController::class, 'index'])->name('web.index');

Auth::routes();
// --- ZONA ADMINISTRATIVA ---
Route::middleware(['auth', 'role:SUPER ADMINISTRADOR|ADMINISTRADOR'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/home', [AdminController::class, 'index'])->name('home');

    // Ajustes
    Route::controller(AjusteController::class)->group(function () {
        Route::get('/ajustes', 'index')->name('ajustes.index');
        Route::post('/ajustes/create', 'store')->name('ajustes.store');
    });

    // Recursos automáticos (Generan index, create, store, show, edit, update, destroy)
    Route::resource('roles', RoleController::class);

    Route::post('usuarios/{id}/restaurar', [UsuarioController::class, 'restore'])->name('usuarios.restore');
    Route::resource('usuarios', UsuarioController::class);

    Route::resource('supercategorias', SuperCategoriaController::class);
    Route::resource('subcategorias', SubCategoriaController::class);
    Route::resource('categorias', CategoriaController::class);

    // Productos y sus funciones especiales
    Route::controller(ProductoController::class)->group(function () {
        Route::delete('/productos/eliminar-masivo', 'eliminarMasivo')->name('productos.eliminarMasivo');
        Route::get('/producto/{id}/imagenes', 'imagenes')->name('productos.imagenes');
        Route::post('/producto/{id}/upload_imagen', 'upload_imagen')->name('productos.upload_imagen');
        Route::delete('/producto/imagen/{id}/destroy_imagen', 'destroy_imagen')->name('productos.destroy_imagen');
        Route::delete('/producto/imagenes/eliminar', 'eliminarImagenesMasivo')->name('productos.imagenes.eliminarMasivo');
    });
    Route::resource('productos', ProductoController::class);

    // Rutas de creación rápida mediante AJAX (Corregidas)
    Route::post('/colores/rapido', [ProductoController::class, 'storeColorRapido'])->name('colores.rapido');
    Route::post('/tallas/rapido', [ProductoController::class, 'storeTallaRapido'])->name('tallas.rapido');

    // --- NUEVO: Grupo para Órdenes ---
    Route::prefix('ordenes')->name('ordenes.')->group(function () {
        Route::get('/', [AdminOrdenController::class, 'index'])->name('index');
        Route::get('/{id}', [AdminOrdenController::class, 'show'])->name('show');
        Route::put('/{id}/status', [AdminOrdenController::class, 'updateStatus'])->name('updateStatus');
    });
});

// --- ZONA WEB PÚBLICA / CLIENTE ---
Route::controller(WebController::class)->group(function () {
    Route::get('/buscar', 'buscar_producto')->name('web.buscar_producto');
});

// {{=======Tienda========}}
Route::get('/tienda', [TiendaController::class, 'index'])->name('tienda.index');
Route::get('/tienda/producto/{id}', [TiendaController::class, 'show'])->name('tienda.show');

Route::controller(DashboardController::class)->group(function () {
    Route::get('/dashboard', 'index')->name('web.dashboard');
    Route::get('/web/login', 'login')->name('web.login');
    Route::post('/web/login', 'autenticacion')->name('web.autenticacion');
    Route::get('/web/registro', 'registro')->name('web.registro');
    Route::post('/web/registro', 'crear_cuenta')->name('web.crear_cuenta');
});

Route::get('/producto/{id}', [ProductoController::class, 'detalle_producto'])->name('web.detalle_producto');

// Favoritos
Route::controller(ProductoFavoritoController::class)->group(function () {
    Route::get('/favoritos', 'index')->name('web.favoritos.index');
    Route::post('/favoritos', 'store')->name('web.favoritos.store');
    Route::delete('/favoritos/{favorito}', 'destroy')->name('web.favoritos.destroy');
});
// Carrito
Route::controller(CarritoController::class)->prefix('carrito')->name('web.carrito.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/agregar', 'store')->name('store');
    Route::put('/actualizar', 'update')->name('update');
    Route::delete('/{id}', 'destroy')->name('destroy');
    Route::post('/limpiar', 'limpiar')->name('limpiar');
});


Route::middleware(['auth'])->group(function () {

    // Configuración integral (Perfil, Favoritos, Seguridad)
    Route::controller(ConfiguracionController::class)->group(function () {
        Route::get('/cuenta/configuracion', 'index')->name('web.configuracion');
        Route::put('/usuario/perfil/update', 'update_perfil')->name('web.update');

        Route::put('/usuario/seguridad/update', 'update_password')->name('web.password.update');

        Route::delete('/cuenta/eliminar', 'destroy_cliente')->name('web.account.delete');
    });


    // Vista del historial de pedidos del cliente (a donde redirige el store)
    Route::get('/mis-ordenes', function () {
        return redirect()->route('web.favoritos.index')->with('tab', 'pedidos');
    });

    // 1. Ruta para renderizar la vista de Checkout (Muestra el formulario y resumen)
    // Nota: Usamos CarritoController asumiendo que ahí colocarás el método que prepara los datos
    Route::get('/checkout', [CarritoController::class, 'checkout'])->name('web.checkout');

    // Ruta que procesa el formulario de Checkout y descuenta el stock
    Route::post('/ordenes/procesar', [OrdenController::class, 'store'])->name('web.orden.store');
});

// --- FALLBACK ---
Route::fallback(function () {
    return request()->is('admin*')
        ? response()->view('errors.404-admin', [], 404)
        : response()->view('errors.404', [], 404);
});
