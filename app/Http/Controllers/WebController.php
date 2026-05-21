<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\ProductoFavorito;
use App\Models\SubCategoria;
use App\Models\SuperCategoria;
use GuzzleHttp\Psr7\Query;
use Illuminate\Http\Request;

class WebController extends Controller
{
    public function index()
    {

        // productos del carrusel
        $heroProductos = Producto::with('imagenes')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $productos_favoritos = ProductoFavorito::first();
        $productos = Producto::paginate(8);
        return view('web.index', compact('productos', 'productos_favoritos', 'heroProductos'));
    }

    public function buscar_producto(Request $request)
    {
        $query = $request->input('producto');
        $productos = Producto::where('nombre', 'LIKE', "%$query%")
            ->orWhere('descripcion_corta', 'LIKE', '%' . $query . '%')
            ->orderBy('nombre', 'ASC')
            ->paginate(8);
        return view('web.buscar', compact('productos', 'query'));
    }
}
