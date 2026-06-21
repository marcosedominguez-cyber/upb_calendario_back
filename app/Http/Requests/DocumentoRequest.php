<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:150',
            'tipo_documento' => 'required|string|max:50',
            'descripcion' => 'nullable|string',
            'url_archivo' => 'required|string|max:255',
            'id_materia' => 'required|integer|exists:materias,id_materia',
            'id_admin' => 'required|integer|exists:admin,id_admin',
        ];
    }
}