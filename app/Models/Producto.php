<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $categoria_id
 * @property string $nombre
 * @property string $codigo
 * @property string $descripcion_corta
 * @property string|null $descripcion_larga
 * @property numeric $precio_compra
 * @property int $stock
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Carrito> $carritos
 * @property-read int|null $carritos_count
 * @property-read \App\Models\Categoria $categoria
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DetalleOrden> $detallesOrden
 * @property-read int|null $detalles_orden_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProductoFavorito> $favoritos
 * @property-read int|null $favoritos_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProductoImagen> $imagenes
 * @property-read int|null $imagenes_count
 * @method static \Database\Factories\ProductoFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Producto newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Producto newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Producto query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Producto whereCategoriaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Producto whereCodigo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Producto whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Producto whereDescripcionCorta($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Producto whereDescripcionLarga($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Producto whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Producto whereNombre($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Producto wherePrecioCompra($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Producto whereStock($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Producto whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Producto extends Model
{
    /** @use HasFactory<\Database\Factories\ProductoFactory> */
    use HasFactory;


    protected $fillable = [
        'categoria_id',
        'nombre',
        'codigo',
        'descripcion_corta',
        'descripcion_larga',
        'precio_compra',
        'stock',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function imagenes()
    {

        return $this->hasMany(ProductoImagen::class);
    }

    public function favoritos()
    {

        return $this->hasMany(ProductoFavorito::class, 'producto_id');
    }
    public function carritos()
    {

        return $this->hasMany(Carrito::class, 'producto_id');
    }
    public function detallesOrden()
    {

        return $this->hasMany(DetalleOrden::class, 'producto_id');
    }
    public function variaciones()
    {
        return $this->hasMany(ProductoVariacion::class, 'producto_id');
    }
}
