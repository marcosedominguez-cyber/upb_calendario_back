<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calendario extends Model
{
    protected $table = 'calendario';

    protected $primaryKey = 'id_calendario';

    protected $perPage = 20;

    protected $fillable = [
        'cod_est_upb'
    ];

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'cod_est_upb', 'cod_est_upb');
    }
}