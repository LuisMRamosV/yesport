<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductoVariacion extends Model
{
    // Nombre de la tabla explícito (opcional, pero buena práctica por el plural automático)
    protected $table = 'producto_variaciones';

    protected $fillable = [
        'producto_id',
        'color_id', 
        'talla_id',         
        'stock',
        'stock_min',
        'precio_variacion'
    ];

    // Relación: Una variación pertenece a un producto único
    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    // Relación: Una variación pertenece a un color específico
    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class);
    }

    // Relación: Una variación pertenece a una talla específica
    public function talla(): BelongsTo
    {
        return $this->belongsTo(Talla::class);
    }
}
