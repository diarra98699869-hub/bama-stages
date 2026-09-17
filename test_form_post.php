<?php
/**
 * SIMULATION EXACTE: Formulaire POST publication offre
 * Reproduit exactement ce qu'un navigateur envoie
 */
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Offre;

echo "═══════════════════════════════════════════════════════════════\n";
echo "  SIMULATION EXACTE: Formulaire Publication Offre\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

// Étape 1: Obtenir une entreprise
$entreprise = User::where('role_user', 'Entreprise')->first();
if (!$entreprise) {
    echo "❌ Aucune entreprise\n";
    exit(1);
}

echo "1. Entreprise: {$entreprise->name} (ID: {$entreprise->id})\n";

// Étape 2: Authentifier
Auth::login($entreprise);
echo "2. Authentification: ✅\n";

// Étape 3: Créer une requête qui reproduit EXACTEMENT le formulaire Blade
$request = Request::create(
    '/entreprise/offres',
    'POST',
    [
        '_token'      => app('Illuminate\Encryption\Encrypter')->encrypt(session()->token()),
        'titre_offre' => 'Développeur Web Full Stack - Test Real Form',
        'desc_offre'  => 'Nous recherchons un développeur web full stack expérimenté pour rejoindre notre équipe de développement. Vous travaillerez sur des projets modernes avec PHP/Laravel en backend et Vue.js en frontend. Expérience requise: 5+ ans. Salaire: 2.5-3M FCFA/an. Durée: CDI ou stage 6 mois.',
        'affiche'     => null, // Pas de fichier pour ce premier test
    ],
    [],
    [],
    ['CONTENT_TYPE' => 'application/x-www-form-urlencoded']
);

echo "3. Requête créée:\n";
echo "   - URL: POST /entreprise/offres\n";
echo "   - Titre: " . $request->input('titre_offre') . "\n";
echo "   - Desc length: " . strlen($request->input('desc_offre')) . "\n";
echo "   - Auth ID: " . Auth::id() . "\n";
echo "   - CSRF Token: " . substr($request->input('_token'), 0, 20) . "...\n\n";

// Étape 4: Appeler le contrôleur
echo "4. Appel du contrôleur storeOffre()...\n";

try {
    $request->setUserResolver(function () use ($entreprise) {
        return $entreprise;
    });
    
    $controller = app('App\\Http\\Controllers\\EntrepriseController');
    $response = $controller->storeOffre($request);
    
    echo "   ✅ Contrôleur exécuté sans exception\n";
    echo "   - Response type: " . class_basename($response) . "\n";
    
    if (method_exists($response, 'getTargetUrl')) {
        echo "   - Redirection: " . $response->getTargetUrl() . "\n";
    }
    
} catch (\Illuminate\Validation\ValidationException $e) {
    echo "   ❌ ERREUR VALIDATION:\n";
    foreach ($e->errors() as $field => $errors) {
        foreach ($errors as $error) {
            echo "      - $field: $error\n";
        }
    }
    exit(1);
    
} catch (\Exception $e) {
    echo "   ❌ EXCEPTION: " . $e->getMessage() . "\n";
    echo "   - File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo "   - Type: " . get_class($e) . "\n";
    
    // Trace les lignes du projet
    $trace = $e->getTrace();
    foreach (array_slice($trace, 0, 5) as $t) {
        if (isset($t['file']) && strpos($t['file'], 'app/') !== false) {
            echo "   - " . basename($t['file']) . ":" . $t['line'] . " {$t['function']}()\n";
        }
    }
    exit(1);
}

// Étape 5: Vérifier en BD
echo "\n5. Vérification en base de données...\n";

$lastOffre = Offre::where('entreprise_id', $entreprise->id)
    ->latest()
    ->first();

if ($lastOffre) {
    echo "   ✅ Offre trouvée en BD:\n";
    echo "      - ID: {$lastOffre->id}\n";
    echo "      - Titre: {$lastOffre->titre_offre}\n";
    echo "      - Entreprise: {$lastOffre->entreprise_id}\n";
    echo "      - Créée: {$lastOffre->created_at}\n";
} else {
    echo "   ❌ Aucune offre trouvée en BD!\n";
}

// Étape 6: Vérifier les logs
echo "\n6. Vérification logs...\n";
$logFile = storage_path('logs/laravel.log');
if (file_exists($logFile)) {
    $lines = array_slice(file($logFile), -5);
    foreach ($lines as $line) {
        $line = trim($line);
        if (strpos($line, 'storeOffre') !== false || strpos($line, 'Validation') !== false) {
            echo "   - " . substr($line, 0, 100) . "\n";
        }
    }
} else {
    echo "   ⚠️ Pas de fichier log\n";
}

// Étape 7: Test 2 - Avec description trop courte (< 30 chars)
echo "\n\n7. TEST VALIDATION: Description < 30 caractères\n";
echo "   ────────────────────────────────────────────\n";

$request2 = Request::create(
    '/entreprise/offres',
    'POST',
    [
        '_token'      => app('Illuminate\Encryption\Encrypter')->encrypt(session()->token()),
        'titre_offre' => 'Test court',
        'desc_offre'  => 'Trop court',  // Seulement 10 chars, min 30
    ]
);

$request2->setUserResolver(function () use ($entreprise) {
    return $entreprise;
});

try {
    $controller = app('App\\Http\\Controllers\\EntrepriseController');
    $response = $controller->storeOffre($request2);
    echo "   ❌ Devrait avoir échoué la validation!\n";
} catch (\Illuminate\Validation\ValidationException $e) {
    echo "   ✅ Validation échouée correctement:\n";
    foreach ($e->errors() as $field => $errors) {
        foreach ($errors as $error) {
            echo "      - $field: $error\n";
        }
    }
}

// Étape 8: Test 3 - Avec titre manquant
echo "\n8. TEST VALIDATION: Titre manquant\n";
echo "   ────────────────────────────────────────────\n";

$request3 = Request::create(
    '/entreprise/offres',
    'POST',
    [
        '_token'      => app('Illuminate\Encryption\Encrypter')->encrypt(session()->token()),
        'titre_offre' => '',  // Vide
        'desc_offre'  => 'Une description valide qui fait plus de 30 caractères, la limite requise.',
    ]
);

$request3->setUserResolver(function () use ($entreprise) {
    return $entreprise;
});

try {
    $controller = app('App\\Http\\Controllers\\EntrepriseController');
    $response = $controller->storeOffre($request3);
    echo "   ❌ Devrait avoir échoué la validation!\n";
} catch (\Illuminate\Validation\ValidationException $e) {
    echo "   ✅ Validation échouée correctement:\n";
    foreach ($e->errors() as $field => $errors) {
        foreach ($errors as $error) {
            echo "      - $field: $error\n";
        }
    }
}

echo "\n═══════════════════════════════════════════════════════════════\n";
echo "  RÉSUMÉ\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "✅ Tous les tests ont été exécutés\n";
echo "\nSi TEST 1 a créé une offre en BD:\n";
echo "   → Le formulaire fonctionne (au moins en PHP)\n";
echo "\nSi TEST 1 a échoué:\n";
echo "   → La cause est identifiée ci-dessus\n";
echo "\nTests 2 & 3 valident que la validation fonctionne\n";
