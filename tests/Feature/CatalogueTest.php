<?php

namespace Tests\Feature;

use App\Models\Memoire;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreeDesMemoires;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    use CreeDesMemoires, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->preparerFonds();
    }

    public function test_la_racine_mene_au_catalogue(): void
    {
        $this->get('/')->assertRedirect('/recherche');
    }

    public function test_le_catalogue_ne_liste_que_les_memoires_publies(): void
    {
        $this->memoire(['titre' => 'Mémoire publié']);
        $this->memoire(['titre' => 'Mémoire en attente', 'statut' => Memoire::STATUT_EN_ATTENTE]);

        $this->get(route('search.index'))
            ->assertOk()
            ->assertSee('Mémoire publié')
            ->assertDontSee('Mémoire en attente');
    }

    public function test_un_memoire_prive_reste_hors_catalogue_pour_un_visiteur(): void
    {
        $prive = $this->memoire(['titre' => 'Travail confidentiel', 'visibilite' => Memoire::VISIBILITE_PRIVE]);

        $this->get(route('search.index'))->assertDontSee('Travail confidentiel');
        $this->get(route('search.show', $prive))->assertForbidden();
    }

    public function test_un_filtre_invalide_est_refuse_proprement(): void
    {
        $this->get(route('search.index', ['annee' => 'deux-mille']))->assertSessionHasErrors('annee');
    }

    public function test_les_suggestions_respectent_la_visibilite(): void
    {
        $consulte = $this->memoire(['titre' => 'Mémoire consulté']);
        $this->memoire(['titre' => 'Voisin confidentiel', 'visibilite' => Memoire::VISIBILITE_PRIVE]);
        $this->memoire(['titre' => 'Voisin public']);

        $this->get(route('search.show', $consulte))
            ->assertOk()
            ->assertSee('Voisin public')
            ->assertDontSee('Voisin confidentiel');
    }

    public function test_la_notice_affiche_la_cote(): void
    {
        $memoire = $this->memoire();

        $this->get(route('search.show', $memoire))
            ->assertOk()
            ->assertSee(sprintf('MEM GL 2024/%03d', $memoire->id));
    }

    public function test_le_telechargement_exige_une_connexion(): void
    {
        $memoire = $this->memoire();

        $this->get(route('search.telecharger', $memoire))->assertRedirect(route('login'));
    }

    public function test_un_membre_du_jury_peut_telecharger_comme_il_peut_lire(): void
    {
        $jure = $this->enseignant();
        $memoire = $this->memoire(['statut' => Memoire::STATUT_EN_ATTENTE]);
        $memoire->jury()->attach($jure->id, ['role_jury' => 'rapporteur']);

        $this->actingAs($jure->user)->get(route('search.lire', $memoire))->assertOk();
        $this->actingAs($jure->user)->get(route('search.telecharger', $memoire))->assertOk();
    }

    public function test_un_inconnu_ne_telecharge_pas_un_memoire_prive(): void
    {
        $memoire = $this->memoire(['visibilite' => Memoire::VISIBILITE_PRIVE]);

        $this->actingAs($this->etudiant()->user)
            ->get(route('search.telecharger', $memoire))
            ->assertForbidden();
    }
}
