<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Memoire;

class DashboardController extends Controller
{
    public function index()
    {
        $etudiant = auth()->user()->etudiant;

        if (!$etudiant) {
            abort(403, 'Profil étudiant introuvable.');
        }

        $stats = [
            'total'      => $etudiant->memoires()->count(),
            'en_attente' => $etudiant->memoires()->where('statut', 'en_attente')->count(),
            'pre_valide' => $etudiant->memoires()->where('statut', 'pre_valide')->count(),
            'publie'     => $etudiant->memoires()->where('statut', 'publie')->count(),
            'rejete'     => $etudiant->memoires()->where('statut', 'rejete')->count(),
        ];

        $derniersMemoires = $etudiant->memoires()
            ->with(['filiere', 'validation', 'conformiteRapport'])
            ->latest()
            ->take(5)
            ->get();

        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->take(5)
            ->get();

        return view('etudiant.dashboard', compact('stats', 'derniersMemoires', 'notifications', 'etudiant'));
    }
}
