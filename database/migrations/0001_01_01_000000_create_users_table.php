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
         Schema::create('users', function (Blueprint $table) {
        $table->id(); // id_user (clé primaire auto-incrémentée)
        $table->string('name'); // Nom complet (ou tu peux séparer en nom/prénom si tu veux)
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');
        
        // --- Tes ajouts Bama-Stages ---
        $table->string('role_user', 20)->default('Stagiaire'); // Stagiaire, Entreprise, Admin
        $table->string('cv_path', 255)->nullable(); // Le chemin du CV (uniquement pour le stagiaire)
        $table->string('mode_theme', 10)->default('clair'); // clair ou sombre
        
        $table->rememberToken();
        $table->timestamps();
        });
    } 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
