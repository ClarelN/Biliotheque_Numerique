<?php

namespace App\Services;

use App\Models\Memoire;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ExportBibliographiqueService
{
    /**
     * Référence au format APA (7e édition) :
     * Nom, P. (Année). Titre [Mémoire de fin d'études, Filière]. Établissement.
     */
    public function exporterAPA(Memoire $memoire): string
    {
        $auteur = $memoire->etudiant->user;
        $initiale = mb_strtoupper(mb_substr($auteur->prenom, 0, 1));

        return sprintf(
            "%s, %s. (%d). %s [Mémoire de fin d'études, %s]. %s.",
            $auteur->nom,
            $initiale,
            $memoire->annee,
            $memoire->titre,
            $memoire->filiere->nom,
            config('app.etablissement'),
        );
    }

    public function exporterBibTeX(Memoire $memoire): string
    {
        $auteur = $memoire->etudiant->user;
        $cle = Str::slug($auteur->nom, '') . $memoire->annee . Str::slug(Str::words($memoire->titre, 1, ''), '');
        $echapper = fn (string $texte) => str_replace(['{', '}'], ['\\{', '\\}'], $texte);

        return "@mastersthesis{{$cle},\n"
            . "  author = {{$echapper($auteur->nom)}, {$echapper($auteur->prenom)}},\n"
            . "  title  = {{$echapper($memoire->titre)}},\n"
            . "  school = {{$echapper(config('app.etablissement'))}},\n"
            . "  year   = {{$memoire->annee}},\n"
            . "  type   = {Mémoire de fin d'études},\n"
            . "  note   = {{$echapper($memoire->filiere->nom)}},\n"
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
