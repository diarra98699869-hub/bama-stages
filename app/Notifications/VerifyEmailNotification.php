<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Notification de vérification d'email par code OTP à 6 chiffres — BamaStages.
 */
class VerifyEmailNotification extends VerifyEmail
{
    public function __construct(
        public readonly ?string $otp = null
    ) {}

    public function toMail($notifiable): MailMessage
    {
        $code = $this->otp ?? '000000';

        return (new MailMessage)
            ->subject("Votre code de vérification ({$code}) — BamaStages")
            ->markdown('emails.verify-email', [
                'user' => $notifiable,
                'otp'  => $code,
            ]);
    }
}
