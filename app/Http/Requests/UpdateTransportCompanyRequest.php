<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTransportCompanyRequest extends FormRequest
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
        $transportCompanyId = $this->route('transport_company') ? $this->route('transport_company')->id : null;

        return [
            'nombre_razon_social' => ['sometimes', 'string', 'max:255'],
            'ruc' => ['sometimes', 'string', 'max:20', Rule::unique('empresas_transporte', 'ruc')->ignore($transportCompanyId)],
            'direccion' => ['nullable', 'string', 'max:255'],
            'celular' => ['nullable', 'string', 'max:20'],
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
            'nombre_razon_social.sometimes' => 'El campo nombre o razón social es opcional.',
            'nombre_razon_social.string' => 'El campo nombre o razón social debe ser una cadena de texto.',
            'nombre_razon_social.max' => 'El campo nombre o razón social no debe exceder los 255 caracteres.',
            'ruc.sometimes' => 'El campo RUC es opcional.',
            'ruc.string' => 'El campo RUC debe ser una cadena de texto.',
            'ruc.max' => 'El campo RUC no debe exceder los 20 caracteres.',
            'ruc.unique' => 'El RUC ya ha sido registrado.',
            'direccion.string' => 'El campo dirección debe ser una cadena de texto.',
            'direccion.max' => 'El campo dirección no debe exceder los 255 caracteres.',
            'celular.string' => 'El campo celular debe ser una cadena de texto.',
            'celular.max' => 'El campo celular no debe exceder los 20 caracteres.',
        ];
    }
}
