# BamaStages — Plateforme de Gestion de Stages au Mali

**BamaStages** est une plateforme web développée avec **Laravel 12** qui met en relation les étudiants/stagiaires et les entreprises de référence au Mali (Bamako et régions).

- **Site en ligne :** https://bama-stages.danayaplus.com

---

## Espaces disponibles

- **Espace Stagiaire :** recherche et sauvegarde d'offres de stage, dépôt de candidatures (CV / lettre), suivi des entretiens, messagerie et gestion du profil.
- **Espace Entreprise :** publication et gestion des offres de stage, suivi des candidatures reçues, planification d'entretiens, messagerie et notifications.
- **Espace Administration & Super Administrateur :** tableau de bord analytique, validation des demandes d'administrateurs, gestion des utilisateurs, offres, candidatures, journal d'activité, mode nuit et paramètres de sécurité.

---

## Journal des améliorations et corrections récentes

### 1. Déploiement & Stabilité technique
- Préparation complète pour l'hébergement en production cPanel (`.htaccess`, `.cpanel.yml`, assets Vite compilés dans `public/build`).
- Correction de l'encodage UTF-16 LE → UTF-8 du modèle `Candidature.php` et correction des caractères accentués.
- Nettoyage de la racine du projet et configuration de l'envoi d'emails SMTP synchrone.

### 2. Données de démonstration (Soutenance)
- Ajout du seeder `database/seeders/DemoSoutenanceSeeder.php` avec des données réalistes de Bamako :
  - **4 entreprises** (Orange Mali SA, TechMali Solutions, BDM-SA Mali, Moov Africa Malitel)
  - **5 stagiaires**, **8 offres de stage**, **10 candidatures** (acceptées, en attente, refusées), **3 entretiens programmés**, messages et notifications.

### 3. Ultra-responsivité Smartphone & Corrections UX
- Ajout d'une **barre de navigation mobile fixe en bas d'écran** dans les 3 espaces (Admin, Entreprise, Stagiaire).
- Champs de saisie optimisés mobile (`16px`, hauteur `48px`) pour éviter le zoom automatique sur iOS et Android.
- Correction du blocage de défilement (`overflow: hidden`) sur la page de connexion mobile.
- Correction du bouton de fermeture inversé et des badges dans le menu latéral Admin mobile.
- Correction des liens **« À propos »** (redirigés vers `#why`) et suppression d'un attribut `id` dupliqué sur le pied de page.

### 4. Identité visuelle, Logos partenaires & Design classique professionnel
- Intégration des **7 logos officiels** de partenaires au Mali (`Orange Mali`, `Bramali`, `Moov Africa / Sotelma`, `BMS`, `EDM-SA`, `Afribone`, `UNICEF`) dans la bande de confiance, la section Partenaires et les cartes d'offres récentes sur l'accueil.
- Refonte des pages d'authentification (**Connexion**, **Inscription**, **Vérification Email**) selon une charte graphique classique, claire et professionnelle (`#f4f7ff`, cartes blanches, bleu `#1447e6`, logo officiel BamaStages).
- Suppression du double cadre bleu autour du logo `favicon.png` dans tous les layouts, menus latéraux et pages d'authentification.

### 5. Sécurité & Vérification d'email anti-bots
- Activation de la **vérification d'email obligatoire** (`MustVerifyEmail`) pour tout nouveau compte créé afin de bloquer les bots et fausses inscriptions.
- Envoi immédiat de l'email de vérification à l'inscription et compteur anti-spam de 60 secondes sur le bouton de renvoi.

### 6. Pouvoirs du Super Administrateur & Mots de passe
- **Impersonation (« Se connecter en tant que »)** : le Super Admin peut prendre la main sur n'importe quel compte (Stagiaire, Entreprise ou Admin) avec un bandeau fixe permettant de revenir en un clic à son compte Super Admin.
- **Activation / Désactivation** d'un compte en un clic depuis la liste des utilisateurs.
- **Modification directe du mot de passe** d'un utilisateur dans la fiche Admin + **réinitialisation avec envoi réel par email**.
- **Changement de mot de passe personnel** disponible dans les paramètres de sécurité du compte Admin (en plus des espaces Stagiaire et Entreprise).

### 7. Mode Nuit & Icônes Admin
- Correction complète du **contraste en mode nuit** sur toutes les pages de gestion Admin (titres, textes, tableaux, formulaires, modales, journal d'activité).
- Remplacement des icônes Bootstrap manquantes dans le menu latéral Admin (*Tableau de bord* et *Demandes admin*).

---

## Installation locale

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
php artisan db:seed --class=DemoSoutenanceSeeder
php artisan serve
```
