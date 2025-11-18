<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaterialRequest extends FormRequest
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
        $materialId = $this->route('material') ? $this->route('material')->id : null;

        return [
            'nombre' => ['sometimes', 'string', 'max:255', Rule::unique('materiales', 'nombre')->ignore($materialId)],
            'descripcion' => ['nullable', 'string'],
            'unidad_medida' => ['sometimes', 'string', 'in:kg,tonelada,unidad'],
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
            'nombre.unique' => 'El nombre del material ya existe.',
            'descripcion.string' => 'El campo descripción debe ser una cadena de texto.',
            'unidad_medida.sometimes' => 'El campo unidad de medida es opcional.',
            'unidad_medida.string' => 'El campo unidad de medida debe ser una cadena de texto.',
            'unidad_medida.in' => 'La unidad de medida seleccionada no es válida.',
        ];
    }
}
