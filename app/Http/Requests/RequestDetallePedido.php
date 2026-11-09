<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequestDetallePedido extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'pedido_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
            ],
            'producto_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
            ],
            'cantidad' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'min:1',
            ],
            'precio_unitario' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'observaciones' => [
                'nullable',
                'string',
                'max:255',
            ],
            'estado' => [
                'sometimes',
                Rule::in(['solicitado', 'en_preparacion', 'servido', 'cancelado']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'pedido_id.required' => 'El pedido es obligatorio.',
            'producto_id.required' => 'El producto es obligatorio.',
            'cantidad.required' => 'La cantidad es obligatoria.',
            'cantidad.min' => 'La cantidad mínima es 1.',
        ];
    }
}
