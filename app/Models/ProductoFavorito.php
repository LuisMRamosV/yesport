<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $usuario_id
 * @property int $producto_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Producto $producto
 * @property-read \App\Models\User|null $usuario
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoFavorito newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoFavorito newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoFavorito query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoFavorito whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoFavorito whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoFavorito whereProductoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoFavorito whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProductoFavorito whereUsuarioId($value)
 * @mixin \Eloquent
 */
class ProductoFavorito extends Model
{
    protected $table = 'producto_favoritos';

    protected $fillable = [
        'usuario_id',
        'producto_id',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }
}
