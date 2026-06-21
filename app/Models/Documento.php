<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    protected $table = 'documentos';

    protected $primaryKey = 'id_documento';

    protected $perPage = 20;

    protected $fillable = [
        'titulo',
        'tipo_documento',
        'descripcion',
        'url_archivo',
        'id_materia',
        'id_admin'
    ];

    public function materia()
    {
        return $this->belongsTo(\App\Models\Materia::class, 'id_materia', 'id_materia');
    }

    public function admin()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'id_admin', 'id_admin');
    }
}