<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConformiteRapport;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\Validation;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class StatistiqueController extends Controller
{
    public function index()
    {
        $stats = [
            'total'       => Memoire::count(),
            'publies'     => Memoire::where('statut', Memoire::STATUT_PUBLIE)->count(),
            'etudiants'   => Etudiant::count(),
            'enseignants' => \App\Models\User::where('role', 'enseignant')->count(),
        ];

        return view('admin.statistiques', compact('stats'));
    }

    public function data()
    {
        $depots = [];
        for ($i = 11; $i >= 0; $i--) {
            $mois   = Carbon::now()->subMonths($i);
            $depots[] = [
                'label' => $mois->translatedFormat('M Y'),
                'count' => Memoire::whereYear('date_depot', $mois->year)
                    ->whereMonth('date_depot', $mois->month)
                    ->count(),
            ];
        }

        $parFiliere = Filiere::withCount('memoires')
            ->orderByDesc('memoires_count')
            ->get()
            ->map(fn ($f) => ['nom' => $f->nom, 'count' => $f->memoires_count]);

        $decisions = [
            'approuves'     => Validation::where('decision', 'approuve')->count(),
            'rejetes_admin' => Validation::where('decision', 'rejete')->count(),
            'rejetes_auto'  => ConformiteRapport::where('decision_auto', 'rejete')->count(),
            'pre_valides'   => ConformiteRapport::where('decision_auto', 'pre_valide')->count(),
        ];

        $topConsultes = Memoire::publie()
            ->with(['etudiant.user', 'filiere'])
            ->latest()
            ->limit(10)
            ->get()
            ->map(fn ($m) => ['titre' => $m->titre, 'filiere' => $m->filiere->nom]);

        $parPromotion = Etudiant::select('annee_promotion', DB::raw('count(*) as total'))
            ->groupBy('annee_promotion')
            ->orderBy('annee_promotion')
            ->get();

        $scoresConformite = [
            'insuffisant'  => ConformiteRapport::where('score_total', '<', 50)->count(),
            'moyen'        => ConformiteRapport::whereBetween('score_total', [50, 79])->count(),
            'bon'          => ConformiteRapport::where('score_total', '>=', 80)->count(),
        ];

        return response()->json([
            'depots_par_mois'      => $depots,
            'par_filiere'          => $parFiliere,
            'decisions'            => $decisions,
            'top_consultes'        => $topConsultes,
            'etudiants_par_promotion' => $parPromotion,
            'scores_conformite'    => $scoresConformite,
        ]);
    }
}
