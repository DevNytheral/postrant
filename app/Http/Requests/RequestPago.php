<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequestPago extends FormRequest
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
            'metodo_pago' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::in(['efectivo', 'tarjeta_debito', 'tarjeta_credito', 'transferencia_qr', 'mixto']),
            ],
            'incluye_propina' => [
                'sometimes',
                'boolean',
            ],
            'propina' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'monto_recibido' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'monto_efectivo' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'monto_electronico' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'cajero_id' => [
                'sometimes',
                'integer',
            ],
            'cliente_documento' => [
                'nullable',
                'string',
                'max:30',
            ],
            'cliente_nombre' => [
                'nullable',
                'string',
                'max:150',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'pedido_id.required' => 'El id del pedido a cobrar es obligatorio.',
            'metodo_pago.required' => 'El método de pago es obligatorio.',
            'metodo_pago.in' => 'El método de pago no es válido.',
        ];
    }
}
