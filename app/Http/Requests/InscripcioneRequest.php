<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InscripcioneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fecha_inscripcion' => 'required|date',
            'estado' => 'required|string|max:20',
            'nota_final' => 'nullable|numeric',
            'cod_est_upb' => 'required|string|exists:usuario,cod_est_upb',
            'id_materia' => 'required|integer|exists:materias,id_materia',
        ];
    }
}