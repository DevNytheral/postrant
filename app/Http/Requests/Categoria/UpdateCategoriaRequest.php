<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_categoria' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                Rule::unique('categoria', 'nombre_categoria')->ignore($this->route('categoria')),
            ],
            'descripcion' => ['sometimes', 'nullable', 'string', 'max:255'],
            'activa'      => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return (new StoreCategoriaRequest())->messages();
    }
}