<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ConfiguracionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        // Esto asegura que solo usuarios logueados vean su configuración
        $this->middleware('auth');
    }
    public function index()
    {
        // return view('web.favoritos');
    }
    public function update_perfil(Request $request)
    {
        $id = Auth::id();
        $usuario = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
        ]);

        $usuario->update($request->all());

        return back()->with([
            'mensaje' => 'Tu perfil ha sido actualizado correctamente',
            'icono' => 'success'
        ]);
    }
    public function update_password(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
            'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
        ]);

        $user = Auth::user();

        // Verificar si la contraseña actual es correcta
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual no es correcta.']);
        }

        // Actualizar la contraseña
        $user->password = Hash::make($request->password);
        /** @var \App\Models\User $user **/
        $user->save();

        return back()->with([
            'mensaje' => 'Contraseña actualizada correctamente',
            'icono' => 'success'
        ]);
    }
    // ASEGÚRATE DE QUE SE LLAME EXACTAMENTE ASÍ:
    public function destroy_cliente()
    {
        // 1. Obtenemos al usuario autenticado
        $user = Auth::user();

        if ($user) {
            // 2. Cerramos la sesión ANTES de borrar el registro
            // Si borramos primero, Auth::user() podría dar problemas de consistencia
            Auth::logout();

            // 3. Eliminación física definitiva
            // Esto ignora el SoftDelete y activa el 'onDelete(cascade)' de la DB
            $user->forceDelete();

            // 4. Redirigimos con mensaje de éxito
            return redirect('/')->with('success', 'Tu cuenta y todos tus datos asociados han sido eliminados permanentemente.');
        }

        return redirect('/')->with('error', 'No se pudo encontrar la sesión del usuario.');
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
        //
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
