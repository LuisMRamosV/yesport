<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
