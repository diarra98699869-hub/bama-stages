<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Colonnes communes
            if (!Schema::hasColumn('users', 'telephone')) {
                $table->string('telephone', 20)->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'ville')) {
                $table->string('ville', 100)->nullable()->after('telephone');
            }

            // Colonnes Stagiaire
            if (!Schema::hasColumn('users', 'universite')) {
                $table->string('universite', 150)->nullable()->after('ville');
            }
            if (!Schema::hasColumn('users', 'filiere')) {
                $table->string('filiere', 150)->nullable()->after('universite');
            }
            if (!Schema::hasColumn('users', 'niveau')) {
                $table->string('niveau', 50)->nullable()->after('filiere');
            }
            if (!Schema::hasColumn('users', 'disponibilite')) {
                $table->string('disponibilite', 100)->nullable()->after('niveau');
            }
            if (!Schema::hasColumn('users', 'competences')) {
                $table->text('competences')->nullable()->after('disponibilite');
            }
            if (!Schema::hasColumn('users', 'experiences')) {
                $table->text('experiences')->nullable()->after('competences');
            }
            if (!Schema::hasColumn('users', 'biographie')) {
                $table->text('biographie')->nullable()->after('experiences');
            }

            // Colonnes Entreprise
            if (!Schema::hasColumn('users', 'secteur')) {
                $table->string('secteur', 100)->nullable()->after('biographie');
            }
            if (!Schema::hasColumn('users', 'description')) {
                $table->text('description')->nullable()->after('secteur');
            }
            if (!Schema::hasColumn('users', 'adresse')) {
                $table->string('adresse', 255)->nullable()->after('description');
            }
            if (!Schema::hasColumn('users', 'site_web')) {
                $table->string('site_web', 255)->nullable()->after('adresse');
            }
            if (!Schema::hasColumn('users', 'nb_employes')) {
                $table->string('nb_employes', 50)->nullable()->after('site_web');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'telephone', 'ville', 'universite', 'filiere', 'niveau',
                'disponibilite', 'competences', 'experiences', 'biographie',
                'secteur', 'description', 'adresse', 'site_web', 'nb_employes'
            ];
            
            foreach ($columns as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
