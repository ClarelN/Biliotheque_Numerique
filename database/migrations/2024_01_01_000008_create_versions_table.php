<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('memoire_id')->constrained('memoires')->cascadeOnDelete();
            $table->unsignedTinyInteger('numero')->default(1);
            $table->string('fichier_pdf', 255);
            $table->date('date_maj');
            $table->text('commentaire')->nullable();
            $table->timestamps();

            $table->unique(['memoire_id', 'numero']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('versions');
    }
};
