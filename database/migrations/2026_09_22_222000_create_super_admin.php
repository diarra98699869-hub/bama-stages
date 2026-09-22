<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Créer un super admin s'il n'existe pas déjà
        $superAdminExists = DB::table('users')
            ->where('email', 'admin@bamaistages.ml')
            ->exists();

        if (!$superAdminExists) {
            DB::table('users')->insert([
                'name' => 'Super Admin',
                'email' => 'admin@bamaistages.ml',
                'email_verified_at' => now(),
                'password' => Hash::make('BamaStages2026!'),
                'role_user' => 'Admin',
                'admin_status' => 'approved',
                'is_super_admin' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('users')
            ->where('email', 'admin@bamaistages.ml')
            ->delete();
    }
};
