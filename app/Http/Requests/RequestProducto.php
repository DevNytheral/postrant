<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RequestProducto extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'nombre_producto' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:150',
            ],
            'descripcion' => [
                'nullable',
                'string',
            ],
            'precio' => [
                $isUpdate ? 'sometimes' : 'required',
                'numeric',
                'min:0',
            ],
            'disponible' => [
                $isUpdate ? 'sometimes' : 'nullable',
                'boolean',
            ],
            'id_categoria' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_producto.required' => 'El nombre del producto es obligatorio.',
            'nombre_producto.string' => 'El nombre del producto debe ser texto.',
            'nombre_producto.max' => 'El nombre del producto no puede exceder los 150 caracteres.',
            'precio.required' => 'El precio del producto es obligatorio.',
            'precio.numeric' => 'El precio debe ser un valor numérico.',
            'precio.min' => 'El precio no puede ser negativo.',
            'disponible.boolean' => 'El campo disponible debe ser verdadero o falso.',
            'id_categoria.required' => 'La categoría es obligatoria.',
            'id_categoria.integer' => 'El ID de la categoría debe ser un número entero.',
        ];
    }
}
