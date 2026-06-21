<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Admin
 *
 * @property $id_admin
 * @property $nombre
 * @property $correo
 * @property $contrasena
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class admin extends Model
{
    protected $table = 'admin';

    protected $primaryKey = 'id_admin';

    protected $perPage = 20;

    protected $fillable = [
        'nombre',
        'correo',
        'contrasena'
    ];
}
