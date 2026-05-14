<?php

namespace App\Jobs;

use App\Models\ConformiteRapport;
use App\Models\Memoire;
use App\Models\User;
use App\Notifications\MemoireDeposedNotification;
use App\Notifications\MemoireEnAttenteAdminNotification;
use App\Notifications\MemoirePreValideNotification;
use App\Notifications\MemoireRejeteAutoNotification;
use App\Services\PdfService;
use App\Services\SimilariteService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class VerifierConformiteMemoireJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $backoff = 60;

    public function __construct(public Memoire $memoire)
    {
    }

    public function handle(PdfService $pdfService, SimilariteService $similariteService): void
    {
        $memoire  = $this->memoire->load(['etudiant', 'motsCles']);
        $motifs   = [];
        $details  = [];
        $score    = 0;

        // CRITÈRE 1 — PDF valide (20 pts)
        $fichierPath = Storage::disk('memoires')->path($memoire->fichier_pdf);
        $pdfValide = false;
        if (file_exists($fichierPath)) {
            $handle = fopen($fichierPath, 'rb');
            if ($handle) {
                $entete    = fread($handle, 4);
                $pdfValide = ($entete === '%PDF');
                fclose($handle);
            }
        }
        if ($pdfValide) {
            $score += 20;
            $details['pdf_valide'] = ['points' => 20, 'statut' => 'ok'];
        } else {
            $motifs[] = 'Le fichier PDF est corrompu ou invalide.';
            $details['pdf_valide'] = ['points' => 0, 'statut' => 'echec', 'motif' => 'Fichier invalide'];
        }

        // CRITÈRE 2 — PDF contient du texte (20 pts)
        $contientTexte = false;
        if (file_exists($fichierPath)) {
            $contenu       = file_get_contents($fichierPath);
            $contientTexte = str_contains($contenu, 'BT ')
                || str_contains($contenu, "BT\n")
                || str_contains($contenu, "BT\r")
                || str_contains($contenu, '/Text')
                || str_contains($contenu, '/Font');
        }
        if ($contientTexte) {
            $score += 20;
            $details['pdf_contient_texte'] = ['points' => 20, 'statut' => 'ok'];
        } else {
            $motifs[] = 'Le PDF ne contient pas de texte sélectionnable (document scanné sans OCR).';
            $details['pdf_contient_texte'] = ['points' => 0, 'statut' => 'echec', 'motif' => 'Pas de texte'];
        }

        // CRITÈRE 3 — Métadonnées complètes (20 pts)
        $metadonneesMotifsLocaux = [];
        if (strlen($memoire->titre) < 10) {
            $metadonneesMotifsLocaux[] = 'Le titre est trop court (minimum 10 caractères).';
        }
        if (strlen($memoire->resume) < 100) {
            $metadonneesMotifsLocaux[] = 'Le résumé est trop court (minimum 100 caractères).';
        }
        if ($memoire->motsCles->count() < 2) {
            $metadonneesMotifsLocaux[] = 'Au moins 2 mots-clés sont requis.';
        }
        $metaCompletes = empty($metadonneesMotifsLocaux);
        if ($metaCompletes) {
            $score += 20;
            $details['metadonnees'] = ['points' => 20, 'statut' => 'ok'];
        } else {
            foreach ($metadonneesMotifsLocaux as $m) {
                $motifs[] = $m;
            }
            $details['metadonnees'] = ['points' => 0, 'statut' => 'echec', 'motifs' => $metadonneesMotifsLocaux];
        }

        // CRITÈRE 4 — Filière cohérente (20 pts)
        $filiereCoherente = $memoire->etudiant->filiere_id === $memoire->filiere_id;
        if ($filiereCoherente) {
            $score += 20;
            $details['filiere'] = ['points' => 20, 'statut' => 'ok'];
        } else {
            $motifs[] = "La filière du mémoire ne correspond pas à la filière de l'étudiant.";
            $details['filiere'] = ['points' => 0, 'statut' => 'echec', 'motif' => 'Filière incohérente'];
        }

        // CRITÈRE 5 — Similarité (20 pts)
        $scoreSimilarite = $similariteService->calculerSimilariteMax($memoire);
        $titreSimilaire  = false;
        if ($scoreSimilarite < 0.70) {
            $score += 20;
            $details['similarite'] = ['points' => 20, 'statut' => 'ok', 'score' => $scoreSimilarite];
        } else {
            $pourcentage = round($scoreSimilarite * 100, 1);
            $motifs[]    = "Similarité élevée avec un mémoire existant (score: {$pourcentage}%).";
            $details['similarite'] = ['points' => 0, 'statut' => 'echec', 'score' => $scoreSimilarite];
            if ($scoreSimilarite >= 0.90) {
                $titreSimilaire = true;
                $motifs[]       = 'Titre potentiellement identique à un mémoire existant.';
            }
        }

        // CALCUL DE LA DÉCISION
        if ($score >= 80) {
            $decisionAuto = 'pre_valide';
        } elseif ($score >= 50) {
            $decisionAuto = 'en_attente_admin';
        } else {
            $decisionAuto = 'rejete';
        }

        // ENREGISTREMENT DU RAPPORT
        $rapport = ConformiteRapport::updateOrCreate(
            ['memoire_id' => $memoire->id],
            [
                'score_total'          => $score,
                'pdf_valide'           => $pdfValide,
                'pdf_contient_texte'   => $contientTexte,
                'metadonnees_completes' => $metaCompletes,
                'filiere_coherente'    => $filiereCoherente,
                'score_similarite'     => $scoreSimilarite,
                'titre_similaire'      => $titreSimilaire,
                'details'              => $details,
                'decision_auto'        => $decisionAuto,
                'motifs_rejet'         => !empty($motifs) ? $motifs : null,
                'traite_le'            => now(),
            ]
        );

        $etudiantUser = $memoire->etudiant->user;
        $admins       = User::where('role', 'administrateur')->get();

        // ACTIONS POST-SCORE
        if ($decisionAuto === 'pre_valide') {
            $memoire->update([
                'statut'          => Memoire::STATUT_PRE_VALIDE,
                'date_validation' => now(),
            ]);
            $etudiantUser->notify(new MemoirePreValideNotification($memoire, $rapport));
            foreach ($admins as $admin) {
                $admin->notify(new MemoireDeposedNotification($memoire));
            }
        } elseif ($decisionAuto === 'en_attente_admin') {
            $memoire->update(['statut' => Memoire::STATUT_EN_ATTENTE]);
            foreach ($admins as $admin) {
                $admin->notify(new MemoireEnAttenteAdminNotification($memoire, $rapport));
            }
            $etudiantUser->notify(new MemoireDeposedNotification($memoire));
        } else {
            $memoire->update(['statut' => Memoire::STATUT_REJETE]);
            $etudiantUser->notify(new MemoireRejeteAutoNotification($memoire, $rapport));
            foreach ($admins as $admin) {
                $admin->notify(new MemoireDeposedNotification($memoire));
            }
        }
    }
}
