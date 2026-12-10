<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMemoires    = Memoire::count();
        $enAttente        = Memoire::where('statut', Memoire::STATUT_EN_ATTENTE)->count();
        $preValides       = Memoire::where('statut', Memoire::STATUT_PRE_VALIDE)->count();
        $publies          = Memoire::where('statut', Memoire::STATUT_PUBLIE)->count();
        $rejetes          = Memoire::where('statut', Memoire::STATUT_REJETE)->count();
        $totalUtilisateurs = User::count();

        $stats = [
            'total_memoires'    => $totalMemoires,
            'en_attente'        => $enAttente,
            'pre_valides'       => $preValides,
            'publies'           => $publies,
            'rejetes'           => $rejetes,
            'total_utilisateurs' => $totalUtilisateurs,
        ];

        $stats['a_decider'] = $enAttente + $preValides;

        $memoiresEnAttente = Memoire::aDecider()
            ->with(['etudiant.user', 'filiere', 'encadreur.user', 'conformiteRapport'])
            ->orderBy('date_depot')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'memoiresEnAttente'));
    }
}
