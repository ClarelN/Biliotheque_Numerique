<?php

namespace App\Http\Controllers\Enseignant;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Memoire;
use App\Services\PdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MemoireController extends Controller
{
    public function index(Request $request)
    {
        $enseignant = auth()->user()->enseignant;
        $query      = $enseignant->memoires()->with(['etudiant.user', 'filiere', 'validation']);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('annee')) {
            $query->deAnnee($request->annee);
        }

        $memoires = $query->latest()->paginate(15);

        return view('enseignant.memoires.encadres', compact('memoires'));
    }

    public function jury(Request $request)
    {
        $enseignant = auth()->user()->enseignant;

        $memoires = $enseignant->memoiresJury()
            ->with(['etudiant.user', 'filiere'])
            ->paginate(15);

        return view('enseignant.memoires.jury', compact('memoires'));
    }

    public function show(Memoire $memoire)
    {
        $enseignant  = auth()->user()->enseignant;
        $estEncadreur = $memoire->enseignant_id === $enseignant->id;
        $estJury      = $enseignant->memoiresJury()->where('memoire_id', $memoire->id)->exists();

        if (!$estEncadreur && !$estJury) {
            abort(403);
        }

        $memoire->load([
            'etudiant.user', 'encadreur.user', 'filiere',
            'motsCles', 'versions', 'validation', 'conformiteRapport', 'jury.user',
        ]);

        return view('enseignant.memoires.show', compact('memoire'));
    }

    public function lire(Memoire $memoire): View
    {
        $enseignant = auth()->user()->enseignant;
        $aAcces     = $memoire->enseignant_id === $enseignant->id
            || $memoire->jury()->where('enseignant_id', $enseignant->id)->exists();

        if (!$aAcces) {
            abort(403);
        }

        $memoire->load(['etudiant.user', 'encadreur.user', 'filiere', 'motsCles']);
        $streamUrl = route('search.stream', $memoire);

        Consultation::noter($memoire, Consultation::LECTURE, auth()->user());

        return view('memoires.lire', compact('memoire', 'streamUrl'));
    }

    public function telecharger(Memoire $memoire, PdfService $pdfService)
    {
        $enseignant  = auth()->user()->enseignant;
        $estEncadreur = $memoire->enseignant_id === $enseignant->id;
        $estJury      = $enseignant->memoiresJury()->where('memoire_id', $memoire->id)->exists();

        if (!$estEncadreur && !$estJury) {
            abort(403);
        }

        Consultation::noter($memoire, Consultation::TELECHARGEMENT, auth()->user());

        return $pdfService->telecharger(
            $memoire->fichier_pdf,
            Str::slug($memoire->titre) . '.pdf'
        );
    }
}
