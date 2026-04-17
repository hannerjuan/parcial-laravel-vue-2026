<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoriaRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true; // Cambiamos a true
    }

    public function rules(): array
    {
        return [
            'nombre' => 'sometimes|required|string|max:255',
            'prioridad' => 'sometimes|required|integer|min:1',
            'estado' => 'sometimes|required|boolean',
        ];
    }
}