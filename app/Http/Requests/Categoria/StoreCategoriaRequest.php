<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_categoria' => ['required', 'string', 'max:100', 'unique:categoria,nombre_categoria'],
            'descripcion'      => ['nullable', 'string', 'max:255'],
            'activa'           => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_categoria.required' => 'El nombre de la categoría es obligatorio.',
            'nombre_categoria.max'      => 'El nombre no puede superar los 100 caracteres.',
            'nombre_categoria.unique'   => 'Ya existe una categoría con ese nombre.',
            'descripcion.max'           => 'La descripción no puede superar los 255 caracteres.',
            'activa.boolean'            => 'El campo activa debe ser verdadero o falso.',
        ];
    }
}