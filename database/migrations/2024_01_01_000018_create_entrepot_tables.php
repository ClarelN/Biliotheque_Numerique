<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Entrepôt de données en étoile alimentant la page Statistiques.
 *
 * Deux tables de faits partagent leurs dimensions (constellation) :
 *  - dw_fait_depots : un mémoire déposé par ligne ;
 *  - dw_fait_consultations : consultations agrégées par jour, mémoire,
 *    profil de lecteur et type (lecture en ligne ou téléchargement).
 *
 * Les tables sont reconstruites intégralement par `php artisan
 * entrepot:alimenter` ; aucune écriture applicative ne les touche.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dw_dim_temps', function (Blueprint $table) {
            $table->unsignedInteger('date_cle')->primary();   // AAAAMMJJ
            $table->date('date')->unique();
            $table->unsignedTinyInteger('jour');
            $table->unsignedTinyInteger('jour_semaine');      // 1 = lundi
            $table->unsignedTinyInteger('mois');
            $table->string('libelle_mois', 20);
            $table->unsignedTinyInteger('trimestre');
            $table->unsignedSmallInteger('annee');
            $table->string('annee_universitaire', 9);         // 2024-2025, rentrée en septembre
        });

        Schema::create('dw_dim_filiere', function (Blueprint $table) {
            $table->id('filiere_cle');
            $table->unsignedBigInteger('filiere_id')->unique();
            $table->string('nom', 150);
            $table->string('sigle', 10);
        });

        Schema::create('dw_dim_enseignant', function (Blueprint $table) {
            $table->id('enseignant_cle');
            $table->unsignedBigInteger('enseignant_id')->unique();
            $table->string('nom_complet', 210);
            $table->string('grade', 100)->nullable();
        });

        Schema::create('dw_dim_memoire', function (Blueprint $table) {
            $table->id('memoire_cle');
            $table->unsignedBigInteger('memoire_id')->unique();
            $table->string('cote', 30);
            $table->string('titre', 255);
            $table->unsignedSmallInteger('annee_soutenance');
            $table->string('langue', 50);
            $table->string('visibilite', 20);
        });

        Schema::create('dw_dim_statut', function (Blueprint $table) {
            $table->id('statut_cle');
            $table->string('code', 20)->unique();
            $table->string('libelle', 50);
            $table->unsignedTinyInteger('ordre');
        });

        Schema::create('dw_dim_profil', function (Blueprint $table) {
            $table->id('profil_cle');
            $table->string('code', 20)->unique();
            $table->string('libelle', 50);
        });

        Schema::create('dw_fait_depots', function (Blueprint $table) {
            $table->foreignId('memoire_cle')->primary()->constrained('dw_dim_memoire', 'memoire_cle');
            $table->foreignId('filiere_cle')->constrained('dw_dim_filiere', 'filiere_cle');
            $table->foreignId('encadreur_cle')->constrained('dw_dim_enseignant', 'enseignant_cle');
            $table->foreignId('statut_cle')->constrained('dw_dim_statut', 'statut_cle');
            $table->unsignedInteger('date_depot_cle');
            $table->unsignedInteger('date_decision_cle')->nullable();
            $table->unsignedSmallInteger('nb_versions');
            $table->unsignedTinyInteger('score_conformite')->nullable();
            $table->unsignedSmallInteger('delai_decision_jours')->nullable();
            $table->boolean('est_publie');
            $table->boolean('est_rejete');

            $table->foreign('date_depot_cle')->references('date_cle')->on('dw_dim_temps');
            $table->foreign('date_decision_cle')->references('date_cle')->on('dw_dim_temps');
            $table->index(['filiere_cle', 'date_depot_cle']);
        });

        Schema::create('dw_fait_consultations', function (Blueprint $table) {
            $table->unsignedInteger('date_cle');
            $table->foreignId('memoire_cle')->constrained('dw_dim_memoire', 'memoire_cle');
            $table->foreignId('filiere_cle')->constrained('dw_dim_filiere', 'filiere_cle');
            $table->foreignId('profil_cle')->constrained('dw_dim_profil', 'profil_cle');
            $table->enum('type', ['lecture', 'telechargement']);   // dimension dégénérée
            $table->unsignedInteger('nb_consultations');

            $table->primary(['date_cle', 'memoire_cle', 'profil_cle', 'type'], 'dw_fait_consultations_grain');
            $table->foreign('date_cle')->references('date_cle')->on('dw_dim_temps');
        });

        Schema::create('dw_alimentations', function (Blueprint $table) {
            $table->id();
            $table->timestamp('debut');
            $table->timestamp('fin');
            $table->unsignedInteger('lignes_depots');
            $table->unsignedInteger('lignes_consultations');
        });
    }

    public function down(): void
    {
        foreach ([
            'dw_alimentations', 'dw_fait_consultations', 'dw_fait_depots', 'dw_dim_profil',
            'dw_dim_statut', 'dw_dim_memoire', 'dw_dim_enseignant', 'dw_dim_filiere', 'dw_dim_temps',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
