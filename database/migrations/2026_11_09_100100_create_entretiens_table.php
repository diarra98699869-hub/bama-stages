<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entretiens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('stagiaire_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('candidature_id')->nullable()->constrained('candidatures')->onDelete('set null');
            $table->string('poste', 200);
            $table->date('date_entretien');
            $table->time('heure_entretien');
            $table->enum('type', ['presentiel', 'visio', 'telephone'])->default('presentiel');
            $table->string('lieu', 255)->nullable();
            $table->text('notes')->nullable();
            $table->enum('statut', ['planifie', 'effectue', 'annule'])->default('planifie');
            $table->timestamps();

            $table->index(['entreprise_id', 'date_entretien']);
            $table->index('stagiaire_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entretiens');
    }
};
