<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login' => 'required_without_all:correo,nombre_usuario|string',
            'correo' => 'required_without_all:login,nombre_usuario|email',
            'nombre_usuario' => 'required_without_all:login,correo|string',
            'password' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'login.required_without_all' => 'Debe ingresar su usuario o correo electrónico.',
            'correo.required_without_all' => 'Debe ingresar su usuario o correo electrónico.',
            'nombre_usuario.required_without_all' => 'Debe ingresar su usuario o correo electrónico.',
            'password.required' => 'La contraseña es requerida.',
        ];
    }
}
