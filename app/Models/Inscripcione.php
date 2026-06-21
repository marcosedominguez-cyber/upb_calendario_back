<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscripcione extends Model
{
    protected $table = 'inscripciones';

    protected $primaryKey = 'id_inscripcion';

    protected $perPage = 20;

    protected $fillable = [
        'fecha_inscripcion',
        'estado',
        'nota_final',
        'cod_est_upb',
        'id_materia'
    ];

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'cod_est_upb', 'cod_est_upb');
    }

    public function materia()
    {
        return $this->belongsTo(\App\Models\Materia::class, 'id_materia', 'id_materia');
    }
}