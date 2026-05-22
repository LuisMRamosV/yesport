<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $nombre
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SubCategoria> $subcategorias
 * @property-read int|null $subcategorias_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperCategoria newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperCategoria newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperCategoria query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperCategoria whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperCategoria whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperCategoria whereNombre($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SuperCategoria whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class SuperCategoria extends Model
{
    protected $table = 'super_categorias';

    protected $fillable = [
        'nombre',
    ];


    //relacion uno a muchos con subcategorias
    public function subcategorias()
    {
        return $this->hasMany(SubCategoria::class, 'super_categoria_id');
    }

    protected static function booted()
    {
        static::deleting(function ($supercategoria) {
            // Borra todas las subcategorías, y cada subcategoría borra sus categorías
            foreach ($supercategoria->subcategorias as $subcategoria) {
                $subcategoria->delete();
            }
        });
    }
}
