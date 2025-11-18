<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProviderRequest extends FormRequest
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
        $providerId = $this->route('provider') ? $this->route('provider')->id : null;

        return [
            'nombre' => ['sometimes', 'string', 'max:255'],
            'ruc' => ['sometimes', 'string', 'max:20', Rule::unique('proveedores', 'ruc')->ignore($providerId)],
            'direccion' => ['nullable', 'string', 'max:255'],
            'celular' => ['nullable', 'string', 'max:20'],
            'correo' => ['nullable', 'email', 'max:255'],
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
            'ruc.sometimes' => 'El campo RUC es opcional.',
            'ruc.string' => 'El campo RUC debe ser una cadena de texto.',
            'ruc.max' => 'El campo RUC no debe exceder los 20 caracteres.',
            'ruc.unique' => 'El RUC ya ha sido registrado.',
            'direccion.string' => 'El campo dirección debe ser una cadena de texto.',
            'direccion.max' => 'El campo dirección no debe exceder los 255 caracteres.',
            'celular.string' => 'El campo celular debe ser una cadena de texto.',
            'celular.max' => 'El campo celular no debe exceder los 20 caracteres.',
            'correo.email' => 'El campo correo debe ser una dirección de correo válida.',
            'correo.max' => 'El campo correo no debe exceder los 255 caracteres.',
        ];
    }
}
