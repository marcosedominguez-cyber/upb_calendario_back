<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlanEstudioMateriumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'horas_asignadas' => 'required|integer',
            'prioridad' => 'nullable|integer',
            'id_plan' => 'required|integer|exists:plan_estudio,id_plan',
            'id_materia' => 'required|integer|exists:materias,id_materia',
        ];
    }
}