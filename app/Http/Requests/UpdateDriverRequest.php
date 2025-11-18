<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDriverRequest extends FormRequest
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
        $driverId = $this->route('driver') ? $this->route('driver')->id : null;

        return [
            'nombre' => ['sometimes', 'string', 'max:255'],
            'apellidos' => ['sometimes', 'string', 'max:255'],
            'dni' => ['sometimes', 'string', 'max:20', Rule::unique('choferes', 'dni')->ignore($driverId)],
            'licencia' => ['sometimes', 'string', 'max:50', Rule::unique('choferes', 'licencia')->ignore($driverId)],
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
            'nombre.sometimes' => 'El campo nombre es opcional.',
            'nombre.string' => 'El campo nombre debe ser una cadena de texto.',
            'nombre.max' => 'El campo nombre no debe exceder los 255 caracteres.',
            'apellidos.sometimes' => 'El campo apellidos es opcional.',
            'apellidos.string' => 'El campo apellidos debe ser una cadena de texto.',
            'apellidos.max' => 'El campo apellidos no debe exceder los 255 caracteres.',
            'dni.sometimes' => 'El campo DNI es opcional.',
            'dni.string' => 'El campo DNI debe ser una cadena de texto.',
            'dni.max' => 'El campo DNI no debe exceder los 20 caracteres.',
            'dni.unique' => 'El DNI ya ha sido registrado.',
            'licencia.sometimes' => 'El campo licencia es opcional.',
            'licencia.string' => 'El campo licencia debe ser una cadena de texto.',
            'licencia.max' => 'El campo licencia no debe exceder los 50 caracteres.',
            'licencia.unique' => 'La licencia ya ha sido registrada.',
            'direccion.string' => 'El campo dirección debe ser una cadena de texto.',
            'direccion.max' => 'El campo dirección no debe exceder los 255 caracteres.',
            'celular.string' => 'El campo celular debe ser una cadena de texto.',
            'celular.max' => 'El campo celular no debe exceder los 20 caracteres.',
        ];
    }
}
