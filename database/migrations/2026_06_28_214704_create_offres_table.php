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
       Schema::create('offres', function (Blueprint $table) {
        $table->id(); // id_offre
        $table->string('titre_offre', 150);
        $table->text('desc_offre');
        
        // Clé étrangère qui pointe vers l'id de la table users (l'entreprise qui publie)
        $table->foreignId('entreprise_id')->constrained('users')->onDelete('cascade');
        
        $table->timestamps(); // Crée automatiquement created_at (date_publi) et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offres');
    }
};
