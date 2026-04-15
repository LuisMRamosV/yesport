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

        $ajuste = Ajuste::first();
        $carritos = Carrito::where('usuario_id', Auth::user()->id)
            ->with('producto.imagenes')
            ->get();
        return view('web.carritos', compact('carritos', 'ajuste'));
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
        //return response()->json($request->all());

        request()->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        $carrito_existe = Carrito::Where('usuario_id', Auth::user()->id)
            ->where('producto_id', $request->producto_id)
            ->first();

        if ($carrito_existe) {
            $carrito_existe->cantidad += $request->cantidad;
            $carrito_existe->save();
        } else {
            Carrito::create([
                'usuario_id' => Auth::user()->id,
                'producto_id' => $request->producto_id,
                'cantidad' => $request->cantidad
            ]);
        }

        return redirect()->route('web.carrito.index')
            ->with('mensaje', 'Producto agregado')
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
        //return response()->json($request->all());

        $request->validate([
            'carrito_id' => 'required|exists:carritos,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        $carrito = Carrito::findOrFail($request->carrito_id);
        $carrito->cantidad = $request->cantidad;
        $carrito->save();

        return redirect()->route('web.carrito.index')
            ->with('mensaje', 'Cantidad actualizada')
            ->with('icono', 'success');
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
}
