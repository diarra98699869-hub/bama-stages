<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestSmtpMail extends Command
{
    protected $signature = 'test:smtp-mail {email?}';
    protected $description = 'Tester l\'envoi email avec SMTP Mailtrap';

    public function handle()
    {
        $email = $this->argument('email') ?? 'mamadoubalama4@gmail.com';
        
        $this->info('╔════════════════════════════════════════════════════════════╗');
        $this->info('║     TEST ENVOI EMAIL AVEC LARAVEL MAIL - SMTP             ║');
        $this->info('╚════════════════════════════════════════════════════════════╝');
        $this->newLine();
        
        $this->info("📧 Email destinataire: $email");
        $this->info("📮 FROM: " . config('mail.from.address'));
        $this->info("🔧 MAILER: " . config('mail.default'));
        $this->info("   Host: " . config('mail.mailers.smtp.host'));
        $this->info("   Port: " . config('mail.mailers.smtp.port'));
        $this->info("   Encryption: " . config('mail.mailers.smtp.encryption'));
        $this->newLine();
        
        try {
            $this->info('📤 Tentative d\'envoi...');
            
            Mail::raw('Ceci est un email de test BamaStages!', function ($message) use ($email) {
                $message
                    ->to($email)
                    ->subject('Test Email BamaStages');
            });
            
            $this->info('✅ Email envoyé avec succès!');
            $this->newLine();
            $this->info('📍 Vérifie les logs sur: https://mailtrap.io/sending/email_logs');
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error('❌ ERREUR ENVOI EMAIL:');
            $this->error('Message: ' . $e->getMessage());
            $this->newLine();
            
            $this->info('🔍 Classe Erreur: ' . get_class($e));
            $this->info('🔍 Fichier: ' . $e->getFile() . ' (ligne ' . $e->getLine() . ')');
            
            return 1;
        }
    }
}
