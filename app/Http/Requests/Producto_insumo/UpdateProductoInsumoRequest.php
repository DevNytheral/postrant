<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductoInsumoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cantidad_requerida' => ['required', 'numeric', 'gt:0', 'max:999999999.999'],
        ];
    }

    public function messages(): array
    {
        return (new StoreProductoInsumoRequest())->messages();
    }
}