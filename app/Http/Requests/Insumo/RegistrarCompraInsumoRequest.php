<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistrarCompraInsumoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cantidad_comprada'     => ['required', 'numeric', 'gt:0', 'max:999999999.999'],
            'costo_unitario_compra' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'cantidad_comprada.required'     => 'La cantidad comprada es obligatoria.',
            'cantidad_comprada.gt'           => 'La cantidad comprada debe ser mayor que cero.',
            'costo_unitario_compra.required' => 'El costo unitario de la compra es obligatorio.',
            'costo_unitario_compra.min'      => 'El costo unitario no puede ser negativo.',
        ];
    }
}