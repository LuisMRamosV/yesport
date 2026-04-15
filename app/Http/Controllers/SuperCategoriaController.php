<?php

namespace App\Http\Controllers;

use App\Models\SubCategoria;
use App\Models\SuperCategoria;
use Illuminate\Http\Request;

class SuperCategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscarSuper = $request->get('buscar_super');
        $buscarSub   = $request->get('buscar_sub');

        $superQuery = SuperCategoria::query();
        $subQuery   = SubCategoria::query();

        if ($buscarSuper) {
            $superQuery->where('nombre', 'like', "%$buscarSuper%");
        }

        if ($buscarSub) {
            $subQuery->where('nombre', 'like', "%$buscarSub%");
        }

        $supercategorias = $superQuery->paginate(5);
        $subcategorias   = $subQuery->paginate(5);

        return view('admin.supercategorias.index', compact('supercategorias', 'subcategorias'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.supercategorias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //return response()->json($request->all());

        $request->validate([
            'nombre' => 'required|string|max:25|unique:super_categorias,nombre',

        ]);
        $categoria = new SuperCategoria();
        $categoria->nombre = $request->nombre;

        $categoria->save();

        return redirect()->route('admin.supercategorias.index')
            ->with('mensaje', 'Categoría creada correctamente')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $supercategoria = SuperCategoria::findOrFail($id);
        return view('admin.supercategorias.show', compact('supercategoria'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $supercategoria = SuperCategoria::findOrFail($id);
        return view('admin.supercategorias.edit', compact('supercategoria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //dd($request->all());
        $request->validate([
            'nombre' => 'required|string|max:25',

        ]);
        $categoria = SuperCategoria::findOrFail($id);
        $categoria->nombre = $request->nombre;

        $categoria->save();

        return redirect()->route('admin.supercategorias.index')
            ->with('mensaje', 'Categoría Header modificada con exito')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $supercategoria = SuperCategoria::findOrFail($id);
        $supercategoria->delete();
        return redirect()->route('admin.supercategorias.index')
            //sweet alert variables
            ->with('mensaje', 'Categoria header eliminada correctamente')
            ->with('icono', 'success');
    }
}
