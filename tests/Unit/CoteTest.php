<?php

namespace Tests\Unit;

use App\Models\Filiere;
use App\Models\Memoire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CoteTest extends TestCase
{
    public static function filieres(): array
    {
        return [
            ['Génie Logiciel', 'GL'],
            ['Réseaux et Télécommunications', 'RT'],
            ['Gestion des Entreprises', 'GE'],
            ['Médecine', 'M'],
            ['Droit', 'D'],
        ];
    }

    #[DataProvider('filieres')]
    public function test_le_sigle_reprend_les_mots_significatifs(string $nom, string $sigle): void
    {
        $this->assertSame($sigle, (new Filiere(['nom' => $nom]))->sigle);
    }

    public function test_la_cote_combine_sigle_annee_et_numero(): void
    {
        $memoire = new Memoire(['annee' => 2023]);
        $memoire->id = 7;
        $memoire->setRelation('filiere', new Filiere(['nom' => 'Génie Logiciel']));

        $this->assertSame('MEM GL 2023/007', $memoire->cote);
    }
}
