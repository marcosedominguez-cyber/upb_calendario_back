<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventosCalendarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'tipo_evento' => 'required|string|max:20',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date',
            'es_recurrente' => 'required|boolean',
            'id_calendario' => 'required|integer|exists:calendario,id_calendario',
            'id_materia' => 'nullable|integer|exists:materias,id_materia',
        ];
    }
}