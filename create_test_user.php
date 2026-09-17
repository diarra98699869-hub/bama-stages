<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::create([
    'name' => 'Tech Solutions SARL',
    'email' => 'entreprise@example.com',
    'password' => bcrypt('password123'),
    'email_verified_at' => now(),
]);

// Créer quelques offres
$offres = [
    ['titre_offre' => 'Développeur Web Senior', 'desc_offre' => 'Nous recherchons un développeur web expérimenté en Laravel et Vue.js', 'entreprise_id' => $user->id],
    ['titre_offre' => 'Designer UI/UX', 'desc_offre' => 'Rejoinez notre équipe de design pour créer des interfaces modernes', 'entreprise_id' => $user->id],
    ['titre_offre' => 'Stagiaire Marketing', 'desc_offre' => 'Opportunité de stage en marketing digital et content creation', 'entreprise_id' => $user->id],
    ['titre_offre' => 'Assistant Commercial', 'desc_offre' => 'Assistance dans la gestion commerciale et relation client', 'entreprise_id' => $user->id],
];

foreach ($offres as $offre) {
    \App\Models\Offre::create($offre);
}

echo "Utilisateur créé avec succès! Email: entreprise@example.com, Mot de passe: password123\n";
