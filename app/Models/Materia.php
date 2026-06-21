<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Materia
 *
 * @property $id_materia
 * @property $nombre
 * @property $creditos
 * @property $duracion_semanas
 * @property $tipo_materia
 * @property $id_modulo
 * @property $id_admin
 * @property $created_at
 * @property $updated_at
 *
 * @property Modulo $modulo
 * @property Admin $admin
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Materia extends Model
{
    protected $table = 'materias';

    protected $primaryKey = 'id_materia';

    protected $perPage = 20;

    protected $fillable = [
        "nombre",
        "creditos",
        "duracion_semanas",
        "tipo_materia",
        "id_modulo" ,
        "id_admin" 
    ];
}
