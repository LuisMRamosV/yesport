<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Carrito;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::guest()) {
            return redirect()->route('web.login')
                ->with('mensaje', 'Inicia sesión para ver el carrito')
                ->with('icono', 'warning');
        }

        // SE CORRIGIÓ AQUÍ: Añadimos 'color' y 'talla' al eager loading para evitar consultas N+1
        $carritos = Carrito::where('usuario_id', Auth::user()->id)
            ->with(['producto.imagenes', 'color', 'talla'])
            ->get();

        return view('web.carritos', compact('carritos'));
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
        if (Auth::guest()) {
            return redirect()->route('web.login')
                ->with('mensaje', 'Inicia sesión para agregar productos al carrito')
                ->with('icono', 'warning');
        }

        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad'    => 'required|integer|min:1',
            'talla_id'    => 'nullable|exists:tallas,id',
            'color_id'    => 'nullable|exists:colores,id',
        ]);

        // 1. Obtener el stock real disponible de la variante o del producto base
        $producto = \App\Models\Producto::with('variaciones')->findOrFail($request->producto_id);
        $stockDisponible = 0;

        if ($request->filled('color_id') && $request->filled('talla_id')) {
            $variacion = $producto->variaciones
                ->where('color_id', $request->color_id)
                ->where('talla_id', $request->talla_id)
                ->first();

            $stockDisponible = $variacion ? $variacion->stock : 0;
        } else {
            $stockDisponible = $producto->stock;
        }

        // 2. Buscar si el usuario ya tiene esta misma variante en su carrito
        $carrito_existe = Carrito::query()
            ->where('usuario_id', Auth::id())
            ->where('producto_id', $request->producto_id)
            ->where('talla_id', $request->talla_id)
            ->where('color_id', $request->color_id)
            ->first();

        // 3. Evaluar la cantidad total solicitada contra el stock real de la variante
        $cantidadTotalSolicitada = $request->cantidad;
        if ($carrito_existe) {
            $cantidadTotalSolicitada += $carrito_existe->cantidad;
        }

        if ($cantidadTotalSolicitada > $stockDisponible) {
            return redirect()->back()
                ->with('mensaje', 'La cantidad total supera el stock disponible de esta variante (' . $stockDisponible . ' unidades).')
                ->with('icono', 'error');
        }

        // 4. Guardar o actualizar el carrito
        if ($carrito_existe) {
            $carrito_existe->cantidad += $request->cantidad;
            $carrito_existe->save();
        } else {
            Carrito::query()->create([
                'usuario_id'  => Auth::id(),
                'producto_id' => $request->producto_id,
                'talla_id'    => $request->talla_id,
                'color_id'    => $request->color_id,
                'cantidad'    => $request->cantidad,
            ]);
        }

        return redirect()->back()
            ->with('mensaje', 'Producto agregado al carrito con éxito')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(Carrito $carrito)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Carrito $carrito)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'carrito_id' => 'required|exists:carritos,id',
            'cantidad'   => 'required|integer|min:1',
        ]);

        $carrito = Carrito::with('producto.variaciones')->findOrFail($request->carrito_id);
        $stockDisponible = 0;

        // Validar el stock apuntando a la variación guardada en este ítem del carrito
        if ($carrito->color_id && $carrito->talla_id) {
            $variacion = $carrito->producto->variaciones
                ->where('color_id', $carrito->color_id)
                ->where('talla_id', $carrito->talla_id)
                ->first();

            $stockDisponible = $variacion ? $variacion->stock : 0;
        } else {
            $stockDisponible = $carrito->producto->stock;
        }

        if ($request->cantidad > $stockDisponible) {
            return response()->json([
                'success' => false,
                'message' => 'La cantidad solicitada supera el stock disponible de esta variante (' . $stockDisponible . ').'
            ], 422);
        }

        $carrito->cantidad = $request->cantidad;
        $carrito->save();

        return response()->json([
            'success'        => true,
            'message'        => 'Cantidad actualizada con éxito.',
            'nueva_cantidad' => $carrito->cantidad
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $carrito = Carrito::findOrFail($id);
        $carrito->delete();

        return redirect()->route('web.carrito.index')
            ->with('mensaje', 'Producto eliminado del carrito')
            ->with('icono', 'success');
    }

    public function limpiar()
    {
        Carrito::where('usuario_id', Auth::user()->id)->delete();

        return redirect()->route('web.carrito.index')
            ->with('mensaje', 'Todos los productos eliminados del carrito')
            ->with('icono', 'success');
    }


    public function checkout()
    {
        $user_auth = Auth::user(); 

        $items_carrito = Carrito::with('producto.imagenes', 'color', 'talla')
            ->where('usuario_id', $user_auth->id)
            ->get();

        if ($items_carrito->isEmpty()) {
            return redirect()->route('web.carrito.index')->with('error', 'Tu carrito está vacío.');
        }

        $total_carrito = $items_carrito->sum(function($item) {
            return $item->producto->precio_compra * $item->cantidad;
        });

        // Asegúrate de importar el modelo Ajuste al principio del archivo
        $ajuste = Ajuste::first() ?? (object)['divisa' => '$']; 

        return view('web.checkout', compact('user_auth', 'items_carrito', 'total_carrito', 'ajuste'));
    }
}
