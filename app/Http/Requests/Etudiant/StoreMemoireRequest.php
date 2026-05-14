<?php

namespace App\Http\Requests\Etudiant;

use Illuminate\Foundation\Http\FormRequest;

class StoreMemoireRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isEtudiant();
    }

    public function rules(): array
    {
        return [
            'titre'        => ['required', 'string', 'max:255'],
            'resume'       => ['required', 'string', 'min:100', 'max:3000'],
            'annee'        => ['required', 'integer', 'min:2000', 'max:' . date('Y')],
            'langue'       => ['required', 'string', 'max:50'],
            'visibilite'   => ['required', 'in:public,prive,restreint'],
            'enseignant_id' => ['required', 'exists:enseignants,id'],
            'filiere_id'   => ['required', 'exists:filieres,id'],
            'mots_cles'    => ['required', 'array', 'min:2', 'max:10'],
            'mots_cles.*'  => ['required', 'string', 'max:100'],
            'fichier_pdf'  => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required'          => 'Le titre du mémoire est obligatoire.',
            'titre.max'               => 'Le titre ne doit pas dépasser 255 caractères.',
            'resume.required'         => 'Le résumé est obligatoire.',
            'resume.min'              => 'Le résumé doit contenir au moins 100 caractères.',
            'resume.max'              => 'Le résumé ne doit pas dépasser 3000 caractères.',
            'annee.required'          => 'L\'année est obligatoire.',
            'annee.integer'           => 'L\'année doit être un nombre entier.',
            'annee.min'               => 'L\'année doit être supérieure ou égale à 2000.',
            'annee.max'               => 'L\'année ne peut pas être dans le futur.',
            'langue.required'         => 'La langue est obligatoire.',
            'visibilite.required'     => 'La visibilité est obligatoire.',
            'visibilite.in'           => 'La visibilité doit être : public, privé ou restreint.',
            'enseignant_id.required'  => 'L\'encadreur est obligatoire.',
            'enseignant_id.exists'    => 'L\'encadreur sélectionné n\'existe pas.',
            'filiere_id.required'     => 'La filière est obligatoire.',
            'filiere_id.exists'       => 'La filière sélectionnée n\'existe pas.',
            'mots_cles.required'      => 'Au moins 2 mots-clés sont requis.',
            'mots_cles.min'           => 'Vous devez saisir au moins 2 mots-clés.',
            'mots_cles.max'           => 'Vous ne pouvez pas saisir plus de 10 mots-clés.',
            'mots_cles.*.required'    => 'Chaque mot-clé est obligatoire.',
            'mots_cles.*.max'         => 'Chaque mot-clé ne doit pas dépasser 100 caractères.',
            'fichier_pdf.required'    => 'Le fichier PDF est obligatoire.',
            'fichier_pdf.file'        => 'Le fichier envoyé n\'est pas valide.',
            'fichier_pdf.mimes'       => 'Le fichier doit être au format PDF.',
            'fichier_pdf.max'         => 'Le fichier PDF ne doit pas dépasser 20 Mo.',
        ];
    }
}
