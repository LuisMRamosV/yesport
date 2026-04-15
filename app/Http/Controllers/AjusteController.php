<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AjusteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        $ajuste = Ajuste::first();
        $jsonData = file_get_contents('https://api.hilariweb.com/divisas');
        $divisas = json_decode($jsonData, true);
        return view('admin.ajustes.index', compact('divisas', 'ajuste'));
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
        //controlar si ya existe un ajuste
        $ajuste = Ajuste::first();

        //return response()->json($request->all());
        $rules = [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string|max:500',
            'sucursal' => 'nullable|string|max:255',
            'direccion' => 'required|string|max:255',
            'telefonos' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'divisa' => 'required|string|max:10',
            'pagina_web' => 'nullable|url|max:255',
        ];
        if ($ajuste) {
            // Si ya existe un ajuste, las imágenes no son obligatorias
            $rules['logo'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
            $rules['logo_login'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
        }else{
            // Si no existe un ajuste, las imágenes son obligatorias
            $rules['logo'] = 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
            $rules['logo_login'] = 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
        }
        $request->validate($rules);

        //crear o actualizar ajuste
        if(!$ajuste){
            $ajuste = new Ajuste();
        }

        // Procesar y guardar los datos
        
        $ajuste->nombre = $request->nombre;
        $ajuste->descripcion = $request->descripcion;
        $ajuste->sucursal = $request->sucursal;
        $ajuste->direccion = $request->direccion;
        $ajuste->telefonos = $request->telefonos;
        $ajuste->email = $request->email;
        $ajuste->divisa = $request->divisa;
        $ajuste->pagina_web = $request->pagina_web;

        // Guardar las imágenes si se han subido
        if ($request->hasFile('logo')) {
            // Eliminar el logo anterior si existe
            if ($ajuste->logo && Storage::disk('public')->exists($ajuste->logo)) {
                Storage::disk('public')->delete($ajuste->logo);
                
            }
            //guardar nuevo logo
            $ajuste->logo = $request->file('logo')->store('logos', 'public');
        }

        // Guardar la imagen de loguin si se ha subido
        if ($request->hasFile('logo_login')) {
            // Eliminar la imagen de loguin anterior si existe
            if ($ajuste->logo_login && Storage::disk('public')->exists($ajuste->logo_login)) {
                Storage::disk('public')->delete($ajuste->logo_login);
            }
            //guardar nueva imagen de loguin
            $ajuste->logo_login = $request->file('logo_login')->store('logos_login', 'public');
        }

        $ajuste->save();
        
        return redirect()->route('admin.ajustes.index')
        //sweet alert variables
        ->with('mensaje', 'Se guardaron los cambios exitosamente')
        ->with('icono','success');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ajuste $ajuste)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ajuste $ajuste)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ajuste $ajuste)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ajuste $ajuste)
    {
        //
    }
}
