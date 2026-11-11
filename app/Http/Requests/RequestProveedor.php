<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequestProveedor extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $proveedorId = $this->route('proveedor') ?? $this->route('id');

        return [
            'nit' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:30',
                Rule::unique('proveedor', 'nit')->ignore($proveedorId),
            ],
            'razon_social' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:150',
            ],
            'contacto' => [
                'nullable',
                'string',
                'max:100',
            ],
            'telefono' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:30',
            ],
            'correo' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('proveedor', 'correo')->ignore($proveedorId),
            ],
            'direccion' => [
                'nullable',
                'string',
                'max:200',
            ],
            'estado' => [
                'nullable',
                'string',
                Rule::in(['activo', 'inactivo']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nit.required' => 'El NIT es obligatorio.',
            'nit.string' => 'El NIT debe ser un texto.',
            'nit.max' => 'El NIT no puede exceder los 30 caracteres.',
            'nit.unique' => 'Este NIT ya está registrado.',

            'razon_social.required' => 'La razón social es obligatoria.',
            'razon_social.string' => 'La razón social debe ser un texto.',
            'razon_social.max' => 'La razón social no puede exceder los 150 caracteres.',

            'contacto.string' => 'El contacto debe ser un texto.',
            'contacto.max' => 'El contacto no puede exceder los 100 caracteres.',

            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'Debe proporcionar un correo electrónico válido.',
            'correo.max' => 'El correo no puede exceder los 150 caracteres.',
            'correo.unique' => 'Este correo ya está registrado.',

            'estado.in' => 'El estado solo puede ser activo o inactivo.',
        ];
    }
}
