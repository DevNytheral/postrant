<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RequestDetalleCompra extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'id_compra' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'exists:compra,id',
            ],
            'id_insumo' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
            ],
            'cantidad_comprada' => [
                'sometimes',
                'numeric',
                'min:0.001',
            ],
            'cantidad' => [
                'sometimes',
                'numeric',
                'min:0.001',
            ],
            'precio_unitario' => [
                $isUpdate ? 'sometimes' : 'required',
                'numeric',
                'min:0',
            ],
            'subtotal' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'id_compra.required' => 'La compra es obligatoria.',
            'id_compra.integer' => 'El identificador de la compra debe ser numérico.',
            'id_compra.exists' => 'La compra seleccionada no existe.',

            'id_insumo.required' => 'El insumo es obligatorio.',
            'id_insumo.integer' => 'El identificador del insumo debe ser numérico.',
            'id_insumo.exists' => 'El insumo seleccionado no existe.',

            'cantidad.required' => 'La cantidad es obligatoria.',
            'cantidad.numeric' => 'La cantidad debe ser un valor numérico.',
            'cantidad.min' => 'La cantidad debe ser mayor a cero.',

            'precio_unitario.required' => 'El precio unitario es obligatorio.',
            'precio_unitario.numeric' => 'El precio unitario debe ser un valor numérico.',
            'precio_unitario.min' => 'El precio unitario no puede ser negativo.',
        ];
    }
}
