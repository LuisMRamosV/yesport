<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\{
    Orden,
    ProductoFavorito
};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductoFavoritoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::guest()) {
            return redirect()->route('web.login')
                ->with('mensaje', 'Inicia sesión para ver tu cuenta')
                ->with('icono', 'warning');
        }

        // 1. OBTENER EL USUARIO AUTENTICADO
        $user_auth = Auth::user();

        // 2. Lógica existente para los favoritos
        $productos_favoritos = ProductoFavorito::query()
            ->where('usuario_id', $user_auth->id)
            ->with('producto.imagenes')
            ->get();

            
        // 3. NUEVA CONSULTA OPTIMIZADA: Traemos las órdenes cargando sus relaciones
        $ordenes = Orden::where('usuario_id', $user_auth->id)
            ->with(['detalles.producto'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // 4. Retornamos incluyendo 'user_auth' en el compact para que la vista tenga sus datos
        return view('web.favoritos', compact('productos_favoritos', 'ordenes', 'user_auth'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // 1. Si es un invitado tratando de agregar a favoritos desde el producto
        if (Auth::guest()) {
            return redirect()->route('web.login')
                ->with('mensaje', 'Inicia sesión para agregar a favoritos')
                ->with('icono', 'warning');
        }

        // 2. Lógica existente para usuarios logueados que guarda el favorito
        //return response()->json($request->all());
        $request->validate([
            'producto_id' => 'required|exists:productos,id'
        ]);

        if ($productoFavorito = ProductoFavorito::query()
            ->where('usuario_id', Auth::user()->id)
            ->where('producto_id', $request->producto_id)
            ->first()
        ) {
            return redirect()->back()
                //sweet alert variables
                ->with('mensaje', 'Producto esta en tu lista de favoritos')
                ->with('icono', 'info');
        }

        $productoFavorito = new ProductoFavorito();
        $productoFavorito->usuario_id = Auth::user()->id;
        $productoFavorito->producto_id = $request->producto_id;
        $productoFavorito->save();

        return redirect()->back()
            //sweet alert variables
            ->with('mensaje', 'Producto agregado a favoritos')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductoFavorito $productoFavorito)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductoFavorito $productoFavorito)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductoFavorito $productoFavorito)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $productoFavorito = ProductoFavorito::query()->find($id);

        if (!$productoFavorito) {
            return redirect()->back()
                ->with('mensaje', 'Producto no encontrado')
                ->with('icono', 'error');
        }

        $productoFavorito->delete();

        return redirect()->back()
            ->with('mensaje', 'Producto eliminado de favoritos')
            ->with('icono', 'success');
    }
}
