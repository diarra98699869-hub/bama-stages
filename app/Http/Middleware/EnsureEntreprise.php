<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protège les routes /entreprise/* :
 *  - L'utilisateur doit être connecté (géré par 'auth')
 *  - Il doit avoir le rôle 'Entreprise'
 */
class EnsureEntreprise
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Pas connecté → le middleware 'auth' gère déjà ça
        if (! $user) {
            return redirect()->route('login');
        }

        // Vérifier que l'utilisateur est une entreprise
        if (! $user->isEntreprise()) {
            // Si c'est un admin, rediriger vers l'interface admin
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            // Si c'est un stagiaire, rediriger vers l'interface stagiaire
            if ($user->isStagiaire()) {
                return redirect()->route('stagiaire.dashboard');
            }
            // Autre cas : accès interdit
            abort(403, 'Accès réservé aux entreprises.');
        }

        return $next($request);
    }
}