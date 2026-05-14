<?php

namespace Database\Seeders;

use App\Models\Enseignant;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ────────────────────────────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@bibnum.com'],
            [
                'nom'               => 'Admin',
                'prenom'            => 'Super',
                'password'          => Hash::make('Admin@1234'),
                'role'              => 'administrateur',
                'email_verified_at' => now(),
            ]
        );

        // ── Enseignant ───────────────────────────────────────────────────────
        $enseignantUser = User::firstOrCreate(
            ['email' => 'enseignant@bibnum.com'],
            [
                'nom'               => 'Dupont',
                'prenom'            => 'Jean',
                'password'          => Hash::make('Enseignant@1234'),
                'role'              => 'enseignant',
                'email_verified_at' => now(),
            ]
        );

        if (!$enseignantUser->enseignant) {
            Enseignant::create([
                'user_id'    => $enseignantUser->id,
                'grade'      => 'Maître de conférences',
                'specialite' => 'Intelligence Artificielle',
            ]);
        }

        // ── Étudiant ─────────────────────────────────────────────────────────
        $etudiantUser = User::firstOrCreate(
            ['email' => 'etudiant@bibnum.com'],
            [
                'nom'               => 'Martin',
                'prenom'            => 'Sophie',
                'password'          => Hash::make('Etudiant@1234'),
                'role'              => 'etudiant',
                'email_verified_at' => now(),
            ]
        );

        if (!$etudiantUser->etudiant) {
            $filiere = Filiere::where('nom', 'Génie Informatique')->firstOrFail();

            Etudiant::create([
                'user_id'         => $etudiantUser->id,
                'filiere_id'      => $filiere->id,
                'matricule'       => 'ETU-2024-001',
                'annee_promotion' => 2024,
            ]);
        }
    }
}
