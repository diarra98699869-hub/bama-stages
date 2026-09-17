<?php
/**
 * TEST HTTP RÉEL avec cURL
 * Simule une vraie requête HTTP navigateur
 */

echo "═══════════════════════════════════════════════════════════════\n";
echo "  TEST HTTP RÉEL avec cURL\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

// Configuration
$baseUrl = 'http://localhost:8000';

// Step 1: Vérifier que le serveur est accessible
echo "1. Vérification serveur...\n";
$ch = curl_init($baseUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_COOKIEJAR, '/tmp/cookies_test.txt');

$response = curl_exec($ch);
if ($response === false) {
    echo "   ❌ Serveur non accessible\n";
    echo "   Assurez-vous que: php artisan serve est lancé\n";
    echo "   Ou que: php -S localhost:8000 fonctionne\n";
    exit(1);
}
curl_close($ch);
echo "   ✅ Serveur accessible\n\n";

// Step 2: Récupérer la page de connexion pour obtenir le CSRF token
echo "2. Récupération token CSRF...\n";
$ch = curl_init($baseUrl . '/login');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, '/tmp/cookies_test.txt');
curl_setopt($ch, CURLOPT_COOKIEFILE, '/tmp/cookies_test.txt');

$html = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200) {
    echo "   ❌ Impossible d'accéder au login (HTTP $httpCode)\n";
    exit(1);
}

if (preg_match('/<input[^>]*name="_token"[^>]*value="([^"]*)"/', $html, $matches)) {
    $loginToken = $matches[1];
    echo "   ✅ Token trouvé: " . substr($loginToken, 0, 20) . "...\n\n";
} else {
    echo "   ❌ Token CSRF non trouvé\n";
    exit(1);
}

// Step 3: Se connecter
echo "3. Connexion Entreprise...\n";
$ch = curl_init($baseUrl . '/login');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    '_token'   => $loginToken,
    'email'    => 'mamadoubalama@test.com',
    'password' => 'password',
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, '/tmp/cookies_test.txt');
curl_setopt($ch, CURLOPT_COOKIEFILE, '/tmp/cookies_test.txt');
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 302 || $httpCode === 301) {
    echo "   ✅ Connexion réussie (HTTP $httpCode)\n\n";
} else {
    echo "   ⚠️ Code HTTP: $httpCode\n";
    if (strpos($response, 'These credentials') !== false) {
        echo "   ❌ Identifiants incorrects\n";
        exit(1);
    }
}

// Step 4: Accéder au formulaire de création d'offre
echo "4. Accès au formulaire...\n";
$ch = curl_init($baseUrl . '/entreprise/offres/create');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, '/tmp/cookies_test.txt');
curl_setopt($ch, CURLOPT_COOKIEFILE, '/tmp/cookies_test.txt');

$html = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    echo "   ✅ Formulaire accessible (HTTP 200)\n";
    
    if (preg_match('/<input[^>]*name="_token"[^>]*value="([^"]*)"/', $html, $matches)) {
        $formToken = $matches[1];
        echo "   ✅ Token formulaire: " . substr($formToken, 0, 20) . "...\n\n";
    } else {
        echo "   ❌ Token CSRF du formulaire non trouvé\n";
        exit(1);
    }
} else if ($httpCode === 302) {
    echo "   ⚠️ Redirection (HTTP 302) - Peut-être pas authentifié\n";
    exit(1);
} else if ($httpCode === 403) {
    echo "   ❌ Accès interdit (HTTP 403)\n";
    exit(1);
} else {
    echo "   ❌ Code HTTP inattendu: $httpCode\n";
    exit(1);
}

// Step 5: Soumettre le formulaire
echo "5. Soumission du formulaire...\n";

$ch = curl_init($baseUrl . '/entreprise/offres');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    '_token'      => $formToken,
    'titre_offre' => 'Développeur Web Junior - Test cURL',
    'desc_offre'  => 'Nous recherchons un développeur web junior pour rejoindre notre équipe de développement. Vous travaillerez sur des projets web modernes avec Laravel et Vue.js. Expérience: 1+ an. Salaire: 1.5-2M FCFA.',
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, '/tmp/cookies_test.txt');
curl_setopt($ch, CURLOPT_COOKIEFILE, '/tmp/cookies_test.txt');
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
curl_setopt($ch, CURLOPT_HEADER, true);  // Include headers in response

$response = curl_exec($ch);
$info = curl_getinfo($ch);
$httpCode = $info['http_code'];
curl_close($ch);

echo "   HTTP Code: $httpCode\n";

if ($httpCode === 302 || $httpCode === 301) {
    $redirectUrl = null;
    if (preg_match('/Location: (.+)/i', $response, $matches)) {
        $redirectUrl = trim($matches[1]);
    }
    echo "   ✅ Redirection vers: " . ($redirectUrl ? $redirectUrl : 'N/A') . "\n";
    echo "   ✅ Formulaire soumis avec succès!\n\n";
    
    // Step 6: Vérifier que l'offre existe en BD
    echo "6. Vérification en base de données...\n";
    
    require __DIR__ . '/vendor/autoload.php';
    $app = require __DIR__ . '/bootstrap/app.php';
    $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    
    $offre = \App\Models\Offre::where('titre_offre', 'Développeur Web Junior - Test cURL')
        ->first();
    
    if ($offre) {
        echo "   ✅ Offre trouvée en BD:\n";
        echo "      - ID: {$offre->id}\n";
        echo "      - Titre: {$offre->titre_offre}\n";
        echo "      - Créée: {$offre->created_at}\n";
    } else {
        echo "   ❌ Offre INTROUVABLE en BD!\n";
    }
    
} else if ($httpCode === 422) {
    echo "   ❌ Erreur de validation (HTTP 422)\n";
    echo "   Réponse:\n";
    
    // Extraire le body
    $parts = explode("\r\n\r\n", $response, 2);
    if (isset($parts[1])) {
        $body = $parts[1];
        echo "   " . substr($body, 0, 500) . "\n";
    }
    
} else if ($httpCode === 500) {
    echo "   ❌ Erreur serveur (HTTP 500)\n";
    echo "   Consultez storage/logs/laravel.log\n";
    
} else if ($httpCode === 403) {
    echo "   ❌ Accès interdit (HTTP 403)\n";
    echo "   Vous n'avez peut-être pas les permissions\n";
    
} else {
    echo "   ❌ Code HTTP inattendu: $httpCode\n";
    echo "   Réponse (premiers 300 chars):\n";
    $parts = explode("\r\n\r\n", $response, 2);
    if (isset($parts[1])) {
        echo "   " . substr($parts[1], 0, 300) . "\n";
    }
}

echo "\n═══════════════════════════════════════════════════════════════\n";
echo "Test HTTP cURL terminé\n";
echo "═══════════════════════════════════════════════════════════════\n";

// Cleanup
@unlink('/tmp/cookies_test.txt');
