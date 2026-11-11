<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequestInsumo extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $id = $this->route('insumo') ?? $this->route('id');

        return [
            'nombre_insumo' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:120',
                Rule::unique('insumo', 'nombre_insumo')->ignore($id),
            ],
            'unidad_medida' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:20',
            ],
            'stock_actual' => [
                $isUpdate ? 'sometimes' : 'nullable',
                'numeric',
                'min:0',
            ],
            'stock_minimo' => [
                $isUpdate ? 'sometimes' : 'nullable',
                'numeric',
                'min:0',
            ],
            'costo_unitario_promedio' => [
                $isUpdate ? 'sometimes' : 'nullable',
                'numeric',
                'min:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_insumo.required' => 'El nombre del insumo es obligatorio.',
            'nombre_insumo.string' => 'El nombre del insumo debe ser texto.',
            'nombre_insumo.max' => 'El nombre no puede superar los 120 caracteres.',
            'nombre_insumo.unique' => 'Ya existe un insumo con ese nombre.',
            'unidad_medida.required' => 'La unidad de medida es obligatoria.',
            'unidad_medida.string' => 'La unidad de medida debe ser texto.',
            'unidad_medida.max' => 'La unidad de medida no puede superar los 20 caracteres.',
            'stock_actual.numeric' => 'El stock actual debe ser numérico.',
            'stock_actual.min' => 'El stock actual no puede ser negativo.',
            'stock_minimo.numeric' => 'El stock mínimo debe ser numérico.',
            'stock_minimo.min' => 'El stock mínimo no puede ser negativo.',
            'costo_unitario_promedio.numeric' => 'El costo promedio debe ser numérico.',
            'costo_unitario_promedio.min' => 'El costo promedio no puede ser negativo.',
        ];
    }
}
