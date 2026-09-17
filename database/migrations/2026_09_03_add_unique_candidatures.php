<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ajouter une contrainte unique (stagiaire_id, offre_id)
        // pour éviter les candidatures dupliquées
        Schema::table('candidatures', function (Blueprint $table) {
            $table->unique(['stagiaire_id', 'offre_id'], 'unique_candidature_per_offer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('candidatures', function (Blueprint $table) {
            $table->dropUnique('unique_candidature_per_offer');
        });
    }
};
