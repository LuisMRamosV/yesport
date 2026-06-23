<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $usuario_id
 * @property int $producto_id
 * @property int $cantidad
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Producto $producto
 * @property-read \App\Models\User|null $usuario
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Carrito newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Carrito newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Carrito query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Carrito whereCantidad($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Carrito whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Carrito whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Carrito whereProductoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Carrito whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Carrito whereUsuarioId($value)
 * @mixin \Eloquent
 */
class Carrito extends Model
{
    protected $table = 'carritos';

    protected $fillable = [
        'usuario_id',
        'producto_id',
        'talla_id',
        'color_id',

        'cantidad',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }
    //Permite acceder a $carrito->color
    public function color()
    {
        return $this->belongsTo(Color::class, 'color_id');
    }

    //Permite acceder a $carrito->talla
    public function talla()
    {
        return $this->belongsTo(Talla::class, 'talla_id');
    }
}
