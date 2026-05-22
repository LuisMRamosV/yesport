<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $nombre
 * @property string $descripcion
 * @property string|null $sucursal
 * @property string $direccion
 * @property string $telefonos
 * @property string $logo
 * @property string $logo_login
 * @property string $email
 * @property string $divisa
 * @property string|null $pagina_web
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste whereDescripcion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste whereDireccion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste whereDivisa($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste whereLogoLogin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste whereNombre($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste wherePaginaWeb($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste whereSucursal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste whereTelefonos($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ajuste whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Ajuste extends Model
{
    protected $table = 'ajustes';

    protected $fillable = [
        'nombre',
        'descripcion',
        'sucursal',
        'direccion',
        'telefonos',
        'logo',
        'logo_login',
        'email',
        'divisa',
        'pagina_web',
    ];
}
