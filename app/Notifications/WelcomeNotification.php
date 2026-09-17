<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Email de bienvenue BamaStages.
 *
 * Envoyé automatiquement après l'inscription d'un Stagiaire ou d'une Entreprise.
 * N'est PAS envoyé aux comptes Admin (circuit séparé).
 *
 * Utilise l'envoi synchrone (pas de queue) pour fonctionner sur XAMPP
 * sans avoir besoin de démarrer un worker.
 * En production, ajoutez "implements ShouldQueue" + "use Queueable"
 * pour ne pas bloquer la réponse HTTP.
 */
class WelcomeNotification extends Notification
{
    public function __construct(
        private readonly string $role
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $dashboardUrl = match ($this->role) {
            'Entreprise' => route('entreprise.dashboard'),
            default      => route('stagiaire.dashboard'),
        };

        return (new MailMessage)
            ->subject('Bienvenue sur BamaStages 🎉 — Votre compte est prêt !')
            ->markdown('emails.welcome', [
                'user'         => $notifiable,
                'role'         => $this->role,
                'dashboardUrl' => $dashboardUrl,
            ]);
    }
}
