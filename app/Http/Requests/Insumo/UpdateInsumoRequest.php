<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInsumoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_insumo' => [
                'sometimes',
                'required',
                'string',
                'max:120',
                Rule::unique('insumo', 'nombre_insumo')->ignore($this->route('insumo')),
            ],
            'unidad_medida' => ['sometimes', 'required', 'string', Rule::in(StoreInsumoRequest::UNIDADES)],
            'stock_minimo'  => ['sometimes', 'numeric', 'min:0', 'max:999999999.999'],
        ];
    }

    public function messages(): array
    {
        return (new StoreInsumoRequest())->messages();
    }
}