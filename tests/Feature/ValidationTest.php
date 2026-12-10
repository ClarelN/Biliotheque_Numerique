<?php

namespace Tests\Feature;

use App\Models\Memoire;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreeDesMemoires;
use Tests\TestCase;

class ValidationTest extends TestCase
{
    use CreeDesMemoires, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->preparerFonds();
    }

    public function test_les_memoires_pre_valides_arrivent_dans_la_file_de_decision(): void
    {
        $this->memoire(['titre' => 'Dépôt pré-validé', 'statut' => Memoire::STATUT_PRE_VALIDE]);
        $this->memoire(['titre' => 'Dépôt à examiner', 'statut' => Memoire::STATUT_EN_ATTENTE]);
        $this->memoire(['titre' => 'Dépôt déjà publié']);

        $this->actingAs($this->administrateur())
            ->get(route('admin.validations.index'))
            ->assertOk()
            ->assertSee('Dépôt pré-validé')
            ->assertSee('Dépôt à examiner')
            ->assertDontSee('Dépôt déjà publié');
    }

    public function test_l_administration_publie_un_memoire_pre_valide(): void
    {
        $memoire = $this->memoire(['statut' => Memoire::STATUT_PRE_VALIDE]);

        $this->actingAs($this->administrateur())
            ->post(route('admin.validations.decider', $memoire), [
                'decision'    => 'approuve',
                'commentaire' => 'Travail conforme.',
            ])
            ->assertRedirect(route('admin.validations.index'));

        $this->assertSame(Memoire::STATUT_PUBLIE, $memoire->fresh()->statut);
    }

    public function test_un_memoire_publie_ne_repasse_pas_en_decision(): void
    {
        $memoire = $this->memoire();

        $this->actingAs($this->administrateur())
            ->get(route('admin.validations.show', $memoire))
            ->assertRedirect(route('admin.validations.index'));
    }

    public function test_un_etudiant_n_accede_pas_a_l_administration(): void
    {
        $this->actingAs($this->etudiant()->user)
            ->get(route('admin.validations.index'))
            ->assertForbidden();
    }

    public function test_la_page_statistiques_transmet_les_series_aux_graphiques(): void
    {
        $this->memoire();

        $this->actingAs($this->administrateur())
            ->get(route('admin.statistiques'))
            ->assertOk()
            ->assertViewHas('depotsParMois', fn (array $mois) => count($mois) === 12)
            ->assertViewHas('parStatut');
    }
}
