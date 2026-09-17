<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protège les routes /stagiaire/* :
 *  - L'utilisateur doit être connecté (géré par 'auth')
 *  - Il doit avoir le rôle 'Stagiaire'
 */
class EnsureStagiaire
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Pas connecté → le middleware 'auth' gère déjà ça
        if (! $user) {
            return redirect()->route('login');
        }

        // Vérifier que l'utilisateur est un stagiaire
        if (! $user->isStagiaire()) {
            // Si c'est un admin, rediriger vers l'interface admin
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            // Si c'est une entreprise, rediriger vers l'interface entreprise
            if ($user->isEntreprise()) {
                return redirect()->route('entreprise.dashboard');
            }
            // Autre cas : accès interdit
            abort(403, 'Accès réservé aux stagiaires.');
        }

        return $next($request);
    }
}