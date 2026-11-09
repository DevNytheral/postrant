<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_producto' => ['required', 'string', 'max:150'],
            'descripcion'     => ['nullable', 'string'],
            'precio'          => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'disponible'      => ['sometimes', 'boolean'],
            'id_categoria'    => ['required', 'integer', 'exists:categoria,id_categoria'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_producto.required' => 'El nombre del producto es obligatorio.',
            'nombre_producto.max'      => 'El nombre no puede superar los 150 caracteres.',
            'precio.required'          => 'El precio es obligatorio.',
            'precio.numeric'           => 'El precio debe ser un número.',
            'precio.min'               => 'El precio no puede ser negativo.',
            'id_categoria.required'    => 'La categoría es obligatoria.',
            'id_categoria.exists'      => 'La categoría seleccionada no existe.',
        ];
    }
}