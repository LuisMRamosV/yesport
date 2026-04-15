<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orden extends Model
{
    protected $table = 'ordens';

    protected $fillable = [
        'usuario_id',
        'total',
        'divisa',
        'estado_orden',
        'direccion_envio',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    public function detalles()
    {
        return $this->hasMany(DetalleOrden::class, 'orden_id');
    }
}
