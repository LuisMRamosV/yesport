<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $producto_id
 * @property string $imagen
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Producto $producto
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoImagen newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoImagen newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoImagen query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoImagen whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoImagen whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoImagen whereImagen($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoImagen whereProductoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoImagen whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ProductoImagen extends Model
{
    protected $fillable = [
        'producto_id',
        'imagen',
    ];

    public function producto(){

        return $this->belongsTo(Producto::class);
    }
}
