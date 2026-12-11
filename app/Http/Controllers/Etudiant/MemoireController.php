<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Etudiant\StoreMemoireRequest;
use App\Http\Requests\Etudiant\UpdateVersionRequest;
use App\Jobs\VerifierConformiteMemoireJob;
use App\Models\Enseignant;
use App\Models\Filiere;
use App\Models\Consultation;
use App\Models\Memoire;
use App\Models\MotCle;
use App\Models\User;
use App\Models\Version;
use App\Notifications\NouvelleVersionNotification;
use App\Services\PdfService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MemoireController extends Controller
{
    public function index()
    {
        $etudiant = auth()->user()->etudiant;

        $memoires = $etudiant->memoires()
            ->with(['filiere', 'validation', 'conformiteRapport', 'versions'])
            ->latest()
            ->paginate(10);

        return view('etudiant.memoires.index', compact('memoires'));
    }

    public function create()
    {
        $enseignants = Enseignant::with('user')->get()->sortBy(fn (Enseignant $e) => $e->user->nom);
        $filieres    = Filiere::orderBy('nom')->get();

        return view('etudiant.memoires.create', compact('enseignants', 'filieres'));
    }

    public function store(StoreMemoireRequest $request, PdfService $pdfService)
    {
        $fichier = $request->file('fichier_pdf');

        if ($erreur = $this->controlerPdf($fichier, $pdfService)) {
            return back()->withErrors(['fichier_pdf' => $erreur])->withInput();
        }

        $cheminPdf = $pdfService->stocker($fichier, $request->titre);

        $memoire = DB::transaction(function () use ($request, $cheminPdf) {
            $etudiant = auth()->user()->etudiant;

            $memoire = Memoire::create([
                'titre'        => $request->titre,
                'resume'       => $request->resume,
                'annee'        => $request->annee,
                'langue'       => $request->langue,
                'visibilite'   => $request->visibilite,
                'statut'       => Memoire::STATUT_EN_ATTENTE,
                'fichier_pdf'  => $cheminPdf,
                'date_depot'   => now(),
                'etudiant_id'  => $etudiant->id,
                'enseignant_id' => $request->enseignant_id,
                'filiere_id'   => $request->filiere_id,
            ]);

            Version::create([
                'memoire_id'  => $memoire->id,
                'numero'      => 1,
                'fichier_pdf' => $cheminPdf,
                'date_maj'    => now(),
                'commentaire' => 'Dépôt initial',
            ]);

            $motsClesIds = collect($request->mots_cles)->map(
                fn ($libelle) => MotCle::firstOrCreate(['libelle' => Str::lower(trim($libelle))])->id
            );
            $memoire->motsCles()->sync($motsClesIds);

            return $memoire;
        });

        VerifierConformiteMemoireJob::dispatch($memoire);

        return redirect()->route('etudiant.memoires.index')
            ->with('success', 'Votre mémoire a été déposé et est en cours de vérification.');
    }

    public function show(Memoire $memoire)
    {
        $etudiant = auth()->user()->etudiant;

        if ($memoire->etudiant_id !== $etudiant->id) {
            abort(403);
        }

        $memoire->load([
            'etudiant.user', 'encadreur.user', 'filiere',
            'motsCles', 'versions', 'validation', 'conformiteRapport',
        ]);

        return view('etudiant.memoires.show', compact('memoire'));
    }

    public function addVersion(UpdateVersionRequest $request, Memoire $memoire, PdfService $pdfService)
    {
        if ($memoire->statut === Memoire::STATUT_PUBLIE) {
            return back()->withErrors(['fichier_pdf' => 'Un mémoire publié ne peut pas être modifié.']);
        }

        $fichier = $request->file('fichier_pdf');

        if ($erreur = $this->controlerPdf($fichier, $pdfService)) {
            return back()->withErrors(['fichier_pdf' => $erreur])->withInput();
        }

        $cheminPdf = $pdfService->stocker($fichier, $memoire->titre);

        DB::transaction(function () use ($request, $memoire, $cheminPdf) {
            $nouveauNumero = $memoire->versions()->max('numero') + 1;

            $version = Version::create([
                'memoire_id'  => $memoire->id,
                'numero'      => $nouveauNumero,
                'fichier_pdf' => $cheminPdf,
                'date_maj'    => now(),
                'commentaire' => $request->commentaire,
            ]);

            $memoire->update([
                'fichier_pdf' => $cheminPdf,
                'statut'      => Memoire::STATUT_EN_ATTENTE,
            ]);

            $admins = User::where('role', 'administrateur')->get();
            foreach ($admins as $admin) {
                $admin->notify(new NouvelleVersionNotification($memoire, $version));
            }
            $memoire->encadreur?->user?->notify(new NouvelleVersionNotification($memoire, $version));
        });

        VerifierConformiteMemoireJob::dispatch($memoire->fresh());

        return back()->with('success', 'Nouvelle version déposée avec succès.');
    }

    public function lire(Memoire $memoire): View
    {
        $etudiant = auth()->user()->etudiant;

        if ($memoire->etudiant_id !== $etudiant->id) {
            abort(403);
        }

        $memoire->load(['etudiant.user', 'encadreur.user', 'filiere', 'motsCles']);
        $streamUrl = route('search.stream', $memoire);

        Consultation::noter($memoire, Consultation::LECTURE, auth()->user());

        return view('memoires.lire', compact('memoire', 'streamUrl'));
    }

    public function telecharger(Memoire $memoire, PdfService $pdfService)
    {
        $etudiant = auth()->user()->etudiant;

        if ($memoire->etudiant_id !== $etudiant->id) {
            abort(403);
        }

        Consultation::noter($memoire, Consultation::TELECHARGEMENT, auth()->user());

        return $pdfService->telecharger(
            $memoire->fichier_pdf,
            Str::slug($memoire->titre) . '.pdf'
        );
    }

    /**
     * Contrôles appliqués à tout PDF déposé, premier dépôt comme nouvelle
     * version. Retourne le message d'erreur, ou null si le fichier convient.
     */
    private function controlerPdf(UploadedFile $fichier, PdfService $pdfService): ?string
    {
        if (!$pdfService->estValide($fichier)) {
            return 'Le fichier PDF est corrompu ou invalide.';
        }

        if (!$pdfService->contientDuTexte($fichier)) {
            return 'Le PDF ne contient pas de texte sélectionnable (document scanné sans OCR).';
        }

        return null;
    }
}
