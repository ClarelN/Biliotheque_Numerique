<?php

namespace App\Http\Controllers\Admin;

use App\Entrepot\Alimentation;
use App\Entrepot\Indicateurs;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Les statistiques sont lues dans l'entrepôt en étoile (tables dw_*),
 * alimenté chaque nuit et à la demande depuis cette page.
 */
class StatistiqueController extends Controller
{
    public function __construct(private readonly Indicateurs $indicateurs) {}

    public function index(): View
    {
        return view('admin.statistiques', [
            'alimenteLe'           => $this->indicateurs->derniereAlimentation(),
            'synthese'             => $this->indicateurs->synthese(),
            'depotsParMois'        => $this->indicateurs->depotsParMois(),
            'consultationsParMois' => $this->indicateurs->consultationsParMois(),
            'parFiliere'           => $this->indicateurs->parFiliere(),
            'parStatut'            => $this->indicateurs->parStatut(),
            'parProfil'            => $this->indicateurs->consultationsParProfil(),
            'plusConsultes'        => $this->indicateurs->plusConsultes(),
        ]);
    }

    public function data(): JsonResponse
    {
        return response()->json([
            'alimente_le'            => $this->indicateurs->derniereAlimentation()?->toIso8601String(),
            'synthese'               => $this->indicateurs->synthese(),
            'depots_par_mois'        => $this->indicateurs->depotsParMois(),
            'consultations_par_mois' => $this->indicateurs->consultationsParMois(),
            'par_filiere'            => $this->indicateurs->parFiliere(),
            'par_statut'             => $this->indicateurs->parStatut(),
            'plus_consultes'         => $this->indicateurs->plusConsultes(),
        ]);
    }

    public function actualiser(Alimentation $alimentation): RedirectResponse
    {
        $rapport = $alimentation->executer();

        return back()->with('success', sprintf(
            'Statistiques actualisées : %d dépôt(s) et %d ligne(s) de consultations chargés.',
            $rapport->lignesDepots,
            $rapport->lignesConsultations,
        ));
    }
}
