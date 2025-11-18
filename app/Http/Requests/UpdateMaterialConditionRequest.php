<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaterialConditionRequest extends FormRequest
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
        $materialConditionId = $this->route('material_condition') ? $this->route('material_condition')->id : null;

        return [
            'nombre' => ['sometimes', 'string', 'max:255', Rule::unique('condiciones_material', 'nombre')->ignore($materialConditionId)],
            'descripcion' => ['nullable', 'string'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombre.sometimes' => 'El campo nombre es opcional.',
            'nombre.string' => 'El campo nombre debe ser una cadena de texto.',
            'nombre.max' => 'El campo nombre no debe exceder los 255 caracteres.',
            'nombre.unique' => 'El nombre de la condición de material ya existe.',
            'descripcion.string' => 'El campo descripción debe ser una cadena de texto.',
        ];
    }
}
