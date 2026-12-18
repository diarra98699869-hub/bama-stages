<?php

namespace Database\Seeders;

use App\Models\Candidature;
use App\Models\Entretien;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Offre;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSoutenanceSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('demo1234');

        // 1. Entreprises (Bamako, Mali)
        $entreprisesData = [
            [
                'name' => 'Orange Mali SA',
                'email' => 'rh@orangemali-demo.ml',
                'telephone' => '+223 20 70 00 00',
                'ville' => 'Bamako',
                'secteur' => 'Télécommunications & Digital',
                'adresse' => 'Hamdallaye ACI 2000, Immeuble Orange, Bamako',
                'site_web' => 'https://www.orangemali.com',
                'nb_employes' => '500+',
                'description' => 'Leader des télécommunications et des services financiers mobiles (Orange Money) au Mali. Nous formons chaque année les jeunes talents numériques.',
            ],
            [
                'name' => 'BDM-SA Mali',
                'email' => 'recrutement@bdm-demo.ml',
                'telephone' => '+223 20 22 20 50',
                'ville' => 'Bamako',
                'secteur' => 'Banque & Finance',
                'adresse' => 'Avenue Modibo Keïta, Quartier du Fleuve, Bamako',
                'site_web' => 'https://www.bdm-sa.com',
                'nb_employes' => '250-500',
                'description' => 'Banque de Développement du Mali — acteur majeur du financement de l’économie nationale et de la transformation bancaire digitale.',
            ],
            [
                'name' => 'TechMali Solutions',
                'email' => 'contact@techmali-demo.ml',
                'telephone' => '+223 76 45 89 10',
                'ville' => 'Bamako',
                'secteur' => 'Développement Web, Mobile & Cloud',
                'adresse' => 'Badalabougou Est, Rue 125, Bamako',
                'site_web' => 'https://techmali.ml',
                'nb_employes' => '20-50',
                'description' => 'ESN malienne spécialisée en développement Laravel, applications mobiles Flutter, cybersécurité et hébergement cloud.',
            ],
            [
                'name' => 'Moov Africa Malitel',
                'email' => 'rh@malitel-demo.ml',
                'telephone' => '+223 20 21 52 80',
                'ville' => 'Bamako',
                'secteur' => 'Réseaux & Télécommunications',
                'adresse' => 'Avenue de la Liberté, ACI 2000, Bamako',
                'site_web' => 'https://www.moov-africa.ml',
                'nb_employes' => '500+',
                'description' => 'Opérateur historique de télécommunications au Mali, offrant des stages immersifs en ingénierie réseau, fibre optique et marketing.',
            ],
        ];

        $entreprises = [];
        foreach ($entreprisesData as $e) {
            $entreprises[$e['email']] = User::updateOrCreate(
                ['email' => $e['email']],
                array_merge($e, [
                    'password' => $password,
                    'role_user' => 'Entreprise',
                    'email_verified_at' => now(),
                ])
            );
        }

        // 2. Stagiaires (Étudiants Maliens)
        $stagiairesData = [
            [
                'name' => 'Aminata Diallo',
                'email' => 'aminata@etudiant-demo.ml',
                'telephone' => '+223 70 24 55 18',
                'ville' => 'Bamako',
                'universite' => 'USTTB — Faculté des Sciences et Techniques (FST)',
                'filiere' => 'Génie Logiciel',
                'niveau' => 'Licence 3',
                'disponibilite' => 'Immédiate (3 à 6 mois)',
                'competences' => 'PHP, Laravel, JavaScript, Tailwind CSS, MySQL, Git',
                'experiences' => 'Projet de fin de cycle : application web de gestion académique en Laravel 12.',
                'biographie' => 'Étudiante passionnée par le développement web full-stack et la conception d’interfaces modernes.',
            ],
            [
                'name' => 'Ibrahim Koné',
                'email' => 'ibrahim@etudiant-demo.ml',
                'telephone' => '+223 76 88 12 40',
                'ville' => 'Bamako',
                'universite' => 'ENI-ABT (École Nationale d’Ingénieurs)',
                'filiere' => 'Réseaux & Télécommunications',
                'niveau' => 'Master 1',
                'disponibilite' => 'Dès le mois prochain (6 mois)',
                'competences' => 'Cisco CCNA, Linux, Fibre Optique, Sécurité Réseau, Python',
                'experiences' => 'Stage d’observation de 2 mois en maintenance réseau et administration serveurs.',
                'biographie' => 'Élève-ingénieur rigoureux orienté infrastructures télécoms et cybersécurité.',
            ],
            [
                'name' => 'Fatoumata Traoré',
                'email' => 'fatoumata@etudiant-demo.ml',
                'telephone' => '+223 79 33 61 05',
                'ville' => 'Bamako',
                'universite' => 'FSEG — Université des Sciences Sociales et de Gestion',
                'filiere' => 'Finance & Contrôle de Gestion',
                'niveau' => 'Master 2',
                'disponibilite' => 'Immédiate (6 mois)',
                'competences' => 'Analyse financière, Excel avancé, Sage Comptabilité, Audit, Power BI',
                'experiences' => 'Assistante comptable stagiaire en cabinet d’expertise à Bamako (3 mois).',
                'biographie' => 'Diplômante en Master 2 Finance recherchant un stage pré-emploi dans le secteur bancaire.',
            ],
            [
                'name' => 'Moussa Coulibaly',
                'email' => 'moussa@etudiant-demo.ml',
                'telephone' => '+223 66 19 42 77',
                'ville' => 'Bamako',
                'universite' => 'TechnoLAB-ISTA',
                'filiere' => 'Marketing Digital & Communication',
                'niveau' => 'Licence 3',
                'disponibilite' => 'Immédiate (3 mois)',
                'competences' => 'Community Management, Meta Ads, Canva, Figma, SEO, Rédaction web',
                'experiences' => 'Gestion des réseaux sociaux pour une PME locale de commerce électronique.',
                'biographie' => 'Créatif et orienté résultats, spécialisé dans la croissance digitale au Mali.',
            ],
            [
                'name' => 'Sékou Sangaré',
                'email' => 'sekou@etudiant-demo.ml',
                'telephone' => '+223 74 50 91 22',
                'ville' => 'Bamako',
                'universite' => 'INTEC Sup Bamako',
                'filiere' => 'Systèmes d’Information & Data',
                'niveau' => 'Master 1',
                'disponibilite' => 'Immédiate (4 à 6 mois)',
                'competences' => 'SQL, Python, Power BI, Laravel, API REST, Analyse de données',
                'experiences' => 'Création de tableaux de bord de suivi des ventes pour une entreprise de distribution.',
                'biographie' => 'Passionné par la valorisation des données et l’automatisation des processus métiers.',
            ],
        ];

        $stagiaires = [];
        foreach ($stagiairesData as $s) {
            $stagiaires[$s['email']] = User::updateOrCreate(
                ['email' => $s['email']],
                array_merge($s, [
                    'password' => $password,
                    'role_user' => 'Stagiaire',
                    'email_verified_at' => now(),
                ])
            );
        }

        // 3. Offres de stage réalistes
        $offresData = [
            [
                'entreprise' => 'contact@techmali-demo.ml',
                'titre_offre' => 'Stage Développeur Full-Stack Laravel / Tailwind CSS',
                'desc_offre' => "Lieu : Badalabougou, Bamako | Durée : 3 à 6 mois | Indemnité : 75 000 FCFA/mois.\n\nMissions :\n- Participer au développement d’applications web Laravel 12 pour nos clients locaux.\n- Intégrer des interfaces modernes et responsives en Tailwind CSS / Alpine.js.\n- Rédiger des tests et participer aux revues de code.\n\nProfil recherché : Licence 3 / Master en Informatique ou Génie Logiciel.",
            ],
            [
                'entreprise' => 'rh@orangemali-demo.ml',
                'titre_offre' => 'Stage Ingénieur Réseaux & Sécurité Télécoms',
                'desc_offre' => "Lieu : ACI 2000, Bamako | Durée : 6 mois | Indemnité : 100 000 FCFA/mois.\n\nMissions :\n- Superviser les équipements cœur de réseau et liaisons fibre optique.\n- Participer aux audits de sécurité et à la détection d’incidents.\n- Documenter les architectures techniques.\n\nProfil recherché : Master 1/2 Réseaux & Télécoms (ENI-ABT, FST ou équivalent).",
            ],
            [
                'entreprise' => 'recrutement@bdm-demo.ml',
                'titre_offre' => 'Stage Assistant Contrôle de Gestion & Analyse Financière',
                'desc_offre' => "Lieu : Quartier du Fleuve, Bamako | Durée : 6 mois | Indemnité : 85 000 FCFA/mois.\n\nMissions :\n- Suivi budgétaire mensuel et élaboration de tableaux de bord financiers.\n- Analyse des écarts et appui au reporting de la direction financière.\n- Maîtrise souhaitée d’Excel avancé et des normes SYSCOHADA.\n\nProfil recherché : Master 1/2 Finance, Comptabilité ou Contrôle de Gestion.",
            ],
            [
                'entreprise' => 'rh@orangemali-demo.ml',
                'titre_offre' => 'Stage Chargé(e) de Marketing Digital & Community Management',
                'desc_offre' => "Lieu : ACI 2000, Bamako | Durée : 3 à 6 mois | Indemnité : 80 000 FCFA/mois.\n\nMissions :\n- Animer les communautés digitales et planifier les campagnes social media.\n- Analyser les performances (taux d’engagement, conversions) et proposer des optimisations.\n- Collaborer avec l’équipe créative sur les visuels.\n\nProfil recherché : Licence 3 / Master Marketing Digital ou Communication.",
            ],
            [
                'entreprise' => 'contact@techmali-demo.ml',
                'titre_offre' => 'Stage Data Analyst & Business Intelligence (Power BI / SQL)',
                'desc_offre' => "Lieu : Badalabougou, Bamako | Durée : 4 à 6 mois | Indemnité : 75 000 FCFA/mois.\n\nMissions :\n- Collecter, nettoyer et modéliser les données commerciales clients.\n- Concevoir des tableaux de bord interactifs sur Power BI.\n- Automatiser les rapports hebdomadaires en Python / SQL.\n\nProfil recherché : Master 1/2 Data, Statistiques ou Systèmes d’Information.",
            ],
            [
                'entreprise' => 'rh@malitel-demo.ml',
                'titre_offre' => 'Stage Technicien Support IT & Administration Systèmes Linux',
                'desc_offre' => "Lieu : ACI 2000, Bamako | Durée : 4 mois | Indemnité : 70 000 FCFA/mois.\n\nMissions :\n- Assurer le support utilisateurs niveau 1 et 2.\n- Administrer les postes de travail, serveurs Linux et sauvegardes.\n- Participer au déploiement de nouveaux outils internes.\n\nProfil recherché : BTS / Licence 3 Informatique ou Administration Systèmes.",
            ],
            [
                'entreprise' => 'recrutement@bdm-demo.ml',
                'titre_offre' => 'Stage Développeur Intégration API & Services Bancaires Mobiles',
                'desc_offre' => "Lieu : Quartier du Fleuve, Bamako | Durée : 6 mois | Indemnité : 90 000 FCFA/mois.\n\nMissions :\n- Développer et sécuriser des API REST pour les services de banque à distance.\n- Rédiger la documentation technique et tester les flux de transactions.\n\nProfil recherché : Licence 3 / Master Génie Logiciel.",
            ],
            [
                'entreprise' => 'rh@malitel-demo.ml',
                'titre_offre' => 'Stage Designer UI/UX & Maquettage Web/Mobile (Figma)',
                'desc_offre' => "Lieu : ACI 2000, Bamako | Durée : 3 mois | Indemnité : 65 000 FCFA/mois.\n\nMissions :\n- Concevoir les wireframes et prototypes interactifs sur Figma.\n- Améliorer l’ergonomie mobile des portails clients.\n\nProfil recherché : Licence / Master Design Numérique ou Multimédia.",
            ],
        ];

        $offres = [];
        foreach ($offresData as $o) {
            $ent = $entreprises[$o['entreprise']];
            $offres[] = Offre::firstOrCreate(
                [
                    'entreprise_id' => $ent->id,
                    'titre_offre' => $o['titre_offre'],
                ],
                [
                    'desc_offre' => $o['desc_offre'],
                ]
            );
        }

        // 4. Candidatures (mix acceptee, en_attente, rejetee)
        $candDefs = [
            ['aminata@etudiant-demo.ml', 0, Candidature::STATUT_ACCEPTEE],
            ['aminata@etudiant-demo.ml', 6, Candidature::STATUT_EN_ATTENTE],
            ['ibrahim@etudiant-demo.ml', 1, Candidature::STATUT_ACCEPTEE],
            ['ibrahim@etudiant-demo.ml', 5, Candidature::STATUT_EN_ATTENTE],
            ['fatoumata@etudiant-demo.ml', 2, Candidature::STATUT_ACCEPTEE],
            ['moussa@etudiant-demo.ml', 3, Candidature::STATUT_EN_ATTENTE],
            ['moussa@etudiant-demo.ml', 7, Candidature::STATUT_REJETEE],
            ['sekou@etudiant-demo.ml', 4, Candidature::STATUT_ACCEPTEE],
            ['sekou@etudiant-demo.ml', 0, Candidature::STATUT_EN_ATTENTE],
            ['fatoumata@etudiant-demo.ml', 4, Candidature::STATUT_REJETEE],
        ];

        $candidatures = [];
        foreach ($candDefs as [$stagEmail, $offreIdx, $statut]) {
            $stag = $stagiaires[$stagEmail];
            $offre = $offres[$offreIdx];
            $candidatures[] = Candidature::updateOrCreate(
                [
                    'stagiaire_id' => $stag->id,
                    'offre_id' => $offre->id,
                ],
                [
                    'statut_cand' => $statut,
                ]
            );
        }

        // 5. Entretiens planifiés
        $entretiensDefs = [
            [
                'cand' => $candidatures[0], // Aminata chez TechMali
                'date' => now()->addDays(2)->format('Y-m-d'),
                'heure' => '10:00:00',
                'type' => 'presentiel',
                'lieu' => 'TechMali Solutions, Badalabougou Est, Rue 125, Bamako',
                'notes' => 'Entretien technique Laravel + présentation de votre projet de fin de cycle.',
                'statut' => 'planifie',
            ],
            [
                'cand' => $candidatures[2], // Ibrahim chez Orange Mali
                'date' => now()->addDays(4)->format('Y-m-d'),
                'heure' => '14:30:00',
                'type' => 'visio',
                'lieu' => 'https://meet.google.com/bama-stage-demo',
                'notes' => 'Échange avec le responsable infrastructures réseaux.',
                'statut' => 'planifie',
            ],
            [
                'cand' => $candidatures[4], // Fatoumata chez BDM-SA
                'date' => now()->subDays(1)->format('Y-m-d'),
                'heure' => '09:30:00',
                'type' => 'presentiel',
                'lieu' => 'Siège BDM-SA, Avenue Modibo Keïta, Bamako',
                'notes' => 'Entretien RH validé avec succès.',
                'statut' => 'effectue',
            ],
        ];

        foreach ($entretiensDefs as $ed) {
            $c = $ed['cand'];
            $offre = $c->offre;
            Entretien::firstOrCreate(
                [
                    'candidature_id' => $c->id,
                    'entreprise_id' => $offre->entreprise_id,
                    'stagiaire_id' => $c->stagiaire_id,
                ],
                [
                    'poste' => $offre->titre_offre,
                    'date_entretien' => $ed['date'],
                    'heure_entretien' => $ed['heure'],
                    'type' => $ed['type'],
                    'lieu' => $ed['lieu'],
                    'notes' => $ed['notes'],
                    'statut' => $ed['statut'],
                ]
            );
        }

        // 6. Messages de démonstration
        $c0 = $candidatures[0];
        if (Message::where('candidature_id', $c0->id)->count() === 0) {
            Message::create([
                'sender_id' => $c0->offre->entreprise_id,
                'receiver_id' => $c0->stagiaire_id,
                'candidature_id' => $c0->id,
                'content' => 'Bonjour Aminata, votre profil Laravel nous a beaucoup plu ! Nous avons planifié un entretien technique dans nos locaux à Badalabougou.',
                'read' => true,
            ]);
            Message::create([
                'sender_id' => $c0->stagiaire_id,
                'receiver_id' => $c0->offre->entreprise_id,
                'candidature_id' => $c0->id,
                'content' => 'Bonjour, merci beaucoup pour votre retour ! Je confirme ma disponibilité pour l’entretien à 10h00.',
                'read' => false,
            ]);
        }

        // 7. Notifications de démonstration
        if (Notification::where('user_id', $c0->stagiaire_id)->count() === 0) {
            Notification::create([
                'user_id' => $c0->stagiaire_id,
                'titre' => 'Candidature acceptée !',
                'message' => 'TechMali Solutions a accepté votre candidature pour le poste « Stage Développeur Full-Stack Laravel / Tailwind CSS ».',
                'type' => 'success',
                'sender' => 'TechMali Solutions',
                'read' => false,
            ]);
        }

        $this->command?->info('✓ Données de démonstration Soutenance Bama-Stages injectées avec succès (4 entreprises, 5 stagiaires, 8 offres, 10 candidatures, 3 entretiens).');
    }
}
