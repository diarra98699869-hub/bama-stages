<?php
/**
 * Test direct d'envoi d'email Gmail SMTP
 * Exécute avec: php test_email_send.php
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Message;

echo "🧪 TEST ENVOI EMAIL GMAIL SMTP\n";
echo "════════════════════════════════════════\n\n";

echo "📧 Configuration SMTP:\n";
echo "  MAIL_MAILER: " . config('mail.mailer') . "\n";
echo "  MAIL_HOST: " . config('mail.host') . "\n";
echo "  MAIL_PORT: " . config('mail.port') . "\n";
echo "  MAIL_USERNAME: " . config('mail.username') . "\n";
echo "  MAIL_ENCRYPTION: " . config('mail.encryption') . "\n";
echo "  MAIL_FROM_ADDRESS: " . config('mail.from.address') . "\n\n";

try {
    echo "📤 Envoi test email à: mamadoubalama4@gmail.com\n";
    
    Mail::raw('Ceci est un email de test BamaStages!', function (Message $message) {
        $message->to('mamadoubalama4@gmail.com')
                ->subject('🧪 Test Email BamaStages');
    });
    
    echo "✅ EMAIL ENVOYÉ AVEC SUCCÈS!\n";
    echo "Vérifie ta boîte Gmail dans 5-10 secondes.\n";
    
} catch (\Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "\nDétails:\n";
    echo $e->getTraceAsString() . "\n";
}

echo "\n════════════════════════════════════════\n";
?>
