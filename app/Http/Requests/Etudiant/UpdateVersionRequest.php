<?php

namespace App\Http\Requests\Etudiant;

use App\Models\Memoire;
use Illuminate\Foundation\Http\FormRequest;

class UpdateVersionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $memoire = $this->route('memoire');

        if (!$memoire instanceof Memoire) {
            return false;
        }

        return auth()->check()
            && auth()->user()->isEtudiant()
            && $memoire->etudiant->user_id === auth()->id();
    }

    public function rules(): array
    {
        return [
            'commentaire' => ['required', 'string', 'max:500'],
            'fichier_pdf' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ];
    }

    public function messages(): array
    {
        return [
            'commentaire.required' => 'Le commentaire est obligatoire.',
            'commentaire.max'      => 'Le commentaire ne doit pas dépasser 500 caractères.',
            'fichier_pdf.required' => 'Le fichier PDF est obligatoire.',
            'fichier_pdf.mimes'    => 'Le fichier doit être au format PDF.',
            'fichier_pdf.max'      => 'Le fichier PDF ne doit pas dépasser 20 Mo.',
        ];
    }
}
