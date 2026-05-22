<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $orden_id
 * @property int $producto_id
 * @property int $cantidad
 * @property numeric $precio
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Orden $orden
 * @property-read \App\Models\Producto $producto
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetalleOrden newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetalleOrden newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetalleOrden query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetalleOrden whereCantidad($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetalleOrden whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetalleOrden whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetalleOrden whereOrdenId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetalleOrden wherePrecio($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetalleOrden whereProductoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetalleOrden whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class DetalleOrden extends Model
{
    protected $table = 'detalle_ordens';

    protected $fillable = [
        'orden_id',
        'prodcuto_id',
        'cantidad',
        'precio',

    ];

    public function orden()
    {
        return $this->belongsTo(Orden::class, 'orden_id');
    }
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }
}
