<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequestCategoria extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $id = $this->route('categoria') ?? $this->route('id');

        return [
            'nombre_categoria' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:100',
                Rule::unique('categoria', 'nombre_categoria')->ignore($id),
            ],
            'descripcion' => [
                'nullable',
                'string',
                'max:255',
            ],
            'activa' => [
                $isUpdate ? 'sometimes' : 'nullable',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_categoria.required' => 'El nombre de la categoría es obligatorio.',
            'nombre_categoria.string' => 'El nombre de la categoría debe ser texto.',
            'nombre_categoria.max' => 'El nombre no puede exceder los 100 caracteres.',
            'nombre_categoria.unique' => 'Ya existe una categoría con ese nombre.',
            'descripcion.string' => 'La descripción debe ser texto.',
            'descripcion.max' => 'La descripción no puede exceder los 255 caracteres.',
            'activa.boolean' => 'El campo activa debe ser verdadero o falso.',
        ];
    }
}
