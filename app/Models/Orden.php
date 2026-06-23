<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orden extends Model
{
    // Forzamos el nombre exacto de la tabla que especificaste
    protected $table = 'ordenes';

    protected $fillable = [
        'usuario_id',
        'codigo_pedido',
        'total',
        'estado',
        'nombre_receptor',
        'telefono',
        'direccion',
        'ciudad',
        'notas_envio',
    ];

    // Relación: Una orden pertenece a un usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    // Relación: Una orden tiene muchos detalles
    public function detalles()
    {
        return $this->hasMany(DetalleOrden::class, 'orden_id');
    }
    public function historial()
    {       
        return $this->hasMany(OrdenHistorial::class, 'orden_id')->orderBy('created_at', 'asc');
    }
}
