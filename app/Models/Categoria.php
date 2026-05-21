<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    /** @use HasFactory<\Database\Factories\CategoriaFactory> */
    use HasFactory;

    protected $fillable = [

        'sub_categoria_id',
        'nombre',
        'slug',
        'descripcion',

    ];

    public function productos(){

        return $this->hasMany(Producto::class);
    }
    
    //relacion con subcategoria
    public function subCategoria()
    {
        return $this->belongsTo(SubCategoria::class,'sub_categoria_id');
    }


}
