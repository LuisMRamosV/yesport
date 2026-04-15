<?php

namespace App\Http\Controllers;

use App\Models\SubCategoria;
use App\Models\SuperCategoria;
use Illuminate\Http\Request;

class SubCategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $supercategorias = SuperCategoria::orderBy('nombre')->get();

        return view('admin.subcategorias.create', compact('supercategorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request->all());

        $request->validate([
            'super_categoria_id' => 'required|exists:super_categorias,id',
            'nombre' => 'required|string|max:25',

        ]);

        $subcategoria = new SubCategoria(); 
        $subcategoria->super_categoria_id = $request->super_categoria_id;
        $subcategoria->nombre = $request->nombre;

        $subcategoria->save();

        return redirect()->route('admin.supercategorias.index')
            ->with('mensaje', 'Subcategoría creada correctamente')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $subcategoria = SubCategoria::findOrFail($id);
        return view('admin.subcategorias.show', compact('subcategoria'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $supercategorias = SuperCategoria::all();

        $subcategoria = SubCategoria::findOrFail($id);
        return view('admin.subcategorias.edit', compact('subcategoria', 'supercategorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //dd($request->all());

        $request->validate([
            'super_categoria_id' => 'required|exists:super_categorias,id',
            'nombre' => 'required|string|max:25',
        ]);

        $subcategoria = SubCategoria::findOrFail($id);
        $subcategoria->super_categoria_id = $request->super_categoria_id;
        $subcategoria->nombre = $request->nombre;

        $subcategoria->save();

        return redirect()->route('admin.supercategorias.index')
            ->with('mensaje', 'Subcategoría modificada con exito')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        //dd($request->all());
        $subcategoria = SubCategoria::findOrFail($id);
        $subcategoria->delete();
        return redirect()->route('admin.supercategorias.index')
            //sweet alert variables
            ->with('mensaje', 'Subcategoria eliminada correctamente')
            ->with('icono', 'success');
    }
}
