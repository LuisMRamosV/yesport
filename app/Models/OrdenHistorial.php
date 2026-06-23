<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenHistorial extends Model
{
    protected $table = 'orden_historial';
    public $timestamps = false; // Como usamos created_at manual, desactivamos los automáticos
    protected $fillable = ['orden_id', 'estado', 'created_at'];

    protected $casts = [
        'created_at' => 'datetime',
    ];
}
