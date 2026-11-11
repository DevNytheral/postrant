<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequestUsuario extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $id = $this->route('usuario') ?? $this->route('empleado') ?? $this->route('id');

        return [
            'nombres' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:100',
            ],
            'apellidos' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:100',
            ],
            'num_identificacion' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:20',
                Rule::unique('usuario', 'num_identificacion')->ignore($id),
            ],
            'telefono' => [
                'nullable',
                'string',
                'max:20',
            ],
            'correo' => [
                $isUpdate ? 'sometimes' : 'required',
                'email',
                'max:150',
                Rule::unique('usuario', 'correo')->ignore($id),
            ],
            'nombre_usuario' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:50',
                Rule::unique('usuario', 'nombre_usuario')->ignore($id),
            ],
            'password' => [
                $isUpdate ? 'nullable' : 'required',
                'string',
                'min:6',
            ],
            'estado' => [
                'nullable',
                Rule::in(['activo', 'inactivo']),
            ],
            'fecha_ingreso' => [
                $isUpdate ? 'sometimes' : 'required',
                'date',
            ],
            'id_rol' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nombres.required' => 'El nombre es obligatorio.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'num_identificacion.required' => 'El número de identificación es obligatorio.',
            'num_identificacion.unique' => 'Ese número de identificación ya está registrado.',
            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'Debe ingresar un correo electrónico válido.',
            'correo.unique' => 'Ese correo electrónico ya está registrado.',
            'nombre_usuario.required' => 'El nombre de usuario es obligatorio.',
            'nombre_usuario.unique' => 'Ese nombre de usuario ya está en uso.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'estado.in' => 'El estado debe ser activo o inactivo.',
            'fecha_ingreso.required' => 'La fecha de ingreso es obligatoria.',
            'fecha_ingreso.date' => 'La fecha de ingreso no tiene un formato válido.',
            'id_rol.required' => 'El rol es obligatorio.',
            'id_rol.integer' => 'El ID del rol debe ser un número entero.',
        ];
    }
}
