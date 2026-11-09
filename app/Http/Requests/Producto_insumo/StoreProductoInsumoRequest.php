<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductoInsumoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_producto' => [
                'required',
                'integer',
                Rule::exists('producto', 'id_producto')->whereNull('deleted_at'),
            ],
            'id_insumo' => [
                'required',
                'integer',
                Rule::exists('insumo', 'id_insumo')->whereNull('deleted_at'),
            ],
            'cantidad_requerida' => ['required', 'numeric', 'gt:0', 'max:999999999.999'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_producto.required'        => 'El producto es obligatorio.',
            'id_producto.exists'          => 'El producto seleccionado no existe.',
            'id_insumo.required'          => 'El insumo es obligatorio.',
            'id_insumo.exists'            => 'El insumo seleccionado no existe.',
            'cantidad_requerida.required' => 'La cantidad requerida es obligatoria.',
            'cantidad_requerida.numeric'  => 'La cantidad requerida debe ser un número.',
            'cantidad_requerida.gt'       => 'La cantidad requerida debe ser mayor que cero.',
            'cantidad_requerida.max'      => 'La cantidad requerida está fuera del rango permitido.',
        ];
    }
}