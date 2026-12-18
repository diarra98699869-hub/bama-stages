<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class VerifyEmailController extends Controller
{
    use \App\Http\Controllers\RedirectsUsers;

    /**
     * Mark the authenticated user's email address as verified (legacy signed URL fallback).
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended($this->redirectToDashboard().'?verified=1');
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        return redirect()->intended($this->redirectToDashboard().'?verified=1');
    }

    /**
     * Vérifier l'adresse email via le code OTP à 6 chiffres.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended($this->redirectToDashboard());
        }

        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Veuillez saisir le code à 6 chiffres reçu par email.',
            'otp.digits'   => 'Le code de vérification doit contenir exactement 6 chiffres.',
        ]);

        $cacheKey = 'email_otp_' . $user->id;
        $record = Cache::get($cacheKey);

        if (!is_array($record) || empty($record['hash'])) {
            return back()->withErrors([
                'otp' => 'Ce code a expiré ou est introuvable. Cliquez sur « Renvoyer un nouveau code ».',
            ]);
        }

        if (($record['attempts'] ?? 0) >= 5) {
            Cache::forget($cacheKey);
            return back()->withErrors([
                'otp' => 'Trop de tentatives incorrectes. Veuillez demander un nouveau code.',
            ]);
        }

        if (!Hash::check($request->input('otp'), $record['hash'])) {
            $record['attempts'] = ($record['attempts'] ?? 0) + 1;
            Cache::put($cacheKey, $record, now()->addMinutes(15));

            return back()->withErrors([
                'otp' => 'Code OTP incorrect. Vérifiez votre boîte mail et réessayez.',
            ]);
        }

        Cache::forget($cacheKey);

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return redirect()->intended($this->redirectToDashboard())
            ->with('success', 'Votre adresse email a été vérifiée avec succès !');
    }
}
