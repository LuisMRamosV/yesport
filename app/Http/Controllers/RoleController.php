<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;


class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::paginate(10);
        //return response()->json($roles);



        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.roles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //return response()->json($request->all());



        //Validacion
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
        ]);
        //Crear rol
        $rol = new Role();
        $rol->name = strtoupper($request->name);

        $rol->save();

        return redirect()->route('admin.roles.index')
            //sweet alert variables
            ->with('mensaje', 'Rol creado exitosamente')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $rol = Role::find($id);
        //return response()->json($rol);
        return view('admin.roles.show', compact('rol'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $rol = Role::find($id);
        $user = Auth::user();
        $role = Role::findOrFail($id);
        // Bloquear edición de roles críticos
        if (in_array($role->name, ['SUPER ADMINISTRADOR', 'ADMINISTRADOR'])) {
            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'Este rol está protegido y no puede ser editado.');
        }

        return view('admin.roles.edit', compact('rol'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $id,
        ]);
        $rol = Role::find($id);
        $rol->name = strtoupper($request->name);
        $role = Role::findOrFail($id);

        if (in_array($role->name, ['SUPER ADMINISTRADOR', 'ADMINISTRADOR'])) {
            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'Acción no permitida para este rol.');
        }

        $rol->save();
        return redirect()->route('admin.roles.index')
            //sweet alert variables
            ->with('mensaje', 'Rol actualizado exitosamente')
            ->with('icono', 'success');

        //return response()->json($request->all());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $rol = Role::findOrFail($id);
        $rol->delete();

        // Bloqueamos roles críticos
        if (in_array($rol->name, ['SUPER ADMINISTRADOR', 'ADMINISTRADOR'])) {
            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'Este rol no puede ser eliminado')
                ->with('icono', 'error');
        }

        return redirect()->route('admin.roles.index')
            //sweet alert variables
            ->with('mensaje', 'Rol eliminado exitosamente')
            ->with('icono', 'success');
    }
}
