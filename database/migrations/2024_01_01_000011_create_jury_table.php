<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jury', function (Blueprint $table) {
            $table->foreignId('enseignant_id')->constrained('enseignants')->cascadeOnDelete();
            $table->foreignId('memoire_id')->constrained('memoires')->cascadeOnDelete();
            $table->enum('role_jury', ['president', 'rapporteur', 'membre'])->default('membre');
            $table->primary(['enseignant_id', 'memoire_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jury');
    }
};
