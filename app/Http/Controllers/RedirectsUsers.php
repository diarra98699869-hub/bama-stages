<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

trait RedirectsUsers
{
    /**
     * Redirige l'utilisateur vers son dashboard approprié selon son rôle
     */
    protected function redirectToDashboard()
    {
        $user = Auth::user();
        
        if (!$user) {
            return route('dashboard');
        }

        if ($user->isAdmin()) {
            if ($user->isSuperAdmin() || $user->isApprovedAdmin()) {
                return route('admin.dashboard');
            }
            if ($user->isPendingAdmin()) {
                return route('admin.pending');
            }
        }

        if ($user->isStagiaire()) {
            return route('stagiaire.dashboard');
        }

        if ($user->isEntreprise()) {
            return route('entreprise.dashboard');
        }

        return route('dashboard');
    }
}