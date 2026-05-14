<?php

namespace App\Services;

use App\Models\Memoire;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ExportBibliographiqueService
{
    public function exporterAPA(Memoire $memoire): string
    {
        $etudiant = $memoire->etudiant->user;
        $nom      = $etudiant->nom;
        $prenom   = $etudiant->prenom;
        $annee    = $memoire->annee;
        $titre    = $memoire->titre;
        $filiere  = $memoire->filiere->nom;

        return "{$nom}, {$prenom}. ({$annee}). {$titre} [Mémoire de fin d'études, {$filiere}]. Institution.";
    }

    public function exporterBibTeX(Memoire $memoire): string
    {
        $etudiant = $memoire->etudiant->user;
        $cle      = Str::slug($etudiant->nom . $memoire->annee);
        $auteur   = $etudiant->nom . ', ' . $etudiant->prenom;
        $titre    = $memoire->titre;
        $annee    = $memoire->annee;
        $ecole    = $memoire->filiere->nom;

        return "@mastersthesis{{$cle},\n"
            . "  author = {{$auteur}},\n"
            . "  title  = {{$titre}},\n"
            . "  school = {{$ecole}},\n"
            . "  year   = {{$annee}},\n"
            . "  type   = {Mémoire de fin d'études},\n"
            . "}";
    }

    public function telecharger(string $contenu, string $format, string $titre): Response
    {
        $extension = $format === 'bibtex' ? 'bib' : 'txt';
        $nomFichier = Str::slug($titre) . '.' . $extension;

        return response($contenu, 200, [
            'Content-Type'        => 'text/plain; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$nomFichier}\"",
        ]);
    }
}
