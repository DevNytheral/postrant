<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequestCompra extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $compraId = $this->route('compra') ?? $this->route('id'); 

        return [
            'id_proveedor' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'exists:proveedor,id_proveedor'
            ],
            'id_empleado' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'exists:empleado,id_empleado'
            ],
            'numero_factura_proveedor' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:50',
                Rule::unique('compra', 'numero_factura_proveedor')->ignore($compraId, 'id_compra')
            ],
            'fecha_compra' => [
                $isUpdate ? 'sometimes' : 'required',
                'date'
            ],
            'total' => [
                $isUpdate ? 'sometimes' : 'required',
                'numeric',
                'min:0'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'id_proveedor.required' => 'El proveedor es obligatorio.',
            'id_proveedor.integer' => 'El identificador del proveedor debe ser numérico.',
            'id_proveedor.exists' => 'El proveedor seleccionado no existe.',

            'id_empleado.required' => 'El empleado es obligatorio.',
            'id_empleado.integer' => 'El identificador del empleado debe ser numérico.',
            'id_empleado.exists' => 'El empleado seleccionado no existe.',

            'numero_factura_proveedor.required' => 'El número de factura es obligatorio.',
            'numero_factura_proveedor.string' => 'El número de factura debe ser texto.',
            'numero_factura_proveedor.max' => 'El número de factura no puede exceder los 50 caracteres.',
            'numero_factura_proveedor.unique' => 'Este número de factura ya fue registrado.',

            'fecha_compra.required' => 'La fecha de compra es obligatoria.',
            'fecha_compra.date' => 'Debe proporcionar una fecha válida.',

            'total.required' => 'El total de la compra es obligatorio.',
            'total.numeric' => 'El total debe ser un valor numérico.',
            'total.min' => 'El total no puede ser negativo.'
        ];
    }
}