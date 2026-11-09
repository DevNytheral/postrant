<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequestPrediccionIa extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'id_insumo' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
            ],
            'consumo_estimado' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'stock_recomendado' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'cantidad_sugerida' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'nivel_riesgo' => [
                'sometimes',
                Rule::in(['bajo', 'medio', 'critico']),
            ],
            'estado' => [
                'sometimes',
                Rule::in(['pendiente', 'aplicada', 'descartada']),
            ],
            'horizonte_dias' => [
                'sometimes',
                'integer',
                'min:1',
            ],
            'observacion' => [
                'nullable',
                'string',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'id_insumo.required' => 'El insumo es obligatorio.',
            'id_insumo.integer' => 'El identificador del insumo debe ser numérico.',
            'id_insumo.exists' => 'El insumo seleccionado no existe.',

            'nivel_riesgo.required' => 'El nivel de riesgo es obligatorio.',
            'nivel_riesgo.string' => 'El nivel de riesgo debe ser texto.',
            'nivel_riesgo.max' => 'El nivel de riesgo no puede exceder los 50 caracteres.',

            'estado.required' => 'El estado es obligatorio.',
            'estado.string' => 'El estado debe ser texto.',
            'estado.max' => 'El estado no puede exceder los 50 caracteres.',

            'horizonte_dias.required' => 'El horizonte en días es obligatorio.',
            'horizonte_dias.integer' => 'El horizonte en días debe ser un número entero.',
            'horizonte_dias.min' => 'El horizonte debe ser de al menos 1 día.',

            'cantidad_sugerida.required' => 'La cantidad sugerida es obligatoria.',
            'cantidad_sugerida.numeric' => 'La cantidad sugerida debe ser un número.',
            'cantidad_sugerida.min' => 'La cantidad sugerida no puede ser negativa.',
        ];
    }
}
