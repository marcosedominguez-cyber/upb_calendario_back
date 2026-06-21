<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UsuarioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
			'cod_est_upb' => 'required|string',
			'nombre' => 'required|string',
			'apellido' => 'required|string',
			'edad' => 'required',
			'correo' => 'required|string',
			'contrasena' => 'required|string',
			'id_carrera' => 'required',
        ];
    }
}
