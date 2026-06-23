<?php

namespace App\Http\Controllers;

use App\Models\{
    Orden,
    OrdenHistorial,
};
use Illuminate\Http\{
    Request
};
use Illuminate\Support\Facades\{
    DB
};

class AdminOrdenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $ordenes = Orden::query()
            ->when($request->buscar, function ($query, $buscar) {
                $query->where('codigo_pedido', 'like', "%{$buscar}%");
            })
            ->when($request->estado_filtro, function ($query, $estado) {
                $query->where('estado', strtoupper($estado));
            })
            ->latest()
            ->get();

        // Si la petición es AJAX, solo devolvemos el fragmento de la tabla
        if ($request->ajax()) {
            return view('admin.ordenes.partials.tabla', compact('ordenes'))->render();
        }

        return view('admin.ordenes.index', compact('ordenes'));
    }
    
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['estado' => 'required|in:PENDIENTE,PROCESANDO,ENVIADO,ENTREGADO,CANCELADO']);

        $orden = Orden::findOrFail($id);
        $nuevoEstado = strtoupper(trim($request->estado));
        $estadoActual = strtoupper(trim($orden->estado));

        // 1. VALIDACIÓN: Evitar cambios si ya está cancelado
        if ($estadoActual === 'CANCELADO') {
            return back()->with('error', 'Este pedido ya está cancelado.');
        }

        // 2. VALIDACIÓN: Evitar acciones redundantes
        if ($estadoActual === $nuevoEstado) {
            return back()->with('info', 'El pedido ya se encuentra en este estado.');
        }

        // 3. VALIDACIÓN: Control de flujo (Máquina de estados)
        $flujo = [
            'PENDIENTE'  => ['PROCESANDO', 'CANCELADO'],
            'PROCESANDO' => ['ENVIADO', 'CANCELADO'],
            'ENVIADO'    => ['ENTREGADO', 'CANCELADO'],
        ];

        if (!in_array($nuevoEstado, $flujo[$estadoActual] ?? [])) {
            return back()->with('error', 'Movimiento de estado no permitido.');
        }

        try {
            // 4. EJECUCIÓN CON TRANSACCIÓN
            DB::transaction(function () use ($orden, $nuevoEstado) {

                // Si se cancela, devolvemos stock
                if ($nuevoEstado === 'CANCELADO') {
                    foreach ($orden->detalles as $detalle) {
                        DB::table('producto_variaciones')
                            ->where('producto_id', $detalle->producto_id)
                            ->where('color_id', $detalle->color_id)
                            ->where('talla_id', $detalle->talla_id)
                            ->increment('stock', $detalle->cantidad);
                    }
                }

                $orden->update(['estado' => $nuevoEstado]);

                OrdenHistorial::create([
                    'orden_id'   => $orden->id,
                    'estado'     => $nuevoEstado,
                    'created_at' => now()
                ]);
            });

            return response()->json(['success' => true, 'message' => 'Pedido actualizado correctamente.']);
        } catch (\Exception $e) {
            // Si ocurre un error en la base de datos, el rollback es automático
            return response()->json(['success' => false, 'message' => 'Ocurrió un error al procesar el cambio: ' . $e->getMessage()]);
        }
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $orden = Orden::with('detalles.producto')->findOrFail($id);
        return view('admin.ordenes.show', compact('orden'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
