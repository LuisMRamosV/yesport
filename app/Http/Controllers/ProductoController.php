<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Categoria;
use App\Models\Color;
use App\Models\Producto;
use App\Models\ProductoImagen;
use App\Models\ProductoVariacion;
use App\Models\Talla;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $ajuste = Ajuste::first();
        $buscar = $request->get('buscar');
        $query = Producto::query();

        if ($buscar) {
            $query->where('nombre', 'like', '%' . $buscar . '%')
                ->orWhere('codigo', 'like', '%' . $buscar . '%')
                ->orWhere('descripcion_corta', 'like', '%' . $buscar . '%')
                ->orWhere('descripcion_larga', 'like', '%' . $buscar . '%');
        }

        $productos = $query->paginate(5);
        return view('admin.productos.index', compact('productos', 'ajuste'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::with('subCategoria.supercategoria')->get();

        // NUEVO: Enviamos colores y tallas a la creación para los selectores de ropa
        $colores = Color::all();
        $tallas = Talla::all();

        return view('admin.productos.create', compact('categorias', 'colores', 'tallas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|max:30|unique:productos,codigo',
            'descripcion_corta' => 'required|string|max:150',
            'descripcion_larga' => 'required|string|max:255',
            'precio_compra' => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'imagenes.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',

            // Validación obligatoria para el array de variaciones de ropa
            'variaciones' => 'required|array|min:1',
            'variaciones.*.color_id' => 'required|exists:colores,id',
            'variaciones.*.talla_id' => 'required|exists:tallas,id',
            'variaciones.*.stock' => 'required|integer|min:0',
            'variaciones.*.stock_min' => 'required|integer|min:1',
        ], [
            'variaciones.required' => 'Debes añadir al menos una combinación de talla y color en la tabla de inventario.',
        ]);

        $producto = new Producto();
        $producto->nombre = $request->nombre;
        $producto->codigo = $request->codigo;
        $producto->descripcion_corta = $request->descripcion_corta;
        $producto->descripcion_larga = $request->descripcion_larga;
        $producto->precio_compra = $request->precio_compra;
        $producto->stock = 0; // Inicializa en 0, se sumará abajo
        $producto->categoria_id = $request->categoria_id;
        $producto->save();

        // Procesar las variaciones de Talla y Color
        $totalStock = 0;
        foreach ($request->variaciones as $variacion) {
            ProductoVariacion::query()->create([
                'producto_id' => $producto->id,
                'color_id' => $variacion['color_id'],
                'talla_id' => $variacion['talla_id'],
                'stock' => $variacion['stock'],
                'stock_min' => $variacion['stock_min'],
                'precio_variacion' => null,
            ]);

            $totalStock += $variacion['stock'];
        }

        // Guardamos el stock global calculado
        $producto->stock = $totalStock;
        $producto->save();

        if ($request->hasFile('imagenes')) {
            foreach ($request->file('imagenes') as $imagen) {
                $ruta = $imagen->store('productos', 'public');

                ProductoImagen::create([
                    'producto_id' => $producto->id,
                    'imagen' => $ruta
                ]);
            }
        }

        return redirect()->route('admin.productos.index')
            ->with('mensaje', 'Producto agregado con éxito')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $producto = Producto::findOrFail($id);
        return view('admin.productos.show', compact('producto'));
    }

    public function imagenes($id)
    {
        $producto = Producto::findOrFail($id);
        return view('admin.productos.imagenes', compact('producto'));
    }

    public function upload_imagen(Request $request, $id)
    {
        $request->validate([
            'imagen' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $producto = Producto::findOrFail($id);

        $imagen_Producto = new ProductoImagen();
        $imagen_Producto->producto_id = $producto->id;
        $imagen_Producto->imagen = $request->file('imagen')->store('productos', 'public');
        $imagen_Producto->save();

        return redirect()->route('admin.productos.imagenes', $producto->id)
            ->with('mensaje', 'Imagen agregada')
            ->with('icono', 'success');
    }

    public function destroy_imagen(Request $request, $id)
    {
        $imagenProducto = ProductoImagen::findOrFail($id);
        $productoId = $imagenProducto->producto_id;

        if ($imagenProducto->imagen && Storage::disk('public')->exists($imagenProducto->imagen)) {
            Storage::disk('public')->delete($imagenProducto->imagen);
        }

        $imagenProducto->delete();

        return redirect()->route('admin.productos.edit', $productoId)
            ->with('mensaje', 'Imagen eliminada')
            ->with('icono', 'success');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // 1. Cargamos el producto con todas sus relaciones (incluyendo tus imágenes)
        $producto = Producto::with(['variaciones.color', 'variaciones.talla', 'imagenes'])->findOrFail($id);

        // 2. Definimos el orden estricto de las tallas de menor a mayor
        $ordenTallas = ['3XS', '2XS', 'XS', 'S', 'M', 'L', 'XL', '2XL', '3XL'];

        // 3. Reordenamos la colección de variaciones existentes del producto antes de ir a la vista
        $producto->setRelation('variaciones', $producto->variaciones->sort(function ($a, $b) use ($ordenTallas) {
            // Primero comparamos los nombres de los colores alfabéticamente (A-Z)
            $compColor = strcmp($a->color->nombre, $b->color->nombre);
            if ($compColor !== 0) {
                return $compColor;
            }

            // Si el color es el mismo, buscamos la posición de sus tallas en nuestro array
            $posA = array_search(strtoupper($a->talla->nombre), $ordenTallas);
            $posB = array_search(strtoupper($b->talla->nombre), $ordenTallas);

            return $posA <=> $posB;
        }));

        // 4. Traemos las categorías (tal cual lo tenías)
        $categorias = Categoria::all();

        // 5. Ordenamos los listados de los selects para que al "Vincular" nuevos atributos salgan bonitos
        $colores = Color::orderBy('nombre', 'asc')->get(); // Colores de la A a la Z

        $tallas = Talla::all()->sort(function ($a, $b) use ($ordenTallas) { // Tallas de menor a mayor
            $posA = array_search(strtoupper($a->nombre), $ordenTallas);
            $posB = array_search(strtoupper($b->nombre), $ordenTallas);
            return $posA <=> $posB;
        });

        // 6. Retornamos tu vista con todos los datos limpios y ordenados
        return view('admin.productos.edit', compact('producto', 'categorias', 'colores', 'tallas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|max:30|unique:productos,codigo,' . $producto->id,
            'descripcion_corta' => 'required|string|max:100',
            'descripcion_larga' => 'required|string|max:100',
            'precio_compra' => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'imagenes.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',

            'variaciones' => 'required|array|min:1',
            'variaciones.*.color_id' => 'required|exists:colores,id',
            'variaciones.*.talla_id' => 'required|exists:tallas,id',
            'variaciones.*.stock' => 'required|integer|min:0',
            'variaciones.*.stock_min' => 'required|integer|min:1',
        ], [
            'variaciones.required' => 'La prenda debe conservar al menos una combinación de talla y color en el inventario.',
        ]);

        $producto->update([
            'nombre' => $request->nombre,
            'codigo' => $request->codigo,
            'descripcion_corta' => $request->descripcion_corta,
            'descripcion_larga' => $request->descripcion_larga,
            'precio_compra' => $request->precio_compra,
            'categoria_id' => $request->categoria_id,
        ]);

        $totalStock = 0;
        $idsVariacionesProcesadas = [];

        foreach ($request->variaciones as $variacion) {
            $registroVariacion = ProductoVariacion::query()->updateOrCreate(
                [
                    'producto_id' => $producto->id,
                    'color_id'    => $variacion['color_id'],
                    'talla_id'    => $variacion['talla_id'],
                ],
                [
                    'stock'            => $variacion['stock'],
                    'stock_min'        => $variacion['stock_min'],
                    'precio_variacion' => null,
                ]
            );

            $idsVariacionesProcesadas[] = $registroVariacion->id;
            $totalStock += $variacion['stock'];
        }

        ProductoVariacion::query()
            ->where('producto_id', $producto->id)
            ->whereNotIn('id', $idsVariacionesProcesadas)
            ->delete();

        $producto->update(['stock' => $totalStock]);

        if ($request->hasFile('imagenes')) {
            foreach ($request->file('imagenes') as $imagen) {
                $ruta = $imagen->store('productos', 'public');

                ProductoImagen::create([
                    'producto_id' => $producto->id,
                    'imagen' => $ruta
                ]);
            }
        }

        return redirect()->route('admin.productos.edit', $producto->id)
            ->with('mensaje', 'Producto modificado con éxito')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        foreach ($producto->imagenes as $imagen) {
            if ($imagen->imagen && Storage::disk('public')->exists($imagen->imagen)) {
                Storage::disk('public')->delete($imagen->imagen);
            }
            $imagen->delete();
        }
        $producto->delete();
        return redirect()->route('admin.productos.index')
            ->with('mensaje', 'Producto eliminado')
            ->with('icono', 'success');
    }

    public function eliminarMasivo(Request $request)
    {
        $ids = $request->ids;

        if ($ids) {
            $productos = Producto::whereIn('id', $ids)->get();

            foreach ($productos as $producto) {
                foreach ($producto->imagenes as $imagen) {
                    if ($imagen->imagen && Storage::disk('public')->exists($imagen->imagen)) {
                        Storage::disk('public')->delete($imagen->imagen);
                    }
                    $imagen->delete();
                }
                $producto->delete();
            }
        }

        return redirect()->route('admin.productos.index')
            ->with('mensaje', 'Productos eliminados')
            ->with('icono', 'success');
    }

    public function eliminarImagenesMasivo(Request $request)
    {
        $ids = explode(',', $request->imagenes);

        foreach ($ids as $id) {
            $imagen = ProductoImagen::find($id);

            if ($imagen) {
                Storage::disk('public')->delete($imagen->imagen);
                $imagen->delete();
            }
        }

        return back()
            ->with('mensaje', 'Imágenes eliminadas')
            ->with('icono', 'success');
    }

    public function detalle_producto($id)
    {
        $producto = Producto::findOrFail($id);
        return view('web.detalle_producto', compact('producto'));
    }

    /**
     * NUEVO: Guardar color al vuelo desde el modal (Petición AJAX)
     */
    public function storeColorRapido(Request $request): JsonResponse
    {
        $request->validate([
            'nombre' => 'required|string|max:50|unique:colores,nombre',
            'codigo_hex' => 'required|string|size:7',
        ]);

        $color = Color::query()->create([
            'nombre' => $request->nombre,
            'codigo_hex' => $request->codigo_hex,
        ]);

        return response()->json([
            'success' => true,
            'id' => $color->id,
            'nombre' => $color->nombre,
            'codigo_hex' => $color->codigo_hex
        ]);
    }

    /**
     * NUEVO: Guardar talla al vuelo desde el modal (Petición AJAX)
     */
    public function storeTallaRapido(Request $request): JsonResponse
    {
        $request->validate([
            'nombre' => 'required|string|max:10|unique:tallas,nombre',
        ]);

        $talla = Talla::query()->create([
            'nombre' => strtoupper($request->nombre),
        ]);

        return response()->json([
            'success' => true,
            'id' => $talla->id,
            'nombre' => $talla->nombre
        ]);
    }
}
