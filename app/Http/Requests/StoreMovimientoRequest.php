<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMovimientoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // La autorización se manejará en el controlador o servicio, permitiendo la validación para todos.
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
            'material_id' => ['required', 'integer', 'exists:materiales,id'],
            'tipo_movimiento' => ['required', Rule::in(['entrada', 'salida', 'ajuste'])],
            'cantidad' => ['required', 'numeric', 'min:0.01'],
            'proveedor_id' => ['nullable', 'integer', 'exists:proveedores,id'],
            'cliente_id' => ['nullable', 'integer', 'exists:clientes,id'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
        ];
    }
}