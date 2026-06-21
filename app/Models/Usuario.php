<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Usuario
 *
 * @property $cod_est_upb
 * @property $nombre
 * @property $apellido
 * @property $edad
 * @property $correo
 * @property $contrasena
 * @property $id_carrera
 * @property $created_at
 * @property $updated_at
 *
 * @property Carrera $carrera
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Usuario extends Model
{
    protected $table = 'usuario';

    protected $primaryKey = 'id_usuario';

    protected $perPage = 20;

    protected $fillable = [
        'cod_est_upb',
        'nombre',
        'apellido',
        'edad',
        'correo',
        'contrasena',
        'id_carrera'
    ];
}

