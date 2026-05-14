<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreUtilisateurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdministrateur();
    }

    public function rules(): array
    {
        return [
            'nom'             => ['required', 'string', 'max:100'],
            'prenom'          => ['required', 'string', 'max:100'],
            'email'           => ['required', 'email', 'unique:users,email'],
            'password'        => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'role'            => ['required', 'in:etudiant,enseignant,administrateur'],
            'grade'           => ['nullable', 'string', 'max:100', 'required_if:role,enseignant'],
            'specialite'      => ['nullable', 'string', 'max:150'],
            'matricule'       => ['nullable', 'string', 'max:50', 'required_if:role,etudiant', 'unique:etudiants,matricule'],
            'filiere_id'      => ['nullable', 'exists:filieres,id', 'required_if:role,etudiant'],
            'annee_promotion' => ['nullable', 'integer', 'min:2000', 'max:' . date('Y')],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required'            => 'Le nom est obligatoire.',
            'prenom.required'         => 'Le prénom est obligatoire.',
            'email.required'          => 'L\'adresse e-mail est obligatoire.',
            'email.unique'            => 'Cette adresse e-mail est déjà utilisée.',
            'password.required'       => 'Le mot de passe est obligatoire.',
            'role.required'           => 'Le rôle est obligatoire.',
            'role.in'                 => 'Le rôle doit être : étudiant, enseignant ou administrateur.',
            'grade.required_if'       => 'Le grade est obligatoire pour un enseignant.',
            'matricule.required_if'   => 'Le matricule est obligatoire pour un étudiant.',
            'matricule.unique'        => 'Ce matricule est déjà utilisé.',
            'filiere_id.required_if'  => 'La filière est obligatoire pour un étudiant.',
        ];
    }
}
