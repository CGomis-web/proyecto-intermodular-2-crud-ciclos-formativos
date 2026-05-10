<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Clase encargada de validar los datos del formulario
 * para la creacion y actualización de ciclos formativos.
 */
class StoreCicloFormativoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Permite el acceso a la validación sin restricciones.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * Define las reglas de validación para cada campo del formulario.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => 'required|max:150',
            'familia_profesional' => 'required|max:100',
            'grado' => 'required|max:50',
            'modalidad' => 'required|max:80',
            'decreto_referencia' => 'required|max:250',
            'activo' => 'required|boolean',
        ];
    }
}
