<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'balamamamadou254@gmail.com';

        $existing = User::where('email', $email)->first();

        if ($existing) {
            // Le compte existe → s'assurer qu'il est bien Super Admin et approuvé
            $existing->update([
                'name'            => 'Mamadou Balama',
                'email'           => $email,
                'email_verified_at' => now(),
                'password'        => Hash::make('Mopti223'),
                'role_user'       => 'Admin',
                'admin_status'    => User::ADMIN_APPROVED,
                'is_super_admin'  => true,
                'cv_path'         => $existing->cv_path,
                'mode_theme'      => $existing->mode_theme ?? 'clair',
            ]);

            $this->command->info("Super Admin mis à jour : {$email}");
            return;
        }

        // Créer le Super Admin
        User::create([
            'name'            => 'Mamadou Balama',
            'email'           => $email,
            'email_verified_at' => now(),
            'password'        => Hash::make('Mopti223'),
            'role_user'       => 'Admin',
            'admin_status'    => User::ADMIN_APPROVED, // Immédiatement actif
            'is_super_admin'  => true,                  // Tous les droits
            'cv_path'         => null,
            'mode_theme'      => 'clair',
        ]);

        $this->command->info("Super Admin créé avec succès : {$email}");
        $this->command->warn("Mot de passe initial : Mopti223 — Changez-le immédiatement en production !");
    }
}
