<?php

namespace App\Http\Controllers;

use App\Models\{
    Orden,
    DetalleOrden,
    Carrito,
    OrdenHistorial,
    ProductoVariacion,
};
use Illuminate\Http\{
    Request
};
use Illuminate\Support\Facades\{
    Auth,
    DB
};
use Illuminate\Support\{
    Str
};

class OrdenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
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
        // dd($request->all());
        // 1. Validar los datos de envío y la aceptación de términos
        $request->validate([
            'nombre_receptor' => 'required|string|max:255',
            'telefono'        => 'required|string|max:20',
            'direccion'       => 'required|string|max:255',
            'ciudad'          => 'required|string|max:100',
            'notas_envio'     => 'nullable|string|max:500',
            'terms'           => 'accepted', // Valida que el checkbox esté marcado
        ]);

        $usuarioId = Auth::id();

        // 2. Obtener los productos del carrito con sus relaciones cargadas
        $itemsCarrito = Carrito::with(['producto', 'color', 'talla'])
            ->where('usuario_id', $usuarioId)
            ->get();

        if ($itemsCarrito->isEmpty()) {
            return redirect()->back()->with('error', 'Tu carrito está vacío.');
        }

        // 3. Iniciar la transacción de Base de Datos
        DB::beginTransaction();

        try {
            $totalOrden = 0;
            $codigoPedido = 'PED-' . date('dmy') . '-' . strtoupper(Str::random(4));

            // 4. Crear la cabecera de la orden
            $orden = Orden::create([
                'usuario_id'      => $usuarioId,
                'codigo_pedido'   => $codigoPedido,
                'total'           => 0,
                'estado'          => 'PENDIENTE',
                'nombre_receptor' => $request->nombre_receptor,
                'telefono'        => $request->telefono,
                'direccion'       => $request->direccion,
                'ciudad'          => $request->ciudad,
                'notas_envio'     => $request->notas_envio,
            ]);

            OrdenHistorial::create([
                'orden_id'   => $orden->id,
                'estado'     => 'PENDIENTE',
                'created_at' => now(),
            ]);

            // 5. Procesar productos
            foreach ($itemsCarrito as $item) {
                $producto = $item->producto;
                $precioUnitario = $producto->precio_compra;
                $totalOrden += $precioUnitario * $item->cantidad;

                // --- BLOQUEAR Y RESTAR STOCK ---
                // lockForUpdate previene que otros procesos modifiquen este stock simultáneamente
                $variacion = DB::table('producto_variaciones')
                    ->where('producto_id', $item->producto_id)
                    ->where('color_id', $item->color_id)
                    ->where('talla_id', $item->talla_id)
                    ->lockForUpdate()
                    ->first();

                if (!$variacion || $variacion->stock < $item->cantidad) {
                    throw new \Exception("Lo sentimos, el producto '{$producto->nombre}' ya no cuenta con stock suficiente.");
                }

                DB::table('producto_variaciones')
                    ->where('id', $variacion->id)
                    ->decrement('stock', $item->cantidad);
                // -------------------------------

                // 6. Guardar detalles
                DetalleOrden::create([
                    'orden_id'        => $orden->id,
                    'producto_id'     => $item->producto_id,
                    'color_id'        => $item->color_id,
                    'talla_id'        => $item->talla_id,
                    'cantidad'        => $item->cantidad,
                    'precio_unitario' => $precioUnitario,
                ]);
            }

            // 7. Finalizar
            $orden->update(['total' => $totalOrden]);
            Carrito::where('usuario_id', $usuarioId)->delete();

            DB::commit();

            return redirect()->route('web.favoritos.index')
                ->with('mensaje', '¡Pedido realizado con éxito!')
                ->with('icono', 'success')
                ->with('tab', 'pedidos');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Orden $orden)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Orden $orden)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Orden $orden)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Orden $orden)
    {
        //
    }
}
