<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HorarioMaterium extends Model
{
    protected $table = 'horario_materia';

    protected $primaryKey = 'id_horario';

    protected $perPage = 20;

    protected $fillable = [
        'dia_semana',
        'hora_inicio',
        'hora_fin',
        'aula',
        'id_materia'
    ];

    public function materia()
    {
        return $this->belongsTo(\App\Models\Materia::class, 'id_materia', 'id_materia');
    }
}