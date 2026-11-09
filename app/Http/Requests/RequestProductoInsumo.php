<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RequestProductoInsumo extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'id_producto' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
            ],
            'id_insumo' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
            ],
            'cantidad_requerida' => [
                $isUpdate ? 'sometimes' : 'required',
                'numeric',
                'gt:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'id_producto.required' => 'El producto es obligatorio.',
            'id_producto.integer' => 'El ID del producto debe ser un número entero.',
            'id_insumo.required' => 'El insumo es obligatorio.',
            'id_insumo.integer' => 'El ID del insumo debe ser un número entero.',
            'cantidad_requerida.required' => 'La cantidad requerida es obligatoria.',
            'cantidad_requerida.numeric' => 'La cantidad requerida debe ser numérica.',
            'cantidad_requerida.gt' => 'La cantidad requerida debe ser mayor a cero.',
        ];
    }
}
