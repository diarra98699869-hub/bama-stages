<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\WelcomeNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'  => ['required', 'confirmed', Rules\Password::defaults()],
            'role_user' => ['nullable', 'string', 'in:Stagiaire,Entreprise,Administrateur'],
        ]);

        $selectedRole = $request->input('role_user', 'Stagiaire');

        // Mapper 'Administrateur' (formulaire) → 'Admin' (BDD)
        $roleMap = [
            'Stagiaire'     => 'Stagiaire',
            'Entreprise'    => 'Entreprise',
            'Administrateur' => 'Admin',
        ];
        $role = $roleMap[$selectedRole] ?? 'Stagiaire';

        // Définir admin_status uniquement pour les admins
        // Stagiaires et Entreprises n'ont pas de statut admin (NULL)
        $adminStatus = null;
        if ($role === 'Admin') {
            $adminStatus = User::ADMIN_PENDING; // En attente de validation
        }

        $user = User::create([
            'name'             => $request->name,
            'email'            => $request->email,
            'email_verified_at' => now(),
            'password'         => Hash::make($request->password),
            'role_user'        => $role,
            'admin_status'     => $adminStatus,
            'is_super_admin'   => false, // Jamais super admin via inscription publique
        ]);

        event(new Registered($user));

        // Envoyer l'email de bienvenue uniquement pour Stagiaires et Entreprises.
        // Le Super Admin utilise un circuit d'authentification séparé.
        // Le try/catch garantit que l'inscription réussit même si l'envoi échoue
        // (SMTP mal configuré, serveur indisponible, credentials invalides, etc.)
        if ($user->isStagiaire() || $user->isEntreprise()) {
            try {
                $user->notify(new WelcomeNotification($role));
            } catch (\Throwable $e) {
                // L'email a échoué mais le compte est déjà créé → on journalise
                // sans interrompre l'inscription
                \Log::error('[BamaStages] Échec envoi email de bienvenue', [
                    'user_id' => $user->id,
                    'email'   => $user->email,
                    'role'    => $role,
                    'error'   => $e->getMessage(),
                ]);
            }
        }

        Auth::login($user);

        // Redirection selon le rôle
        if ($user->isStagiaire()) {
            return redirect()->route('stagiaire.dashboard');
        }

        if ($user->isEntreprise()) {
            return redirect()->route('entreprise.dashboard');
        }

        // Admin : toujours en attente après inscription → page d'attente
        if ($user->isAdmin()) {
            return redirect()->route('admin.pending');
        }

        // Fallback
        return redirect()->route('dashboard');
    }
}
