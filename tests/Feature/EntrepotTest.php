<?php

namespace Tests\Feature;

use App\Entrepot\Alimentation;
use App\Entrepot\Indicateurs;
use App\Models\Consultation;
use App\Models\Memoire;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\CreeDesMemoires;
use Tests\TestCase;

class EntrepotTest extends TestCase
{
    use CreeDesMemoires, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->preparerFonds();
    }

    public function test_une_lecture_et_un_telechargement_sont_journalises(): void
    {
        $memoire = $this->memoire();
        $lecteur = $this->etudiant()->user;

        $this->get(route('search.lire', $memoire))->assertOk();
        $this->actingAs($lecteur)->get(route('search.telecharger', $memoire))->assertOk();

        $this->assertDatabaseHas('consultations', ['memoire_id' => $memoire->id, 'type' => 'lecture', 'profil' => 'visiteur']);
        $this->assertDatabaseHas('consultations', ['memoire_id' => $memoire->id, 'type' => 'telechargement', 'profil' => 'etudiant', 'user_id' => $lecteur->id]);
    }

    public function test_l_alimentation_charge_les_faits_au_bon_grain(): void
    {
        $publie = $this->memoire(['date_depot' => now()->subDays(20), 'date_validation' => now()->subDays(5)]);
        $this->memoire(['statut' => Memoire::STATUT_EN_ATTENTE]);

        Consultation::noter($publie, Consultation::LECTURE);
        Consultation::noter($publie, Consultation::LECTURE);
        Consultation::noter($publie, Consultation::TELECHARGEMENT);

        $rapport = app(Alimentation::class)->executer();

        $this->assertSame(2, $rapport->lignesDepots);
        // Grain : jour × mémoire × profil × type → deux lignes, trois consultations.
        $this->assertSame(2, $rapport->lignesConsultations);
        $this->assertSame(3, (int) DB::table('dw_fait_consultations')->sum('nb_consultations'));

        $fait = DB::table('dw_fait_depots')
            ->join('dw_dim_memoire', 'dw_dim_memoire.memoire_cle', '=', 'dw_fait_depots.memoire_cle')
            ->where('dw_dim_memoire.memoire_id', $publie->id)
            ->first();
        $this->assertSame(15, (int) $fait->delai_decision_jours);
        $this->assertSame(Alimentation::cle(now()->subDays(20)), (int) $fait->date_depot_cle);
    }

    public function test_l_alimentation_est_rejouable_sans_doublon(): void
    {
        $this->memoire();

        app(Alimentation::class)->executer();
        app(Alimentation::class)->executer();

        $this->assertSame(1, DB::table('dw_fait_depots')->count());
        $this->assertSame(1, DB::table('dw_dim_filiere')->count());
        $this->assertSame(2, DB::table('dw_alimentations')->count());
    }

    public function test_les_indicateurs_se_lisent_dans_l_etoile(): void
    {
        $this->memoire(['date_depot' => now()->subDays(10), 'date_validation' => now()]);
        $this->memoire(['statut' => Memoire::STATUT_REJETE, 'date_depot' => now()->subDays(4), 'date_validation' => now()]);
        $this->memoire(['statut' => Memoire::STATUT_EN_ATTENTE]);
        app(Alimentation::class)->executer();

        $synthese = app(Indicateurs::class)->synthese();

        $this->assertSame(3, $synthese['deposes']);
        $this->assertSame(1, $synthese['publies']);
        $this->assertEquals(50, $synthese['taux_publication']);
        $this->assertEquals(7.0, $synthese['delai_moyen_jours']);
        $this->assertSame(3, app(Indicateurs::class)->depotsParMois()->sum('count'));
    }

    public function test_l_administration_peut_actualiser_l_entrepot(): void
    {
        $this->memoire();

        $this->actingAs($this->administrateur())
            ->from(route('admin.statistiques'))
            ->post(route('admin.statistiques.actualiser'))
            ->assertRedirect(route('admin.statistiques'));

        $this->assertSame(1, DB::table('dw_fait_depots')->count());
    }
}
