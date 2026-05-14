<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ValiderMemoireRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdministrateur();
    }

    public function rules(): array
    {
        return [
            'decision'    => ['required', 'in:approuve,rejete'],
            'commentaire' => ['required_if:decision,rejete', 'nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'decision.required'              => 'La décision est obligatoire.',
            'decision.in'                    => 'La décision doit être : approuvé ou rejeté.',
            'commentaire.required_if'        => 'Le commentaire est obligatoire en cas de rejet.',
            'commentaire.max'                => 'Le commentaire ne doit pas dépasser 1000 caractères.',
        ];
    }
}
