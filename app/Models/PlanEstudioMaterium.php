<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanEstudioMaterium extends Model
{
    protected $table = 'plan_estudio_materia';

    protected $primaryKey = 'id_plan_materia';

    protected $perPage = 20;

    protected $fillable = [
        'horas_asignadas',
        'prioridad',
        'id_plan',
        'id_materia'
    ];

    public function planEstudio()
    {
        return $this->belongsTo(\App\Models\PlanEstudio::class, 'id_plan', 'id_plan');
    }

    public function materia()
    {
        return $this->belongsTo(\App\Models\Materia::class, 'id_materia', 'id_materia');
    }
}