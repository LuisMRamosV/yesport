<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $usuario_id
 * @property numeric $total
 * @property string $divisa
 * @property string $estado_orden
 * @property string $direccion_envio
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DetalleOrden> $detalles
 * @property-read int|null $detalles_count
 * @property-read \App\Models\User|null $usuario
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orden newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orden newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orden query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orden whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orden whereDireccionEnvio($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orden whereDivisa($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orden whereEstadoOrden($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orden whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orden whereTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orden whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Orden whereUsuarioId($value)
 * @mixin \Eloquent
 */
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
