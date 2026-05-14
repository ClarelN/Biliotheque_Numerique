<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conformite_rapports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('memoire_id')->unique()->constrained('memoires')->cascadeOnDelete();
            $table->integer('score_total')->default(0);
            $table->boolean('pdf_valide')->default(false);
            $table->boolean('pdf_contient_texte')->default(false);
            $table->boolean('metadonnees_completes')->default(false);
            $table->boolean('filiere_coherente')->default(false);
            $table->float('score_similarite')->default(0);
            $table->boolean('titre_similaire')->default(false);
            $table->json('details');
            $table->enum('decision_auto', ['pre_valide', 'rejete', 'en_attente_admin']);
            $table->json('motifs_rejet')->nullable();
            $table->timestamp('traite_le')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conformite_rapports');
    }
};
