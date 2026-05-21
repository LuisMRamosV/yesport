<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

class TiendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 1. Iniciamos la consulta cargando las relaciones para evitar lentitud (Problema N+1)
        $query = Producto::with(['imagenes', 'categoria']);

        // 2. FILTRO POR CATEGORÍA FINAL (Ej: ?categoria=1 -> Camisas, Jeans)
        if ($request->filled('categoria')) {
            $query->where('categoria_id', $request->categoria);
        }

        // 3. FILTRO POR SUBCATEGORÍA (Ej: ?subcategoria=2 -> Ropa, Calzado)
        if ($request->filled('subcategoria')) {
            $query->whereHas('categoria', function ($q) use ($request) {
                $q->where('categorias.sub_categoria_id', $request->subcategoria);
            });
        }
        // 4. FILTRO POR SUPERCATEGORÍA / HEADER (Ej: ?supercategoria=1 -> Damas, Caballeros)
        if ($request->filled('supercategoria')) {
            $query->whereHas('categoria.subcategoria', function ($q) use ($request) {
                $q->where('sub_categorias.super_categoria_id', $request->supercategoria);
            });
        }

        // 5. FILTRO POR RANGO DE PRECIOS
        if ($request->filled('precio')) {
            switch ($request->precio) {
                case 'Menos_50k':
                    $query->where('precio_compra', '<', 50000);
                    break;
                case '50k_100k':
                    $query->whereBetween('precio_compra', [50000, 100000]);
                    break;
                case '100k_200k':
                    $query->whereBetween('precio_compra', [100000, 200000]);
                    break;
                case '200k_500k':
                    $query->whereBetween('precio_compra', [200000, 500000]);
                    break;
                case '500k_superior':
                    $query->where('precio_compra', '>=', 500000);
                    break;
            }
        }

        // Ordenar
        if ($request->filled('orden')) {
            switch ($request->orden) {
                case 'price_low':
                    $query->orderBy('precio_compra', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('precio_compra', 'desc');
                    break;
                case 'newest':
                    $query->latest();
                    break;
                case 'featured':
                default:
                    $query->orderBy('id', 'desc');
                    break;
            }
        }

        // 6. FILTRO POR BUSCADOR DE TEXTO (Por si usan la barra superior)
        if ($request->filled('search')) {
            $query->where('nombre', 'LIKE', '%' . $request->search . '%');
        }

        // 7. Paginación automática (Muestra 12 por página y mantiene los filtros activos al cambiar de página)
        $productos = $query->paginate(12)->withQueryString();


        return view('web.tienda', compact('productos'));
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
