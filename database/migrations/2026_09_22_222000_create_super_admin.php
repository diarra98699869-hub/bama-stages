<?php

use Illuminate\Database\Migrations\Migration;

/**
 * Cette migration ne crée plus de données.
 *
 * La création du compte Super Administrateur se fait via :
 *   php artisan db:seed --class=SuperAdminSeeder
 *
 * Les variables d'environnement SUPER_ADMIN_EMAIL et SUPER_ADMIN_PASSWORD
 * doivent être définies dans .env avant d'exécuter le seeder.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Aucune insertion : le compte Super Admin est créé via le Seeder.
        // Voir database/seeders/SuperAdminSeeder.php
    }

    public function down(): void
    {
        // Rien à annuler.
    }
};
