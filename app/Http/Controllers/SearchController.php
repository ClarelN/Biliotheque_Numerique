<?php

namespace App\Http\Controllers;

use App\Helpers\PdfAccessHelper;
use App\Models\Enseignant;
use App\Models\Filiere;
use App\Models\Consultation;
use App\Models\Memoire;
use App\Services\ExportBibliographiqueService;
use App\Services\PdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class SearchController extends Controller
{
    private const TRIS = ['pertinence', 'recents', 'consultes'];

    public function index(Request $request): View
    {
        $request->validate([
            'query'         => 'nullable|string|max:200',
            'filiere_id'    => 'nullable|integer',
            'annee'         => 'nullable|integer',
            'depuis'        => 'nullable|integer',
            'enseignant_id' => 'nullable|integer',
            'langue'        => 'nullable|string|max:50',
            'mot_cle'       => 'nullable|string|max:100',
            'tri'           => 'nullable|in:' . implode(',', self::TRIS),
        ]);

        $user  = auth()->user();
        $query = trim((string) $request->get('query')) ?: null;
        $filtres = array_filter($request->only(['filiere_id', 'annee', 'depuis', 'enseignant_id', 'langue', 'mot_cle']), fn ($v) => $v !== null && $v !== '');

        // Sans requête ni filtre : page d'accueil du catalogue.
        if (!$query && !$filtres && !$request->filled('tri')) {
            return view('search.accueil', [
                'recents'  => Memoire::with(['etudiant.user', 'filiere'])->publie()->visiblePar($user)
                    ->latest('date_validation')->limit(6)->get(),
                'filieres' => Filiere::withCount(['memoires' => fn ($q) => $q->publie()->visiblePar($user)])
                    ->orderByDesc('memoires_count')->orderBy('nom')->get(),
                'total'    => Memoire::publie()->visiblePar($user)->count(),
            ]);
        }

        $idsPertinence = $query ? Memoire::rechercher($query) : null;

        $base = fn () => Memoire::query()
            ->publie()
            ->visiblePar($user)
            ->when($idsPertinence !== null, fn ($q) => $q->whereIn('memoires.id', $idsPertinence));

        $appliquer = function ($builder, array $sauf = []) use ($filtres) {
            foreach (array_diff_key($filtres, array_flip($sauf)) as $cle => $valeur) {
                match ($cle) {
                    'filiere_id'    => $builder->where('memoires.filiere_id', (int) $valeur),
                    'annee'         => $builder->where('memoires.annee', (int) $valeur),
                    'depuis'        => $builder->where('memoires.annee', '>=', (int) $valeur),
                    'enseignant_id' => $builder->where('memoires.enseignant_id', (int) $valeur),
                    'langue'        => $builder->where('memoires.langue', $valeur),
                    'mot_cle'       => $builder->whereHas('motsCles', fn ($q) => $q->where('libelle', $valeur)),
                };
            }

            return $builder;
        };

        $tri = $request->get('tri', $query ? 'pertinence' : 'recents');
        $resultats = $appliquer($base())
            ->with(['etudiant.user', 'encadreur.user', 'filiere', 'motsCles'])
            ->withCount([
                'consultations as lectures_count'        => fn ($q) => $q->where('type', 'lecture'),
                'consultations as telechargements_count' => fn ($q) => $q->where('type', 'telechargement'),
            ]);

        match ($tri) {
            'consultes' => $resultats->orderByDesc('lectures_count')->orderByDesc('annee'),
            'recents'   => $resultats->orderByDesc('annee')->orderByDesc('date_validation'),
            default     => $idsPertinence
                ? $resultats->orderByRaw($this->ordrePertinence($idsPertinence))
                : $resultats->orderByDesc('annee'),
        };

        $memoires = $resultats->paginate(10)->withQueryString();

        return view('search.index', [
            'memoires' => $memoires,
            'query'    => $query,
            'tri'      => $query ? $tri : ($tri === 'pertinence' ? 'recents' : $tri),
            'filtres'  => $filtres,
            'facettes' => $this->facettes($base, $appliquer),
            'citations' => $memoires->getCollection()->mapWithKeys(fn (Memoire $m) => [$m->id => [
                'apa'    => $this->export->exporterAPA($m),
                'bibtex' => $this->export->exporterBibTeX($m),
            ]]),
        ]);
    }

    public function __construct(private readonly ExportBibliographiqueService $export) {}

    /**
     * Effectifs par valeur pour chaque critère, calculés sur les résultats
     * filtrés par les autres critères (comme les facettes de HAL).
     */
    private function facettes(\Closure $base, \Closure $appliquer): array
    {
        $compter = fn (string $colonne, string $facette) => $appliquer($base(), [$facette, ...($facette === 'annee' ? ['depuis'] : [])])
            ->select($colonne . ' as valeur')
            ->selectRaw('count(*) as total')
            ->groupBy($colonne)
            ->orderByDesc('total')
            ->pluck('total', 'valeur');

        $filieres = $compter('memoires.filiere_id', 'filiere_id');
        $encadreurs = $compter('memoires.enseignant_id', 'enseignant_id')->take(8);

        $motsCles = $appliquer($base(), ['mot_cle'])
            ->join('memoire_mot_cle as mmc', 'mmc.memoire_id', '=', 'memoires.id')
            ->join('mots_cles as mc', 'mc.id', '=', 'mmc.mot_cle_id')
            ->groupBy('mc.libelle')
            ->selectRaw('mc.libelle as valeur, count(*) as total')
            ->orderByDesc('total')->orderBy('mc.libelle')
            ->limit(10)
            ->pluck('total', 'valeur');

        return [
            'filiere_id' => Filiere::whereIn('id', $filieres->keys())->pluck('nom', 'id')
                ->map(fn ($nom, $id) => ['libelle' => $nom, 'total' => $filieres[$id]])
                ->sortByDesc('total'),
            'annee' => $compter('memoires.annee', 'annee')->sortKeysDesc()
                ->map(fn ($total, $annee) => ['libelle' => (string) $annee, 'total' => $total]),
            'enseignant_id' => Enseignant::with('user')->whereIn('id', $encadreurs->keys())->get()
                ->mapWithKeys(fn ($e) => [$e->id => ['libelle' => $e->user->prenom . ' ' . $e->user->nom, 'total' => $encadreurs[$e->id]]])
                ->sortByDesc('total'),
            'langue' => $compter('memoires.langue', 'langue')
                ->map(fn ($total, $langue) => ['libelle' => $langue, 'total' => $total]),
            'mot_cle' => $motsCles->map(fn ($total, $libelle) => ['libelle' => $libelle, 'total' => $total]),
        ];
    }

    /** ORDER BY qui respecte l'ordre de pertinence renvoyé par le moteur. */
    private function ordrePertinence(array $ids): string
    {
        $cas = collect($ids)->values()
            ->map(fn ($id, $rang) => sprintf('WHEN %d THEN %d', (int) $id, $rang))
            ->implode(' ');

        return "CASE memoires.id {$cas} ELSE " . count($ids) . ' END';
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

        $consultations = $memoire->consultations()
            ->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type');

        return view('search.show', [
            'memoire'       => $memoire,
            'similaires'    => $similaires,
            'consultations' => $consultations,
            'apa'           => $this->export->exporterAPA($memoire),
            'bibtex'        => $this->export->exporterBibTeX($memoire),
        ]);
    }

    public function telecharger(Memoire $memoire, PdfService $pdfService)
    {
        $this->verifierAccesTelecharger($memoire);

        Consultation::noter($memoire, Consultation::TELECHARGEMENT, auth()->user());

        return $pdfService->telecharger(
            $memoire->fichier_pdf,
            Str::slug($memoire->titre) . '.pdf'
        );
    }

    public function exporter(Memoire $memoire, string $format)
    {
        $this->verifierAccesTelecharger($memoire);
        $memoire->load(['etudiant.user', 'filiere']);

        $contenu = match ($format) {
            'bibtex' => $this->export->exporterBibTeX($memoire),
            default  => $this->export->exporterAPA($memoire),
        };

        return $this->export->telecharger($contenu, $format, $memoire->titre);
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

        Consultation::noter($memoire, Consultation::LECTURE, auth()->user());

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
