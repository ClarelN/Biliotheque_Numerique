<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom'             => ['required', 'string', 'max:100'],
            'prenom'          => ['required', 'string', 'max:100'],
            'email'           => ['required', 'email', 'unique:users,email'],
            'password'        => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'role'            => ['required', 'in:etudiant,enseignant'],
            'filiere_id'      => ['required_if:role,etudiant', 'nullable', 'exists:filieres,id'],
            'matricule'       => ['required_if:role,etudiant', 'nullable', 'string', 'max:50', 'unique:etudiants,matricule'],
            'annee_promotion' => ['required_if:role,etudiant', 'nullable', 'integer', 'min:2000', 'max:' . date('Y')],
            'grade'           => ['nullable', 'string', 'max:100'],
            'specialite'      => ['nullable', 'string', 'max:150'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required'              => 'Le nom est obligatoire.',
            'nom.max'                   => 'Le nom ne peut pas dépasser 100 caractères.',
            'prenom.required'           => 'Le prénom est obligatoire.',
            'prenom.max'                => 'Le prénom ne peut pas dépasser 100 caractères.',
            'email.required'            => 'L\'adresse e-mail est obligatoire.',
            'email.email'               => 'L\'adresse e-mail n\'est pas valide.',
            'email.unique'              => 'Cette adresse e-mail est déjà utilisée.',
            'password.required'         => 'Le mot de passe est obligatoire.',
            'password.confirmed'        => 'La confirmation du mot de passe ne correspond pas.',
            'password.min'              => 'Le mot de passe doit contenir au moins 8 caractères.',
            'role.required'             => 'Veuillez sélectionner un rôle.',
            'role.in'                   => 'Le rôle sélectionné est invalide.',
            'filiere_id.required_if'    => 'La filière est obligatoire pour les étudiants.',
            'filiere_id.exists'         => 'La filière sélectionnée est invalide.',
            'matricule.required_if'     => 'Le matricule est obligatoire pour les étudiants.',
            'matricule.unique'          => 'Ce matricule est déjà utilisé.',
            'matricule.max'             => 'Le matricule ne peut pas dépasser 50 caractères.',
            'annee_promotion.required_if' => 'L\'année de promotion est obligatoire pour les étudiants.',
            'annee_promotion.integer'   => 'L\'année de promotion doit être un entier.',
            'annee_promotion.min'       => 'L\'année de promotion ne peut pas être antérieure à 2000.',
            'annee_promotion.max'       => 'L\'année de promotion ne peut pas être dans le futur.',
            'grade.max'                 => 'Le grade ne peut pas dépasser 100 caractères.',
            'specialite.max'            => 'La spécialité ne peut pas dépasser 150 caractères.',
        ];
    }
}
