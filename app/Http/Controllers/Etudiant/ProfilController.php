<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Etudiant\UpdateProfilRequest;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function show()
    {
        $user     = auth()->user();
        $etudiant = $user->etudiant->load('filiere');

        return view('etudiant.profil', compact('user', 'etudiant'));
    }

    public function update(UpdateProfilRequest $request)
    {
        $user = auth()->user();
        $data = $request->only('nom', 'prenom', 'email');

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Profil mis à jour avec succès.');
    }
}
