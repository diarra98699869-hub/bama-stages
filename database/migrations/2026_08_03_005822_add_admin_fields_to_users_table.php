<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Statut pour les demandes d'administration
            // 'approved' pour les admins actifs, 'pending' en attente, 'rejected' refusé
            // NULL pour Stagiaires et Entreprises (pas concernés)
            $table->string('admin_status', 20)
                  ->nullable()
                  ->default(null)
                  ->after('role_user');

            // Super Admin : ne peut jamais être dégradé, gère les autres admins
            $table->boolean('is_super_admin')
                  ->default(false)
                  ->after('admin_status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['admin_status', 'is_super_admin']);
        });
    }
};
