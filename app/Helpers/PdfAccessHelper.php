<?php

namespace App\Helpers;

use App\Models\Memoire;
use App\Models\User;

class PdfAccessHelper
{
    /**
     * Vérifie que l'utilisateur peut consulter ce mémoire.
     * Abort 403/404 si l'accès est refusé.
     */
    public static function verifier(Memoire $memoire, ?User $user): void
    {
        // Admin — accès total
        if ($user && $user->isAdministrateur()) {
            return;
        }

        // Enseignant encadreur ou jury — accès à ses mémoires (tous statuts)
        if ($user && $user->isEnseignant()) {
            $enseignant = $user->enseignant;
            if ($enseignant) {
                $estEncadreur = $memoire->enseignant_id === $enseignant->id;
                $estJury      = $memoire->jury()->where('enseignant_id', $enseignant->id)->exists();
                if ($estEncadreur || $estJury) {
                    return;
                }
            }
        }

        // Étudiant auteur — accès à ses propres mémoires (tous statuts)
        if ($user && $user->isEtudiant()) {
            $etudiant = $user->etudiant;
            if ($etudiant && $memoire->etudiant_id === $etudiant->id) {
                return;
            }
        }

        // Mémoire non publié — seuls les rôles ci-dessus y ont accès
        if ($memoire->statut !== Memoire::STATUT_PUBLIE) {
            abort(404);
        }

        // Visibilité restreinte — connecté uniquement
        if ($memoire->visibilite === Memoire::VISIBILITE_RESTREINT && !$user) {
            abort(403, 'Accès réservé aux membres connectés.');
        }

        // Visibilité privée — refusé si non auteur/encadreur/admin (déjà traité ci-dessus)
        if ($memoire->visibilite === Memoire::VISIBILITE_PRIVE) {
            abort(403);
        }
    }
}
