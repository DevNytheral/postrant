<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AjustarStockInsumosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Positivo suma, negativo resta
            'cantidad' => ['required', 'numeric', 'not_in:0', 'between:-999999999.999,999999999.999'],
        ];
    }

    public function messages(): array
    {
        return [
            'cantidad.required' => 'La cantidad es obligatoria.',
            'cantidad.numeric'  => 'La cantidad debe ser un número.',
            'cantidad.not_in'   => 'La cantidad no puede ser cero.',
            'cantidad.between'  => 'La cantidad está fuera del rango permitido.',
        ];
    }
}