<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConformiteRapport;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\MotCle;
use App\Models\User;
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
            'enseignants' => User::where('role', 'enseignant')->count(),
        ];

        $libellesStatut = [
            Memoire::STATUT_EN_ATTENTE => 'En attente',
            Memoire::STATUT_PRE_VALIDE => 'Pré-validés',
            Memoire::STATUT_VALIDE     => 'Validés',
            Memoire::STATUT_PUBLIE     => 'Publiés',
            Memoire::STATUT_REJETE     => 'Rejetés',
        ];
        $comptes = Memoire::select('statut', DB::raw('count(*) as total'))->groupBy('statut')->pluck('total', 'statut');
        $parStatut = collect($libellesStatut)
            ->map(fn (string $libelle, string $statut) => ['label' => $libelle, 'count' => (int) ($comptes[$statut] ?? 0)])
            ->values();

        $topMotsCles = MotCle::withCount('memoires')
            ->orderByDesc('memoires_count')
            ->limit(10)
            ->get()
            ->filter(fn (MotCle $motCle) => $motCle->memoires_count > 0);

        return view('admin.statistiques', [
            'stats'         => $stats,
            'depotsParMois' => $this->depotsParMois(),
            'parFiliere'    => $this->parFiliere(),
            'parStatut'     => $parStatut,
            'topMotsCles'   => $topMotsCles,
        ]);
    }

    public function data()
    {
        $depots = $this->depotsParMois();
        $parFiliere = $this->parFiliere();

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

    /**
     * Dépôts des douze derniers mois, mois courant inclus, en une requête.
     */
    private function depotsParMois(): array
    {
        $debut = Carbon::now()->startOfMonth()->subMonths(11);
        $parMois = Memoire::where('date_depot', '>=', $debut)
            ->pluck('date_depot')
            ->countBy(fn ($date) => Carbon::parse($date)->format('Y-m'));

        return collect(range(0, 11))
            ->map(function (int $decalage) use ($debut, $parMois) {
                $mois = $debut->copy()->addMonths($decalage);

                return [
                    'label' => $mois->translatedFormat('M Y'),
                    'count' => $parMois[$mois->format('Y-m')] ?? 0,
                ];
            })
            ->all();
    }

    private function parFiliere()
    {
        return Filiere::withCount('memoires')
            ->orderByDesc('memoires_count')
            ->get()
            ->map(fn ($f) => ['label' => $f->nom, 'count' => $f->memoires_count])
            ->values();
    }
}
