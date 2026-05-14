<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUtilisateurRequest;
use App\Models\Enseignant;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UtilisateurController extends Controller
{
    public function index()
    {
        $query = User::with(['etudiant.filiere', 'enseignant']);

        if (request()->filled('role')) {
            $query->where('role', request('role'));
        }

        $utilisateurs = $query->latest()->paginate(20);

        return view('admin.utilisateurs.index', compact('utilisateurs'));
    }

    public function create()
    {
        $filieres = Filiere::orderBy('nom')->get();

        return view('admin.utilisateurs.create', compact('filieres'));
    }

    public function store(StoreUtilisateurRequest $request)
    {
        DB::transaction(function () use ($request) {
            $user = User::create([
                'nom'               => $request->nom,
                'prenom'            => $request->prenom,
                'email'             => $request->email,
                'password'          => Hash::make($request->password),
                'role'              => $request->role,
                'email_verified_at' => now(),
            ]);

            if ($user->isEnseignant()) {
                Enseignant::create([
                    'user_id'    => $user->id,
                    'grade'      => $request->grade,
                    'specialite' => $request->specialite,
                ]);
            } elseif ($user->isEtudiant()) {
                Etudiant::create([
                    'user_id'         => $user->id,
                    'filiere_id'      => $request->filiere_id,
                    'matricule'       => $request->matricule,
                    'annee_promotion' => $request->annee_promotion ?? date('Y'),
                ]);
            }
        });

        return redirect()->route('admin.utilisateurs')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function show(User $user)
    {
        $user->load(['etudiant.filiere', 'enseignant']);
        $utilisateur = $user;

        return view('admin.utilisateurs.show', compact('utilisateur'));
    }

    public function toggleActif(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $user->update([
            'email_verified_at' => $user->email_verified_at ? null : now(),
        ]);

        $statut = $user->email_verified_at ? 'activé' : 'désactivé';

        return back()->with('success', "Compte {$statut} avec succès.");
    }
}
