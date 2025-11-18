<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaterialRequest extends FormRequest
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
            'nombre' => ['required', 'string', 'max:255', 'unique:materiales,nombre'],
            'descripcion' => ['nullable', 'string'],
            'unidad_medida' => ['required', 'string', 'in:kg,tonelada,unidad'],
            'proveedor_id' => ['required', 'exists:proveedores,id'],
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
            'nombre.required' => 'El campo nombre es obligatorio.',
            'nombre.string' => 'El campo nombre debe ser una cadena de texto.',
            'nombre.max' => 'El campo nombre no debe exceder los 255 caracteres.',
            'nombre.unique' => 'El nombre del material ya existe.',
            'descripcion.string' => 'El campo descripción debe ser una cadena de texto.',
            'unidad_medida.required' => 'El campo unidad de medida es obligatorio.',
            'unidad_medida.string' => 'El campo unidad de medida debe ser una cadena de texto.',
            'unidad_medida.in' => 'La unidad de medida seleccionada no es válida.',
            'proveedor_id.required' => 'Debe seleccionar un proveedor.',
            'proveedor_id.exists' => 'El proveedor seleccionado no existe.',
        ];
    }
}
