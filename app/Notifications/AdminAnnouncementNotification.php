<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Notification d'annonce envoyée par l'administrateur.
 * Utilisée par AdminController::sendNotification() pour contacter
 * les stagiaires, les entreprises, ou tous les utilisateurs.
 *
 * Envoi synchrone (sans queue) pour XAMPP.
 * En production : ajouter "implements ShouldQueue" + "use Queueable".
 */
class AdminAnnouncementNotification extends Notification
{
    public function __construct(
        private readonly string $titre,
        private readonly string $message,
        private readonly string $type,    // info | success | warning | danger
        private readonly string $sender   // nom de l'admin expéditeur
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $subjects = [
            'info'    => '📢 Annonce BamaStages',
            'success' => '✅ Bonne nouvelle — BamaStages',
            'warning' => '⚠️ Information importante — BamaStages',
            'danger'  => '🚨 Message urgent — BamaStages',
        ];

        $subject = ($subjects[$this->type] ?? '📢 Annonce BamaStages')
                   . ' : ' . $this->titre;

        return (new MailMessage)
            ->subject($subject)
            ->markdown('emails.announcement', [
                'destinataire' => $notifiable,
                'titre'        => $this->titre,
                'corps'        => $this->message,
                'type'         => $this->type,
                'sender'       => $this->sender,
            ]);
    }
}
