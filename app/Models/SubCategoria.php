<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
