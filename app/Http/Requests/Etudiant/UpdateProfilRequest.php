<?php

namespace App\Http\Requests\Etudiant;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'nom'                   => ['required', 'string', 'max:100'],
            'prenom'                => ['required', 'string', 'max:100'],
            'email'                 => ['required', 'email', 'unique:users,email,' . auth()->id()],
            'password'              => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required'     => 'Le nom est obligatoire.',
            'prenom.required'  => 'Le prénom est obligatoire.',
            'email.required'   => 'L\'adresse e-mail est obligatoire.',
            'email.email'      => 'L\'adresse e-mail n\'est pas valide.',
            'email.unique'     => 'Cette adresse e-mail est déjà utilisée.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'password.min'     => 'Le mot de passe doit contenir au moins 8 caractères, des lettres et des chiffres.',
        ];
    }
}
