<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class DashboardController extends Controller
{
    public function index()
    {
        if(Auth::check()){            
            return view('web.dashboard');
        }else{
            return redirect('/web/login');
        }
        return view('web.dashboard');
    }

    public function carrito()
    {
        return view('web.carrito');
    }

    public function login()
    {
        $ajuste = Ajuste::first();
        return view('web.login',compact('ajuste'));
    }

    public function autenticacion(Request $request)
    {
        //return response()->json($request->all());
        $request->validate([
            'email'=>'required|email',
            'password'=>'required|string',
        ]);

        $credenciales = $request->only('email','password');
        
        if (Auth::attempt($credenciales)){
            //exitoso
            return redirect()->intended('/dashboard');

        }else{
            //fallido
            return redirect('/web/login')->withErrors(['login_error'=> 'Credenciales inválidas']);
        }        
    }

    public function registro()
    {
        $ajuste = Ajuste::first();
        return view('web.registro',compact('ajuste'));
    }

    public function crear_cuenta(Request $request)
    {   
        //return response()->json($request->all());
        $request->validate([
            'name'=> 'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|string|min:8|confirmed',
        ]);

        $user = new User();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->password = bcrypt($request->input('password'));
        $user->save();

        $user->assignRole('CLIENTE');

        //Iniciar sesión
        Auth::login($user);

        return redirect('/dashboard');
    }
}
