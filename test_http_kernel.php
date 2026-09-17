<?php
/**
 * TEST HTTP VIA KERNEL - Simule exactement une requête HTTP POST
 * Sans besoin du serveur web
 */
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

echo "═══════════════════════════════════════════════════════════════\n";
echo "  TEST HTTP VIA KERNEL - Publication Offre\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

// ═══════════════════════════════════════════════════════════════
// ÉTAPE 1: Créer une requête POST simulée
// ═══════════════════════════════════════════════════════════════
echo "1. Création requête POST /entreprise/offres...\n";

$request = \Illuminate\Http\Request::create(
    '/entreprise/offres',
    'POST',
    [
        '_token'      => csrf_token(),
        'titre_offre' => 'Développeur Backend PHP/Laravel',
        'desc_offre'  => 'Nous recherchons un développeur backend expérimenté en PHP et Laravel pour rejoindre notre équipe. Vous travaillerez sur des APIs REST modernes et des services backend scalables. Expérience requise: 5+ ans.',
    ]
);

echo "   ✅ Requête créée\n";
echo "   - URL: POST /entreprise/offres\n";
echo "   - Titre: " . $request->input('titre_offre') . "\n";
echo "   - Desc length: " . strlen($request->input('desc_offre')) . "\n\n";

// ═══════════════════════════════════════════════════════════════
// ÉTAPE 2: Authentifier comme Entreprise
// ═══════════════════════════════════════════════════════════════
echo "2. Authentification...\n";

$user = \App\Models\User::where('role_user', 'Entreprise')->first();
if (!$user) {
    echo "   ❌ Aucune entreprise trouvée\n";
    exit(1);
}

echo "   ✅ Entreprise: {$user->name} (ID: {$user->id})\n";

// Authentifier
\Illuminate\Support\Facades\Auth::guard('web')->login($user);
$request->setUserResolver(function () use ($user) {
    return $user;
});

echo "\n";

// ═══════════════════════════════════════════════════════════════
// ÉTAPE 3: Traiter la requête via le kernel
// ═══════════════════════════════════════════════════════════════
echo "3. Traitement via kernel...\n";

try {
    $response = $kernel->handle($request);
    
    echo "   ✅ Requête traitée\n";
    echo "   - Status: " . $response->getStatusCode() . "\n";
    
    if ($response->getStatusCode() === 302 || $response->getStatusCode() === 301) {
        echo "   - Redirection vers: " . $response->headers->get('Location') . "\n";
    }
    
} catch (\Illuminate\Validation\ValidationException $e) {
    echo "   ❌ ERREUR VALIDATION:\n";
    foreach ($e->errors() as $field => $errors) {
        foreach ($errors as $error) {
            echo "      - $field: $error\n";
        }
    }
    echo "\n";
    exit(1);
    
} catch (\Exception $e) {
    echo "   ❌ EXCEPTION: " . $e->getMessage() . "\n";
    echo "   - File: " . basename($e->getFile()) . ":" . $e->getLine() . "\n";
    echo "   - Type: " . class_basename($e) . "\n";
    
    // Afficher trace pertinente
    $trace = $e->getTrace();
    foreach (array_slice($trace, 0, 3) as $t) {
        if (isset($t['function'])) {
            echo "   - {$t['function']}()\n";
        }
    }
    exit(1);
}

echo "\n";

// ═══════════════════════════════════════════════════════════════
// ÉTAPE 4: Vérifier que l'offre a été créée en BD
// ═══════════════════════════════════════════════════════════════
echo "4. Vérification BD...\n";

$offre = \App\Models\Offre::where('titre_offre', 'Développeur Backend PHP/Laravel')
    ->where('entreprise_id', $user->id)
    ->first();

if ($offre) {
    echo "   ✅ OFFRE CRÉÉE EN BD:\n";
    echo "      - ID: {$offre->id}\n";
    echo "      - Titre: {$offre->titre_offre}\n";
    echo "      - Entreprise: {$offre->entreprise_id}\n";
    echo "      - Créée: {$offre->created_at}\n";
    echo "\n✅ LE FORMULAIRE FONCTIONNE CORRECTEMENT!\n";
} else {
    echo "   ❌ OFFRE INTROUVABLE EN BD\n";
    echo "   Même après traitement via kernel!\n";
    echo "\n❌ LE FORMULAIRE N'A PAS CRÉÉ L'OFFRE\n";
    exit(1);
}

// ═══════════════════════════════════════════════════════════════
// ÉTAPE 5: Test avec validation échouée
// ═══════════════════════════════════════════════════════════════
echo "\n\n5. TEST VALIDATION: Description trop courte...\n";

$request2 = \Illuminate\Http\Request::create(
    '/entreprise/offres',
    'POST',
    [
        '_token'      => csrf_token(),
        'titre_offre' => 'Short',
        'desc_offre'  => 'Trop court',  // < 30 chars
    ]
);
$request2->setUserResolver(function () use ($user) {
    return $user;
});

try {
    $response2 = $kernel->handle($request2);
    echo "   ⚠️ Pas d'erreur de validation!\n";
} catch (\Illuminate\Validation\ValidationException $e) {
    echo "   ✅ Validation échouée correctement:\n";
    foreach ($e->errors() as $field => $errors) {
        foreach ($errors as $error) {
            echo "      - $field: $error\n";
        }
    }
}

echo "\n═══════════════════════════════════════════════════════════════\n";
echo "  TEST TERMINÉ\n";
echo "═══════════════════════════════════════════════════════════════\n";
