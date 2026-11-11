<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequestPedido extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $pedidoId = $this->route('pedido') ?? $this->route('id');

        return [
            'codigo' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('pedidos', 'codigo')->ignore($pedidoId),
            ],
            'mesa_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
            ],
            'mesero_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
            ],
            'estado' => [
                'sometimes',
                Rule::in(['abierto', 'en_cuenta', 'pagado', 'cancelado']),
            ],
            'subtotal' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'total' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'mesa_id.required' => 'La mesa es obligatoria.',
            'mesero_id.required' => 'El mesero es obligatorio.',
            'codigo.unique' => 'El código de comanda ya existe.',
            'estado.in' => 'El estado indicado no es válido.',
        ];
    }
}
