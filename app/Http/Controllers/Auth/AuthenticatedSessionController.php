<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        try {
            $request->authenticate();
        } catch (ValidationException $e) {
            return redirect()->route('login')
                ->withInput([])
                ->withErrors($e->errors());
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // ── Admin ──────────────────────────────────────────────────
        if ($user->isAdmin()) {
            if ($user->isSuperAdmin() || $user->isApprovedAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            if ($user->isPendingAdmin()) {
                return redirect()->route('admin.pending');
            }

            if ($user->isRejectedAdmin()) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withInput([])
                    ->withErrors([
                        'email' => 'Votre demande d\'administration a été refusée. Contactez le support.',
                    ]);
            }
        }

        // Stagiaire : redirection vers le dashboard stagiaire
        if ($user->isStagiaire()) {
            return redirect()->intended(route('stagiaire.dashboard'));
        }

        // Entreprise : redirection vers le dashboard entreprise
        if ($user->isEntreprise()) {
            return redirect()->intended(route('entreprise.dashboard'));
        }

        // Fallback pour les autres rôles (normalement pas atteint)
        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
