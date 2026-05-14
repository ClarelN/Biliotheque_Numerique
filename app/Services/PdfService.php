<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class PdfService
{
    public function stocker(UploadedFile $fichier, string $titre): string
    {
        $nom = Str::slug($titre) . '_' . time() . '.pdf';
        $chemin = $fichier->storeAs('', $nom, 'memoires');

        return $chemin;
    }

    public function estValide(UploadedFile $fichier): bool
    {
        $handle = fopen($fichier->getRealPath(), 'rb');
        if (!$handle) {
            return false;
        }
        $entete = fread($handle, 4);
        fclose($handle);

        return $entete === '%PDF';
    }

    public function contientDuTexte(UploadedFile $fichier): bool
    {
        $contenu = file_get_contents($fichier->getRealPath());

        return str_contains($contenu, 'BT ')
            || str_contains($contenu, "BT\n")
            || str_contains($contenu, "BT\r")
            || str_contains($contenu, '/Text')
            || str_contains($contenu, '/Font');
    }

    public function telecharger(string $chemin, string $nomFichier): Response
    {
        return Storage::disk('memoires')->download($chemin, $nomFichier);
    }

    public function supprimer(string $chemin): bool
    {
        return Storage::disk('memoires')->delete($chemin);
    }
}
