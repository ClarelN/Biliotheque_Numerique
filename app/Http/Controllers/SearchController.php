<?php

namespace App\Http\Controllers;

use App\Helpers\PdfAccessHelper;
use App\Models\Enseignant;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\MotCle;
use App\Services\ExportBibliographiqueService;
use App\Services\PdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'query'         => 'nullable|string|max:200',
            'filiere_id'    => 'nullable|integer',
            'annee'         => 'nullable|integer',
            'enseignant_id' => 'nullable|integer',
            'langue'        => 'nullable|string|max:50',
            'mot_cle'       => 'nullable|string|max:100',
        ]);

        $user    = auth()->user();
        $query   = trim((string) $request->get('query')) ?: null;
        $builder = Memoire::with(['etudiant.user', 'encadreur.user', 'filiere', 'motsCles'])
            ->publie()
            ->visiblePar($user);

        if ($query) {
            $ids     = Memoire::search($query)->keys();
            $builder = $builder->whereIn('id', $ids);
        }

        if ($request->filled('filiere_id')) {
            $builder->deFiliere($request->integer('filiere_id'));
        }
        if ($request->filled('annee')) {
            $builder->deAnnee($request->integer('annee'));
        }
        if ($request->filled('enseignant_id')) {
            $builder->where('enseignant_id', $request->enseignant_id);
        }
        if ($request->filled('langue')) {
            $builder->where('langue', $request->langue);
        }
        if ($request->filled('mot_cle')) {
            $builder->whereHas('motsCles', fn ($q) => $q->where('libelle', $request->mot_cle));
        }

        $memoires   = $builder->paginate(12)->withQueryString();
        $filieres   = Filiere::orderBy('nom')->get();
        $enseignants = Enseignant::with('user')
            ->whereHas('memoires', fn ($q) => $q->publie())
            ->get()
            ->sortBy(fn (Enseignant $e) => $e->user->nom);
        $annees     = Memoire::publie()->distinct()->orderByDesc('annee')->pluck('annee');
        $langues    = Memoire::publie()->distinct()->orderBy('langue')->pluck('langue');
        $motsCles   = MotCle::orderBy('libelle')->get();

        return view('search.index', compact(
            'memoires', 'filieres', 'enseignants', 'annees', 'langues', 'motsCles', 'query'
        ));
    }

    public function show(Memoire $memoire)
    {
        $user = auth()->user();

        if ($memoire->statut !== Memoire::STATUT_PUBLIE) {
            abort(404);
        }

        PdfAccessHelper::verifier($memoire, $user);

        $memoire->load([
            'etudiant.user', 'encadreur.user', 'filiere',
            'motsCles', 'versions', 'validation', 'jury.user',
        ]);

        $similaires = Memoire::with(['etudiant.user', 'filiere'])
            ->publie()
            ->visiblePar($user)
            ->where('id', '!=', $memoire->id)
            ->where(function ($q) use ($memoire) {
                $q->where('filiere_id', $memoire->filiere_id)
                    ->orWhereHas('motsCles', fn ($mc) => $mc->whereIn('id', $memoire->motsCles->pluck('id')));
            })
            ->limit(4)
            ->get();

        return view('search.show', compact('memoire', 'similaires'));
    }

    public function telecharger(Memoire $memoire, PdfService $pdfService)
    {
        $this->verifierAccesTelecharger($memoire);

        return $pdfService->telecharger(
            $memoire->fichier_pdf,
            Str::slug($memoire->titre) . '.pdf'
        );
    }

    public function exporter(Memoire $memoire, string $format, ExportBibliographiqueService $service)
    {
        $this->verifierAccesTelecharger($memoire);
        $memoire->load(['etudiant.user', 'filiere']);

        $contenu = match ($format) {
            'bibtex' => $service->exporterBibTeX($memoire),
            default  => $service->exporterAPA($memoire),
        };

        return $service->telecharger($contenu, $format, $memoire->titre);
    }

    public function stream(Memoire $memoire): Response
    {
        PdfAccessHelper::verifier($memoire, auth()->user());

        if (!Storage::disk('memoires')->exists($memoire->fichier_pdf)) {
            abort(404, 'Fichier PDF introuvable.');
        }

        $chemin = Storage::disk('memoires')->path($memoire->fichier_pdf);

        return response()->file($chemin, [
            'Content-Type'           => 'application/pdf',
            'Content-Disposition'    => 'inline; filename="' . Str::slug($memoire->titre) . '.pdf"',
            'Cache-Control'          => 'private, no-cache, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function lire(Memoire $memoire): View
    {
        PdfAccessHelper::verifier($memoire, auth()->user());

        $memoire->load(['etudiant.user', 'encadreur.user', 'filiere', 'motsCles']);

        $streamUrl = route('search.stream', $memoire);

        return view('memoires.lire', compact('memoire', 'streamUrl'));
    }

    /**
     * Téléchargement et export suivent les mêmes règles que la lecture en
     * ligne (auteur, encadreur, jury, administration), avec en plus
     * l'obligation d'être connecté.
     */
    private function verifierAccesTelecharger(Memoire $memoire): void
    {
        if (!auth()->check()) {
            abort(401);
        }

        PdfAccessHelper::verifier($memoire, auth()->user());
    }
}
