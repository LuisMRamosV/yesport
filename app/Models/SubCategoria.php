<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $super_categoria_id
 * @property string $nombre
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Categoria> $categorias
 * @property-read int|null $categorias_count
 * @property-read \App\Models\SuperCategoria $supercategoria
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubCategoria newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubCategoria newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubCategoria query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubCategoria whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubCategoria whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubCategoria whereNombre($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubCategoria whereSuperCategoriaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubCategoria whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class SubCategoria extends Model
{
    protected $table = 'sub_categorias';

    protected $fillable = [
        'nombre',
        'super_categoria_id'
    ];

    //relacion muchos a uno con supercategoria
    public function supercategoria()
    {
        return $this->belongsTo(SuperCategoria::class, 'super_categoria_id');
    }

    //relacion uno a muchos con categoria
    public function categorias()
    {
        return $this->hasMany(Categoria::class, 'sub_categoria_id');
    }

    protected static function booted()
    {
        static::deleting(function ($subcategoria) {
            $subcategoria->categorias()->delete();
        });
    }
}
