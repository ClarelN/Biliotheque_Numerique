<?php

namespace App\Http\Controllers\Enseignant;

use App\Http\Controllers\Controller;
use App\Models\Memoire;

class DashboardController extends Controller
{
    public function index()
    {
        $enseignant = auth()->user()->enseignant;

        $stats = [
            'total_encadres' => $enseignant->memoires()->count(),
            'en_attente'     => $enseignant->memoires()->where('statut', Memoire::STATUT_EN_ATTENTE)->count(),
            'publies'        => $enseignant->memoires()->where('statut', Memoire::STATUT_PUBLIE)->count(),
            'jury'           => $enseignant->memoiresJury()->count(),
        ];

        $derniersMemoires = $enseignant->memoires()
            ->with(['etudiant.user', 'filiere', 'validation'])
            ->latest()
            ->limit(5)
            ->get();

        $notifications = auth()->user()->unreadNotifications()->limit(5)->get();

        return view('enseignant.dashboard', compact('stats', 'derniersMemoires', 'notifications'));
    }
}
