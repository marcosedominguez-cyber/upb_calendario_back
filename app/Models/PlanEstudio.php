<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanEstudio extends Model
{
    protected $table = 'plan_estudio';

    protected $primaryKey = 'id_plan';

    protected $perPage = 20;

    protected $fillable = [
        'nombre',
        'intensidad',
        'horas_disponibles_semana',
        'rendimiento_objetivo',
        'fecha_inicio',
        'fecha_fin',
        'cod_est_upb'
    ];

    public function usuario()
    {
        return $this->belongsTo(\App\Models\Usuario::class, 'cod_est_upb', 'cod_est_upb');
    }
}