<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInsumoRequest extends FormRequest
{
    public const UNIDADES = ['kg', 'g', 'ml', 'l', 'unidad'];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_insumo'           => ['required', 'string', 'max:120', 'unique:insumo,nombre_insumo'],
            'unidad_medida'           => ['required', 'string', Rule::in(self::UNIDADES)],
            'stock_actual'            => ['sometimes', 'numeric', 'min:0', 'max:999999999.999'],
            'stock_minimo'            => ['sometimes', 'numeric', 'min:0', 'max:999999999.999'],
            'costo_unitario_promedio' => ['sometimes', 'numeric', 'min:0', 'max:9999999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_insumo.required'           => 'El nombre del insumo es obligatorio.',
            'nombre_insumo.max'                => 'El nombre no puede superar los 120 caracteres.',
            'nombre_insumo.unique'             => 'Ya existe un insumo con ese nombre.',
            'unidad_medida.required'           => 'La unidad de medida es obligatoria.',
            'unidad_medida.in'                 => 'La unidad debe ser una de: kg, g, ml, l o unidad.',
            'stock_actual.numeric'             => 'El stock actual debe ser un número.',
            'stock_actual.min'                 => 'El stock actual no puede ser negativo.',
            'stock_minimo.numeric'             => 'El stock mínimo debe ser un número.',
            'stock_minimo.min'                 => 'El stock mínimo no puede ser negativo.',
            'costo_unitario_promedio.numeric'  => 'El costo unitario debe ser un número.',
            'costo_unitario_promedio.min'      => 'El costo unitario no puede ser negativo.',
        ];
    }
}