<?php

namespace Database\Seeders;

use App\Models\Filiere;
use Illuminate\Database\Seeder;

class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = [
            ['nom' => 'Génie Informatique',       'description' => 'Formation en développement logiciel, réseaux et systèmes.'],
            ['nom' => 'Génie Civil',               'description' => 'Formation en construction, structures et travaux publics.'],
            ['nom' => 'Génie Électrique',          'description' => 'Formation en électrotechnique et automatisation.'],
            ['nom' => 'Télécommunications',        'description' => 'Formation en réseaux de communication et transmission.'],
            ['nom' => 'Gestion des Entreprises',  'description' => 'Formation en management et administration des affaires.'],
            ['nom' => 'Comptabilité et Finance',  'description' => 'Formation en comptabilité, audit et finance.'],
            ['nom' => 'Droit des Affaires',        'description' => 'Formation en droit commercial et juridique.'],
            ['nom' => 'Médecine',                  'description' => 'Formation médicale générale.'],
        ];

        foreach ($filieres as $filiere) {
            Filiere::firstOrCreate(['nom' => $filiere['nom']], $filiere);
        }
    }
}
