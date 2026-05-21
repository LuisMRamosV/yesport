<?php

namespace App\Http\Controllers;

use App\Models\User;
use GuzzleHttp\Psr7\Query;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $buscar = $request->get('buscar');
        $query = User::WhereDoesntHave('roles', function ($q) {
            $q->where('name', 'SUPER ADMINISTRADOR');
        })->withTrashed();

        if ($buscar) {
            $query->where('name', 'like', '%' . $buscar . '%')
                ->orWhere('email', 'like', '%' . $buscar . '%');
        }


        $usuarios = $query->paginate(10);
        return view('admin.usuarios.index', compact('usuarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.usuarios.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //return response()->json($request->all());

        //Validar los datos
        $request->validate([
            'rol' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);
        //Crear el usuario
        $usuario = new User();
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->password = bcrypt($request->password);

        //Asignar rol
        $usuario->assignRole($request->rol);

        //Guardar el usuario
        $usuario->save();

        //Redirigir al usuario
        return redirect()->route('admin.usuarios.index')
            ->with('mensaje', 'Usuario creado exitosamente')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $usuario = User::find($id);
        return view('admin.usuarios.show', compact('usuario'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $usuario = User::find($id);
        $roles = Role::all();
        return view('admin.usuarios.edit', compact('usuario', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //Validar los datos
        //return response()->json($request->all());
        $request->validate([
            'rol' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        //Actualizar el usuario
        $usuario = User::find($id);
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        if ($request->password) {
            $usuario->password = bcrypt($request->password);
        }

        //Asignar rol
        $usuario->syncRoles($request->rol);
        //Guardar el usuario
        $usuario->save();

        //Redirigir al usuario
        return redirect()->route('admin.usuarios.index')
            ->with('mensaje', 'Modificacion exitosa')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $usuario = User::find($id);
        $usuario->estado = false;
        $usuario->save();
        $usuario->delete();

        return redirect()->route('admin.usuarios.index')
            ->with('mensaje', 'Usuario eliminado exitosamente')
            ->with('icono', 'success');
    }

    public function restore($id)
    {
        $usuario = User::withTrashed()->find($id);
        $usuario->restore();
        $usuario->estado = true;
        $usuario->save();


        return redirect()->route('admin.usuarios.index')
            ->with('mensaje', 'Usuario restaurado con exito')
            ->with('icono', 'success');
    }
    public function destroy_cliente()
    {
        $id = Auth::id(); // Obtenemos el ID del usuario actual
        $usuario = User::find($id);

        // Tu lógica de eliminación (SoftDelete y estado)
        $usuario->estado = false;
        $usuario->save();
        $usuario->delete();

        // Cerrar la sesión
        Auth::logout();

        // Redirigir a la página principal de la tienda con un mensaje
        return redirect('/')->with('mensaje', 'Tu cuenta ha sido eliminada permanentemente.');
    }
}
