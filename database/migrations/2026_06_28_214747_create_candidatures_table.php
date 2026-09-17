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
       Schema::create('candidatures', function (Blueprint $table) {
        $table->id(); // id_cand
        
        // Clé étrangère reliée au stagiaire (table users)
        $table->foreignId('stagiaire_id')->constrained('users')->onDelete('cascade');
        
        // Clé étrangère reliée à l'offre (table offres)
        $table->foreignId('offre_id')->constrained('offres')->onDelete('cascade');
        
        $table->string('statut_cand', 30)->default('En attente'); // En attente, Sélectionné, Rejeté
        
        $table->timestamps(); // created_at fera office de date_postulation
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};
