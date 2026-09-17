<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protège les routes /admin/* :
 *  - L'utilisateur doit être connecté (géré par 'auth')
 *  - Il doit avoir le rôle 'Admin'
 *  - Il doit être Super Admin OU avoir admin_status = 'approved'
 *
 * Si l'admin est en attente → redirige vers la page d'attente.
 * Si l'admin est rejeté ou que le rôle est autre → 403.
 */
class EnsureAdminApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Pas connecté → le middleware 'auth' gère déjà ça, mais on sécurise
        if (! $user) {
            return redirect()->route('login');
        }

        // Pas un Admin du tout → accès interdit
        if (! $user->isAdmin()) {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        // Super Admin → accès immédiat, aucune vérification supplémentaire
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Admin en attente → page d'information, pas d'accès
        if ($user->isPendingAdmin()) {
            // On autorise uniquement la route admin.pending pour éviter la boucle
            if ($request->routeIs('admin.pending')) {
                return $next($request);
            }
            return redirect()->route('admin.pending');
        }

        // Admin rejeté → 403 explicite
        if ($user->isRejectedAdmin()) {
            abort(403, 'Votre demande d\'administration a été refusée.');
        }

        // Admin approuvé → accès complet
        if ($user->isApprovedAdmin()) {
            return $next($request);
        }

        // Cas inattendu (admin_status NULL non super admin) → refus
        abort(403, 'Accès non autorisé.');
    }
}
