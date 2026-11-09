<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequestMesa extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $id = $this->route('mesa') ?? $this->route('id');

        return [
            'numero_mesa' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:10',
                Rule::unique('mesa', 'numero_mesa')->ignore($id),
            ],
            'capacidad' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'min:1',
                'max:50',
            ],
            'ubicacion' => [
                $isUpdate ? 'sometimes' : 'nullable',
                'string',
                'max:50',
            ],
            'estado' => [
                'nullable',
                Rule::in(['disponible', 'ocupada', 'reservada', 'en_cuenta', 'mantenimiento']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'numero_mesa.required' => 'El número de mesa es obligatorio.',
            'numero_mesa.string' => 'El número de mesa debe ser texto.',
            'numero_mesa.max' => 'El número de mesa no puede superar los 10 caracteres.',
            'numero_mesa.unique' => 'Ese número de mesa ya está registrado.',
            'capacidad.required' => 'La capacidad es obligatoria.',
            'capacidad.integer' => 'La capacidad debe ser un número entero.',
            'capacidad.min' => 'La capacidad mínima debe ser de al menos 1 comensal.',
            'ubicacion.string' => 'La ubicación debe ser texto.',
            'estado.in' => 'El estado de la mesa no es válido.',
        ];
    }
}
