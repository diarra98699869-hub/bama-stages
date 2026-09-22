<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateSuperAdmin extends Command
{
    protected $signature = 'admin:create-super {
        {--email= : Email du super admin}
        {--password= : Mot de passe du super admin}
        {--name= : Nom du super admin}
    }';

    protected $description = 'Créer un compte super admin';

    public function handle(): int
    {
        $email = $this->option('email') ?? $this->ask('Email du super admin');
        $name = $this->option('name') ?? $this->ask('Nom complet');
        $password = $this->option('password') ?? $this->secret('Mot de passe');

        // Validation
        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return 1;
        }

        try {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'role_user' => 'Admin',
                'admin_status' => 'approved',
                'is_super_admin' => true,
            ]);

            $this->info("✅ Super admin créé avec succès !");
            $this->line("Email : {$user->email}");
            $this->line("Nom : {$user->name}");
            $this->line("Rôle : Super Admin (is_super_admin = true)");

            return 0;
        } catch (\Exception $e) {
            $this->error("❌ Erreur lors de la création : {$e->getMessage()}");
            return 1;
        }
    }
}
