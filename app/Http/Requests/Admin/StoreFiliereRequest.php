<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreFiliereRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdministrateur();
    }

    public function rules(): array
    {
        return [
            'nom'         => ['required', 'string', 'max:100', 'unique:filieres,nom'],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom de la filière est obligatoire.',
            'nom.max'      => 'Le nom ne doit pas dépasser 100 caractères.',
            'nom.unique'   => 'Cette filière existe déjà.',
        ];
    }
}
