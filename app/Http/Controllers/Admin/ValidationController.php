<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ValiderMemoireRequest;
use App\Models\Consultation;
use App\Models\Memoire;
use App\Models\Validation;
use App\Notifications\MemoireRejeteNotification;
use App\Notifications\MemoireValideNotification;
use App\Services\PdfService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ValidationController extends Controller
{
    public function index()
    {
        $memoires = Memoire::aDecider()
            ->with(['conformiteRapport', 'etudiant.user', 'filiere', 'encadreur.user', 'versions'])
            ->orderBy('date_depot')
            ->paginate(15);

        return view('admin.validations.index', compact('memoires'));
    }

    public function show(Memoire $memoire)
    {
        if (!$memoire->estADecider()) {
            return redirect()->route('admin.validations.index')
                ->with('info', 'Ce mémoire n\'est plus en attente de décision.');
        }

        $memoire->load([
            'etudiant.user', 'encadreur.user', 'filiere',
            'motsCles', 'versions', 'conformiteRapport', 'jury.user',
        ]);

        return view('admin.validations.show', compact('memoire'));
    }

    public function decider(ValiderMemoireRequest $request, Memoire $memoire)
    {
        if (!$memoire->estADecider()) {
            return redirect()->route('admin.validations.index')
                ->with('error', 'Ce mémoire n\'est plus en attente.');
        }

        DB::transaction(function () use ($request, $memoire) {
            Validation::updateOrCreate(
                ['memoire_id' => $memoire->id],
                [
                    'user_id'       => auth()->id(),
                    'decision'      => $request->decision,
                    'commentaire'   => $request->commentaire,
                    'date_decision' => now(),
                ]
            );

            if ($request->decision === 'approuve') {
                $memoire->update([
                    'statut'          => Memoire::STATUT_PUBLIE,
                    'date_validation' => now(),
                ]);
                $memoire->etudiant->user->notify(new MemoireValideNotification($memoire));
            } else {
                $memoire->update([
                    'statut'          => Memoire::STATUT_REJETE,
                    'date_validation' => now(),
                ]);
                $memoire->etudiant->user->notify(
                    new MemoireRejeteNotification($memoire, $request->commentaire)
                );
            }
        });

        return redirect()->route('admin.validations.index')
            ->with('success', 'Décision enregistrée avec succès.');
    }

    public function annulerPublication(Memoire $memoire)
    {
        $memoire->update(['statut' => Memoire::STATUT_EN_ATTENTE]);

        return back()->with('info', 'La pré-validation a été annulée. Le mémoire repasse en attente d\'examen.');
    }

    public function historique()
    {
        $validations = Validation::with([
            'memoire.etudiant.user',
            'memoire.filiere',
            'administrateur',
        ])->latest()->paginate(20);

        return view('admin.validations.historique', compact('validations'));
    }

    public function lire(Memoire $memoire): View
    {
        $memoire->load(['etudiant.user', 'encadreur.user', 'filiere', 'motsCles']);
        $streamUrl = route('search.stream', $memoire);

        Consultation::noter($memoire, Consultation::LECTURE, auth()->user());

        return view('memoires.lire', compact('memoire', 'streamUrl'));
    }

    public function telecharger(Memoire $memoire, PdfService $pdfService)
    {
        Consultation::noter($memoire, Consultation::TELECHARGEMENT, auth()->user());

        return $pdfService->telecharger(
            $memoire->fichier_pdf,
            Str::slug($memoire->titre) . '.pdf'
        );
    }
}
