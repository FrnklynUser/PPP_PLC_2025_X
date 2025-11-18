<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDriverRequest extends FormRequest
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
            'nombre' => ['required', 'string', 'max:255'],
            'apellidos' => ['required', 'string', 'max:255'],
            'dni' => ['required', 'string', 'max:20', 'unique:choferes,dni'],
            'licencia' => ['required', 'string', 'max:50', 'unique:choferes,licencia'],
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
            'nombre.required' => 'El campo nombre es obligatorio.',
            'nombre.string' => 'El campo nombre debe ser una cadena de texto.',
            'nombre.max' => 'El campo nombre no debe exceder los 255 caracteres.',
            'apellidos.required' => 'El campo apellidos es obligatorio.',
            'apellidos.string' => 'El campo apellidos debe ser una cadena de texto.',
            'apellidos.max' => 'El campo apellidos no debe exceder los 255 caracteres.',
            'dni.required' => 'El campo DNI es obligatorio.',
            'dni.string' => 'El campo DNI debe ser una cadena de texto.',
            'dni.max' => 'El campo DNI no debe exceder los 20 caracteres.',
            'dni.unique' => 'El DNI ya ha sido registrado.',
            'licencia.required' => 'El campo licencia es obligatorio.',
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
