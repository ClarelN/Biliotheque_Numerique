<?php

namespace Tests\Concerns;

use App\Models\Enseignant;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

/**
 * Jeu de données minimal : une filière, des comptes par rôle et des
 * mémoires dont le PDF existe sur le disque simulé.
 */
trait CreeDesMemoires
{
    protected Filiere $filiere;

    protected function preparerFonds(): void
    {
        Storage::fake('memoires');
        Storage::disk('memoires')->put('test.pdf', "%PDF-1.4\nBT (texte) Tj ET\n%%EOF");
        $this->filiere = Filiere::create(['nom' => 'Génie Logiciel']);
    }

    protected function etudiant(): Etudiant
    {
        $user = User::factory()->role('etudiant')->create();

        return Etudiant::create([
            'user_id'         => $user->id,
            'filiere_id'      => $this->filiere->id,
            'matricule'       => 'ETU-' . $user->id,
            'annee_promotion' => 2024,
        ]);
    }

    protected function enseignant(): Enseignant
    {
        $user = User::factory()->role('enseignant')->create();

        return Enseignant::create(['user_id' => $user->id, 'grade' => 'Professeur']);
    }

    protected function administrateur(): User
    {
        return User::factory()->role('administrateur')->create();
    }

    protected function memoire(array $attributs = []): Memoire
    {
        return Memoire::create(array_merge([
            'titre'         => 'Analyse des réseaux de capteurs',
            'resume'        => str_repeat('Résumé du mémoire. ', 10),
            'annee'         => 2024,
            'langue'        => 'Français',
            'statut'        => Memoire::STATUT_PUBLIE,
            'visibilite'    => Memoire::VISIBILITE_PUBLIC,
            'fichier_pdf'   => 'test.pdf',
            'date_depot'    => now(),
            'etudiant_id'   => $attributs['etudiant_id'] ?? $this->etudiant()->id,
            'enseignant_id' => $attributs['enseignant_id'] ?? $this->enseignant()->id,
            'filiere_id'    => $this->filiere->id,
        ], $attributs));
    }
}
