<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Modulo
 *
 * @property $id_modulo
 * @property $nombre
 * @property $numero_modulo
 * @property $fecha_inicio
 * @property $fecha_fin
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Modulo extends Model
{
    protected $table = 'modulo';

    protected $primaryKey = 'id_modulo';

    protected $perPage = 20;

    protected $fillable = [
        'nombre',
        'numero_modulo',
        'fecha_inicio',
        'fecha_fin'
    ];
}
