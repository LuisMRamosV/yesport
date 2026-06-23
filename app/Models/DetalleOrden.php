<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleOrden extends Model
{

    // Forzamos el plural correcto en español
    protected $table = 'detalles_orden';

    protected $fillable = [
        'orden_id',
        'producto_id',
        'color_id',
        'talla_id',
        'cantidad',
        'precio_unitario',
    ];

    // Relación: El detalle pertenece a una orden cabecera
    public function orden()
    {
        return $this->belongsTo(Orden::class, 'orden_id');
    }

    // Relación: El detalle pertenece a un producto
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    // Relación: El detalle puede tener un color
    public function color()
    {
        return $this->belongsTo(Color::class, 'color_id');
    }

    // Relación: El detalle puede tener una talla
    public function talla()
    {
        return $this->belongsTo(Talla::class, 'talla_id');
    }
}
