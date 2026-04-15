<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Spatie\Permission\Models\Role;



class AdminController extends Controller
{
    public function index()
    {
        $total_roles = Role::count();
        $total_usuarios = User::whereDoesntHave('roles', function ($query) {
            $query->where('name', '	SUPER ADMINISTRADOR');
        })->count();

        $ajuste = Ajuste::first();
        $total_categorias = Categoria::count();
        $total_productos = Producto::count();

        return view('admin.index', compact('total_roles', 'total_usuarios', 'total_categorias', 'total_productos', 'ajuste'));
    }

    
}
