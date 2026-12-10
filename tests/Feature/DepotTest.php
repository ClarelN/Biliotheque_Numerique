<?php

namespace Tests\Feature;

use App\Models\Memoire;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\Concerns\CreeDesMemoires;
use Tests\TestCase;

class DepotTest extends TestCase
{
    use CreeDesMemoires, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->preparerFonds();
    }

    public function test_une_nouvelle_version_corrompue_est_refusee(): void
    {
        $etudiant = $this->etudiant();
        $memoire = $this->memoire(['etudiant_id' => $etudiant->id, 'statut' => Memoire::STATUT_REJETE]);
        $faux = UploadedFile::fake()->createWithContent('v2.pdf', 'ceci n\'est pas un PDF');

        $this->actingAs($etudiant->user)
            ->from(route('etudiant.memoires.show', $memoire))
            ->post(route('etudiant.memoires.version', $memoire), [
                'fichier_pdf' => $faux,
                'commentaire' => 'Corrections demandées',
            ])
            ->assertSessionHasErrors('fichier_pdf');

        $this->assertSame(0, $memoire->versions()->count());
    }

    public function test_un_etudiant_ne_lit_pas_le_memoire_d_un_autre(): void
    {
        $memoire = $this->memoire(['statut' => Memoire::STATUT_EN_ATTENTE]);

        $this->actingAs($this->etudiant()->user)
            ->get(route('etudiant.memoires.lire', $memoire))
            ->assertForbidden();
    }

    public function test_le_formulaire_de_depot_propose_des_listes_natives(): void
    {
        $this->enseignant();

        $this->actingAs($this->etudiant()->user)
            ->get(route('etudiant.memoires.create'))
            ->assertOk()
            ->assertSee('<select id="filiere_id"', false)
            ->assertSee('<select id="enseignant_id"', false);
    }
}
