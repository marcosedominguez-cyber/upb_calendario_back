<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventosCalendario extends Model
{
    protected $table = 'eventos_calendario';

    protected $primaryKey = 'id_evento';

    protected $perPage = 20;

    protected $fillable = [
        'titulo',
        'descripcion',
        'tipo_evento',
        'fecha_inicio',
        'fecha_fin',
        'es_recurrente',
        'id_calendario',
        'id_materia'
    ];

    public function calendario()
    {
        return $this->belongsTo(\App\Models\Calendario::class, 'id_calendario', 'id_calendario');
    }

    public function materia()
    {
        return $this->belongsTo(\App\Models\Materia::class, 'id_materia', 'id_materia');
    }
}