<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_producto' => ['sometimes', 'required', 'string', 'max:150'],
            'descripcion'     => ['sometimes', 'nullable', 'string'],
            'precio'          => ['sometimes', 'required', 'numeric', 'min:0', 'max:9999.99'],
            'disponible'      => ['sometimes', 'boolean'],
            'id_categoria'    => ['sometimes', 'required', 'integer', 'exists:categoria,id_categoria'],
        ];
    }

    public function messages(): array
    {
        return (new StoreProductoRequest())->messages();
    }
}