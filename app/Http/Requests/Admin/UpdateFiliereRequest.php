<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFiliereRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdministrateur();
    }

    public function rules(): array
    {
        $filiereId = $this->route('filiere')?->id;

        return [
            'nom'         => ['required', 'string', 'max:100', 'unique:filieres,nom,' . $filiereId],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom de la filière est obligatoire.',
            'nom.unique'   => 'Cette filière existe déjà.',
        ];
    }
}
