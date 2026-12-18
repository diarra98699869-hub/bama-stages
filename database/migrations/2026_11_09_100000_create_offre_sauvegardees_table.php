<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offre_sauvegardees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stagiaire_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('offre_id')->constrained('offres')->onDelete('cascade');
            $table->timestamps();

            // Empêcher les doublons : un stagiaire ne peut sauvegarder une offre qu'une fois
            $table->unique(['stagiaire_id', 'offre_id'], 'unique_sauvegarde');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offre_sauvegardees');
    }
};
