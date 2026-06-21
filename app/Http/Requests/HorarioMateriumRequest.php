<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HorarioMateriumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dia_semana' => 'required|string|max:15',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
            'aula' => 'nullable|string|max:50',
            'id_materia' => 'required|integer|exists:materias,id_materia',
        ];
    }
}