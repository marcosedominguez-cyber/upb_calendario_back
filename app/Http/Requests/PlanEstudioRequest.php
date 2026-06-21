<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlanEstudioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:100',
            'intensidad' => 'required|string|max:20',
            'horas_disponibles_semana' => 'required|integer',
            'rendimiento_objetivo' => 'nullable|string|max:20',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date',
            'cod_est_upb' => 'required|string|exists:usuario,cod_est_upb',
        ];
    }
}