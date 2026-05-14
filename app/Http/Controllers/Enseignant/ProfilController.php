<?php

namespace App\Http\Controllers\Enseignant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Enseignant\UpdateProfilRequest;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function show()
    {
        $user       = auth()->user();
        $enseignant = $user->enseignant;

        return view('enseignant.profil', compact('user', 'enseignant'));
    }

    public function update(UpdateProfilRequest $request)
    {
        $user       = auth()->user();
        $enseignant = $user->enseignant;

        $dataUser = $request->only('nom', 'prenom', 'email');
        if ($request->filled('password')) {
            $dataUser['password'] = Hash::make($request->password);
        }
        $user->update($dataUser);

        $enseignant->update($request->only('grade', 'specialite'));

        return back()->with('success', 'Profil mis à jour avec succès.');
    }
}
