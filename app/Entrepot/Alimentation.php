<?php

namespace App\Entrepot;

use App\Models\Memoire;
use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;

/**
 * Chargement de l'entrepôt en étoile depuis la base applicative.
 *
 * Rechargement complet et idempotent : on vide puis on reconstruit, dans
 * une transaction, de sorte que la page Statistiques ne lit jamais un état
 * intermédiaire. Les volumes d'une bibliothèque de mémoires (quelques
 * milliers de lignes) ne justifient pas un chargement incrémental.
 */
class Alimentation
{
    private const STATUTS = [
        Memoire::STATUT_EN_ATTENTE => ['En attente', 1],
        Memoire::STATUT_PRE_VALIDE => ['Pré-validé', 2],
        Memoire::STATUT_VALIDE     => ['Validé', 3],
        Memoire::STATUT_PUBLIE     => ['Publié', 4],
        Memoire::STATUT_REJETE     => ['Rejeté', 5],
    ];

    private const PROFILS = [
        'visiteur'       => 'Visiteur anonyme',
        'etudiant'       => 'Étudiant',
        'enseignant'     => 'Enseignant',
        'administrateur' => 'Administration',
    ];

    /** Tables vidées dans cet ordre (faits avant dimensions). */
    private const TABLES = [
        'dw_fait_consultations', 'dw_fait_depots', 'dw_dim_memoire', 'dw_dim_enseignant',
        'dw_dim_filiere', 'dw_dim_statut', 'dw_dim_profil', 'dw_dim_temps',
    ];

    public function executer(): Rapport
    {
        $debut = now();

        [$depots, $consultations] = DB::transaction(function () {
            foreach (self::TABLES as $table) {
                DB::table($table)->delete();
            }

            $this->chargerTemps();
            $this->chargerReferentiels();
            $this->chargerMemoiresEtEnseignants();

            return [$this->chargerFaitDepots(), $this->chargerFaitConsultations()];
        });

        DB::table('dw_alimentations')->insert([
            'debut'                => $debut,
            'fin'                  => now(),
            'lignes_depots'        => $depots,
            'lignes_consultations' => $consultations,
        ]);

        return new Rapport($depots, $consultations, $debut->diffInMilliseconds(now()));
    }

    public static function cle(?\DateTimeInterface $date): ?int
    {
        return $date ? (int) $date->format('Ymd') : null;
    }

    /**
     * Calendrier continu du premier événement connu jusqu'à la fin de
     * l'année en cours : les mois sans dépôt apparaissent aussi.
     */
    private function chargerTemps(): void
    {
        $premieres = array_filter([
            DB::table('memoires')->min('date_depot'),
            DB::table('consultations')->min('created_at'),
        ]);
        $depuis = CarbonImmutable::parse($premieres ? min($premieres) : now())->startOfYear();
        $jusqua = CarbonImmutable::now()->endOfYear();

        $lignes = [];
        foreach (CarbonPeriod::create($depuis, $jusqua) as $jour) {
            $rentree = $jour->month >= 9 ? $jour->year : $jour->year - 1;
            $lignes[] = [
                'date_cle'            => self::cle($jour),
                'date'                => $jour->toDateString(),
                'jour'                => $jour->day,
                'jour_semaine'        => $jour->dayOfWeekIso,
                'mois'                => $jour->month,
                'libelle_mois'        => $jour->locale('fr')->translatedFormat('F'),
                'trimestre'           => $jour->quarter,
                'annee'               => $jour->year,
                'annee_universitaire' => $rentree . '-' . ($rentree + 1),
            ];
        }

        foreach (array_chunk($lignes, 500) as $paquet) {
            DB::table('dw_dim_temps')->insert($paquet);
        }
    }

    private function chargerReferentiels(): void
    {
        DB::table('dw_dim_statut')->insert(array_map(
            fn (string $code, array $valeurs) => ['code' => $code, 'libelle' => $valeurs[0], 'ordre' => $valeurs[1]],
            array_keys(self::STATUTS),
            self::STATUTS,
        ));

        DB::table('dw_dim_profil')->insert(array_map(
            fn (string $code, string $libelle) => ['code' => $code, 'libelle' => $libelle],
            array_keys(self::PROFILS),
            self::PROFILS,
        ));

        DB::table('dw_dim_filiere')->insert(
            \App\Models\Filiere::orderBy('id')->get()
                ->map(fn ($f) => ['filiere_id' => $f->id, 'nom' => $f->nom, 'sigle' => $f->sigle])
                ->all()
        );
    }

    private function chargerMemoiresEtEnseignants(): void
    {
        $enseignants = DB::table('enseignants')
            ->join('users', 'users.id', '=', 'enseignants.user_id')
            ->orderBy('enseignants.id')
            ->get(['enseignants.id', 'enseignants.grade', 'users.prenom', 'users.nom']);

        foreach ($enseignants->chunk(500) as $paquet) {
            DB::table('dw_dim_enseignant')->insert($paquet->map(fn ($e) => [
                'enseignant_id' => $e->id,
                'nom_complet'   => "{$e->prenom} {$e->nom}",
                'grade'         => $e->grade,
            ])->all());
        }

        Memoire::with('filiere')->orderBy('id')->chunk(500, function ($memoires) {
            DB::table('dw_dim_memoire')->insert($memoires->map(fn (Memoire $m) => [
                'memoire_id'       => $m->id,
                'cote'             => $m->cote,
                'titre'            => $m->titre,
                'annee_soutenance' => $m->annee,
                'langue'           => $m->langue,
                'visibilite'       => $m->visibilite,
            ])->all());
        });
    }

    private function chargerFaitDepots(): int
    {
        $cles = $this->tablesDeCorrespondance();
        $versions = DB::table('versions')->select('memoire_id', DB::raw('count(*) as total'))
            ->groupBy('memoire_id')->pluck('total', 'memoire_id');
        $scores = DB::table('conformite_rapports')->pluck('score_total', 'memoire_id');

        $total = 0;
        Memoire::orderBy('id')->chunk(500, function ($memoires) use ($cles, $versions, $scores, &$total) {
            $lignes = $memoires->map(function (Memoire $m) use ($cles, $versions, $scores) {
                $decision = in_array($m->statut, [Memoire::STATUT_PUBLIE, Memoire::STATUT_REJETE], true)
                    ? $m->date_validation
                    : null;

                return [
                    'memoire_cle'          => $cles['memoire'][$m->id],
                    'filiere_cle'          => $cles['filiere'][$m->filiere_id],
                    'encadreur_cle'        => $cles['enseignant'][$m->enseignant_id],
                    'statut_cle'           => $cles['statut'][$m->statut],
                    'date_depot_cle'       => self::cle($m->date_depot),
                    'date_decision_cle'    => self::cle($decision),
                    'nb_versions'          => (int) ($versions[$m->id] ?? 1),
                    'score_conformite'     => isset($scores[$m->id]) ? (int) round($scores[$m->id]) : null,
                    'delai_decision_jours' => $decision ? (int) $m->date_depot->diffInDays($decision) : null,
                    'est_publie'           => $m->statut === Memoire::STATUT_PUBLIE,
                    'est_rejete'           => $m->statut === Memoire::STATUT_REJETE,
                ];
            });

            DB::table('dw_fait_depots')->insert($lignes->all());
            $total += $lignes->count();
        });

        return $total;
    }

    private function chargerFaitConsultations(): int
    {
        $cles = $this->tablesDeCorrespondance();
        $filiereDuMemoire = DB::table('memoires')->pluck('filiere_id', 'id');

        // DATE() existe sous MySQL comme sous SQLite.
        $agregats = DB::table('consultations')
            ->selectRaw('DATE(created_at) as jour, memoire_id, profil, type, count(*) as total')
            ->groupByRaw('DATE(created_at), memoire_id, profil, type')
            ->get();

        foreach ($agregats->chunk(500) as $paquet) {
            DB::table('dw_fait_consultations')->insert($paquet->map(fn ($a) => [
                'date_cle'         => (int) str_replace('-', '', substr($a->jour, 0, 10)),
                'memoire_cle'      => $cles['memoire'][$a->memoire_id],
                'filiere_cle'      => $cles['filiere'][$filiereDuMemoire[$a->memoire_id]],
                'profil_cle'       => $cles['profil'][$a->profil] ?? $cles['profil']['visiteur'],
                'type'             => $a->type,
                'nb_consultations' => $a->total,
            ])->all());
        }

        return $agregats->count();
    }

    /** Clés naturelles → clés de substitution, par dimension. */
    private function tablesDeCorrespondance(): array
    {
        return [
            'memoire'    => DB::table('dw_dim_memoire')->pluck('memoire_cle', 'memoire_id'),
            'filiere'    => DB::table('dw_dim_filiere')->pluck('filiere_cle', 'filiere_id'),
            'enseignant' => DB::table('dw_dim_enseignant')->pluck('enseignant_cle', 'enseignant_id'),
            'statut'     => DB::table('dw_dim_statut')->pluck('statut_cle', 'code'),
            'profil'     => DB::table('dw_dim_profil')->pluck('profil_cle', 'code'),
        ];
    }
}
