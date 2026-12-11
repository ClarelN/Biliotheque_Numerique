<?php

namespace App\Entrepot;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Requêtes d'analyse sur l'entrepôt : chaque indicateur est une jointure
 * d'une table de faits avec ses dimensions, sans fonction de date propre
 * au moteur SQL (le calendrier est porté par dw_dim_temps).
 */
class Indicateurs
{
    public function derniereAlimentation(): ?CarbonImmutable
    {
        $fin = DB::table('dw_alimentations')->max('fin');

        return $fin ? CarbonImmutable::parse($fin) : null;
    }

    public function synthese(): array
    {
        $depots = DB::table('dw_fait_depots')
            ->selectRaw('count(*) as deposes, sum(case when est_publie then 1 else 0 end) as publies, sum(case when est_rejete then 1 else 0 end) as rejetes, avg(delai_decision_jours) as delai')
            ->first();

        $decides = (int) $depots->publies + (int) $depots->rejetes;

        return [
            'deposes'           => (int) $depots->deposes,
            'publies'           => (int) $depots->publies,
            'taux_publication'  => $decides ? round($depots->publies / $decides * 100) : null,
            'delai_moyen_jours' => $depots->delai !== null ? round((float) $depots->delai, 1) : null,
            'consultations'     => (int) DB::table('dw_fait_consultations')
                ->join('dw_dim_temps as t', 't.date_cle', '=', 'dw_fait_consultations.date_cle')
                ->where('t.date', '>=', $this->debutFenetre()->toDateString())
                ->sum('nb_consultations'),
        ];
    }

    /** Dépôts des douze derniers mois, mois sans dépôt compris. */
    public function depotsParMois(): Collection
    {
        $valeurs = DB::table('dw_fait_depots as f')
            ->join('dw_dim_temps as t', 't.date_cle', '=', 'f.date_depot_cle')
            ->where('t.date', '>=', $this->debutFenetre()->toDateString())
            ->groupBy('t.annee', 't.mois')
            ->selectRaw('t.annee, t.mois, count(*) as total')
            ->get()
            ->keyBy(fn ($l) => $l->annee * 100 + $l->mois);

        return $this->moisDeLaFenetre()->map(fn (CarbonImmutable $mois) => [
            'label' => $mois->translatedFormat('M Y'),
            'count' => (int) ($valeurs[$mois->year * 100 + $mois->month]->total ?? 0),
        ]);
    }

    /** Consultations mensuelles, une série par type. */
    public function consultationsParMois(): array
    {
        $valeurs = DB::table('dw_fait_consultations as f')
            ->join('dw_dim_temps as t', 't.date_cle', '=', 'f.date_cle')
            ->where('t.date', '>=', $this->debutFenetre()->toDateString())
            ->groupBy('t.annee', 't.mois', 'f.type')
            ->selectRaw('t.annee, t.mois, f.type, sum(f.nb_consultations) as total')
            ->get()
            ->groupBy('type')
            ->map(fn (Collection $lignes) => $lignes->keyBy(fn ($l) => $l->annee * 100 + $l->mois));

        $mois = $this->moisDeLaFenetre();
        $serie = fn (string $type) => $mois->map(
            fn (CarbonImmutable $m) => (int) ($valeurs[$type][$m->year * 100 + $m->month]->total ?? 0)
        )->all();

        return [
            'labels' => $mois->map(fn (CarbonImmutable $m) => $m->translatedFormat('M Y'))->all(),
            'series' => [
                ['label' => 'Lectures en ligne', 'data' => $serie('lecture')],
                ['label' => 'Téléchargements', 'data' => $serie('telechargement')],
            ],
        ];
    }

    /** Dépôts, publications et délai par filière, toutes périodes. */
    public function parFiliere(): Collection
    {
        return DB::table('dw_dim_filiere as d')
            ->leftJoin('dw_fait_depots as f', 'f.filiere_cle', '=', 'd.filiere_cle')
            ->groupBy('d.filiere_cle', 'd.nom', 'd.sigle')
            ->selectRaw('d.nom, d.sigle, count(f.memoire_cle) as deposes, coalesce(sum(case when f.est_publie then 1 else 0 end), 0) as publies, avg(f.delai_decision_jours) as delai')
            ->orderByDesc('deposes')
            ->orderBy('d.nom')
            ->get();
    }

    public function parStatut(): Collection
    {
        return DB::table('dw_dim_statut as s')
            ->leftJoin('dw_fait_depots as f', 'f.statut_cle', '=', 's.statut_cle')
            ->groupBy('s.statut_cle', 's.libelle', 's.ordre')
            ->orderBy('s.ordre')
            ->selectRaw('s.libelle as label, count(f.memoire_cle) as count')
            ->get();
    }

    public function plusConsultes(int $limite = 10): Collection
    {
        return DB::table('dw_fait_consultations as f')
            ->join('dw_dim_memoire as m', 'm.memoire_cle', '=', 'f.memoire_cle')
            ->groupBy('m.memoire_cle', 'm.memoire_id', 'm.cote', 'm.titre')
            ->selectRaw("m.memoire_id, m.cote, m.titre, sum(case when f.type = 'lecture' then f.nb_consultations else 0 end) as lectures, sum(case when f.type = 'telechargement' then f.nb_consultations else 0 end) as telechargements, sum(f.nb_consultations) as total")
            ->orderByDesc('total')
            ->limit($limite)
            ->get();
    }

    public function consultationsParProfil(): Collection
    {
        return DB::table('dw_dim_profil as p')
            ->leftJoin('dw_fait_consultations as f', 'f.profil_cle', '=', 'p.profil_cle')
            ->groupBy('p.profil_cle', 'p.libelle')
            ->selectRaw('p.libelle as label, coalesce(sum(f.nb_consultations), 0) as count')
            ->orderByDesc('count')
            ->get();
    }

    private function debutFenetre(): CarbonImmutable
    {
        return CarbonImmutable::now()->startOfMonth()->subMonths(11);
    }

    /** @return Collection<int, CarbonImmutable> */
    private function moisDeLaFenetre(): Collection
    {
        return collect(range(0, 11))->map(fn (int $i) => $this->debutFenetre()->addMonths($i));
    }
}
