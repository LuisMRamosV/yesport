<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\ProductoImagen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;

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
                ->orWhere('descripcion_larga', 'like', '%' . $buscar . '%');;
        }


        $productos = $query->paginate(5);
        return view('admin.productos.index', compact('productos', 'ajuste'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::all();
        return view('admin.productos.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request->all());

        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|max:10|unique:productos,codigo',
            'descripcion_corta' => 'required|string|max:100',
            'descripcion_larga' => 'required|string|max:100',
            'precio_compra' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categorias,id',

            'imagenes.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        $producto = new Producto();
        $producto->nombre = $request->nombre;
        $producto->codigo = $request->codigo;
        $producto->descripcion_corta = $request->descripcion_corta;
        $producto->descripcion_larga = $request->descripcion_larga;
        $producto->precio_compra = $request->precio_compra;
        $producto->stock = $request->stock;
        $producto->categoria_id = $request->categoria_id;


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
            //sweet alert variables
            ->with('mensaje', 'Producto agregado')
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
            //sweet alert variables
            ->with('mensaje', 'Imagen agregada')
            ->with('icono', 'success');
    }
    public function destroy_imagen(Request $request, $id)
    {

        $imagenProducto = ProductoImagen::findOrFail($id);
        $productoId = $imagenProducto->producto_id;

        // Eliminar imagenes
        if ($imagenProducto->imagen && Storage::disk('public')->exists($imagenProducto->imagen)) {
            Storage::disk('public')->delete($imagenProducto->imagen);
        }


        $imagenProducto->delete();


        return redirect()->route('admin.productos.edit', $productoId)
            //sweet alert variables
            ->with('mensaje', 'Imagen eliminada')
            ->with('icono', 'success');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $producto = Producto::findOrFail($id);
        $categorias = Categoria::all();
        return view('admin.productos.edit', compact('producto', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        
        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|max:10|unique:productos,codigo,' . $id,
            'descripcion_corta' => 'required|string|max:100',
            'descripcion_larga' => 'required|string|max:100',
            'precio_compra' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'imagenes.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        $producto = Producto::findOrFail($id);

        $producto->update([
            'nombre' => $request->nombre,
            'codigo' => $request->codigo,
            'descripcion_corta' => $request->descripcion_corta,
            'descripcion_larga' => $request->descripcion_larga,
            'precio_compra' => $request->precio_compra,
            'stock' => $request->stock,
            'categoria_id' => $request->categoria_id,
        ]);

        // subir nuevas imágenes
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
            ->with('mensaje', 'Producto modificado')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        //eliminar imagenes
        foreach ($producto->imagenes as $imagen) {
            if ($imagen->imagen && Storage::disk('public')->exists($imagen->imagen)) {
                Storage::disk('public')->delete($imagen->imagen);
            }
            $imagen->delete();
        }
        $producto->delete();
        return redirect()->route('admin.productos.index')
            //sweet alert variables
            ->with('mensaje', 'Producto eliminado')
            ->with('icono', 'success');
    }

    public function eliminarMasivo(Request $request)
    {

        $ids = $request->ids;

        if ($ids) {

            $productos = Producto::whereIn('id', $ids)->get();

            foreach ($productos as $producto) {

                // eliminar imagenes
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

        $ajuste = Ajuste::first();
        $producto = Producto::findOrFail($id);
        return view('web.detalle_producto', compact('ajuste', 'producto'));
    }
}
