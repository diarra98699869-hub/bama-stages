<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Crée un compte Super Administrateur si aucun n'existe.
     *
     * Idempotent : ne touche jamais à un compte Super Admin déjà existant.
     *
     * Variables d'environnement requises dans .env :
     *   SUPER_ADMIN_EMAIL    — adresse email du Super Admin
     *   SUPER_ADMIN_PASSWORD — mot de passe initial (sera haché)
     */
    public function run(): void
    {
        // 1. Si un Super Admin existe déjà → ne rien faire.
        $existing = User::where('is_super_admin', true)->first();

        if ($existing) {
            $this->command->info("Super Admin déjà existant (id={$existing->id}). Aucune modification.");
            return;
        }

        // 2. Lire les identifiants depuis les variables d'environnement.
        $email    = env('SUPER_ADMIN_EMAIL');
        $password = env('SUPER_ADMIN_PASSWORD');

        if (empty($email) || empty($password)) {
            $this->command->error(
                "Variables manquantes : définissez SUPER_ADMIN_EMAIL et SUPER_ADMIN_PASSWORD dans .env"
            );
            return;
        }

        // 3. Vérifier qu'aucun compte n'utilise déjà cet email.
        if (User::where('email', $email)->exists()) {
            $this->command->error(
                "Un compte avec l'email {$email} existe déjà mais n'est pas Super Admin. "
                . "Vérifiez la base de données."
            );
            return;
        }

        // 4. Créer le compte Super Admin.
        User::create([
            'name'             => 'Super Admin',
            'email'            => $email,
            'email_verified_at'=> now(),
            'password'         => Hash::make($password),
            'role_user'        => 'Admin',
            'admin_status'     => User::ADMIN_APPROVED,
            'is_super_admin'   => true,
            'cv_path'          => null,
            'mode_theme'       => 'clair',
        ]);

        $this->command->info("Super Admin créé avec succès ({$email}).");
        $this->command->warn("Pensez à supprimer SUPER_ADMIN_PASSWORD de .env après la première installation.");
    }
}
