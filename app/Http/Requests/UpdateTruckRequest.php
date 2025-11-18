<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTruckRequest extends FormRequest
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
        $truckId = $this->route('truck') ? $this->route('truck')->id : null;

        return [
            'placa' => ['sometimes', 'string', 'max:255', Rule::unique('camiones', 'placa')->ignore($truckId)],
            'marca' => ['sometimes', 'string', 'max:255'],
            'modelo' => ['nullable', 'string', 'max:255'],
            'driver_id' => ['nullable', 'exists:choferes,id'],
            'transport_company_id' => ['nullable', 'exists:empresas_transporte,id'],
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
            'placa.sometimes' => 'El campo placa es opcional.',
            'placa.string' => 'El campo placa debe ser una cadena de texto.',
            'placa.max' => 'El campo placa no debe exceder los 255 caracteres.',
            'placa.unique' => 'La placa ya ha sido registrada.',
            'marca.sometimes' => 'El campo marca es opcional.',
            'marca.string' => 'El campo marca debe ser una cadena de texto.',
            'marca.max' => 'El campo marca no debe exceder los 255 caracteres.',
            'modelo.string' => 'El campo modelo debe ser una cadena de texto.',
            'modelo.max' => 'El campo modelo no debe exceder los 255 caracteres.',
            'driver_id.exists' => 'El conductor seleccionado no es válido.',
            'transport_company_id.exists' => 'La empresa de transporte seleccionada no es válida.',
        ];
    }
}
