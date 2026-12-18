<div align="center">

<img src="public/favicon.png" alt="Logo BamaStages" width="96" height="96" style="border-radius: 20px;" />

# BamaStages

### Plateforme digitale de mise en relation Stages & Entreprises au Mali

[![Production](https://img.shields.io/badge/Production-bama--stages.danayaplus.com-1447e6?style=for-the-badge&logo=googlechrome&logoColor=white)](https://bama-stages.danayaplus.com)
[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Responsive](https://img.shields.io/badge/Mobile-Ultra_Responsive-16a34a?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://bama-stages.danayaplus.com)

<p align="center">
  <a href="#-présentation-du-projet">Présentation</a> •
  <a href="#-architecture--stack-technique">Stack Technique</a> •
  <a href="#-espaces--fonctionnalités">Fonctionnalités</a> •
  <a href="#-améliorations--optimisations-majeures">Améliorations</a> •
  <a href="#-installation--déploiement">Installation</a>
</p>

</div>

---

## 🎯 Présentation du projet

**BamaStages** est une plateforme web professionnelle conçue pour fluidifier, centraliser et digitaliser le recrutement de stagiaires au **Mali** (Bamako et régions).  
Elle offre une expérience fluide sur ordinateur comme sur smartphone, réunissant en un seul écosystème les **étudiants/stagiaires**, les **entreprises partenaires** et l'**équipe d'administration**.

- **URL de production :** [https://bama-stages.danayaplus.com](https://bama-stages.danayaplus.com)
- **Public cible :** Étudiants, jeunes diplômés, DRH / recruteurs d'entreprises maliennes et administrateurs de la plateforme.

---

## 🏗️ Architecture & Stack Technique

| Couche | Technologies utilisées |
| :--- | :--- |
| **Backend** | Laravel 12 (PHP 8.2+), Architecture MVC, Eloquent ORM, Policies & Middlewares |
| **Frontend** | Blade, Bootstrap 5, Bootstrap Icons, Vite, CSS moderne responsive (`100dvh`, Mobile-First) |
| **Base de données** | MySQL (production cPanel) / SQLite (développement local) |
| **Authentification & Sécurité** | Laravel Breeze, Vérification d'email obligatoire (`MustVerifyEmail`), Protection CSRF, Hachage Bcrypt |
| **Emails & Notifications** | SMTP SSL/TLS sécurisé (port 465), notifications synchrones instantanées & notifications in-app |
| **Déploiement** | cPanel / o2switch (`.cpanel.yml`, `.htaccess`, assets Vite précompilés dans `public/build`) |

```mermaid
flowchart LR
    A[Visiteur / Candidat] -->|Inscription + Vérification Email| B[Espace Stagiaire]
    A -->|Inscription + Vérification Email| C[Espace Entreprise]
    B -->|Postule & Sauvegarde| D[(Offres & Candidatures)]
    C -->|Publie Offres & Planifie Entretiens| D
    E[Super Administrateur] -->|Supervision, Impersonation & Sécurité| B
    E -->|Modération & Validation Comptes| C
    E -->|Analytiques & Journal d'activité| D
```

---

## 👥 Espaces & Fonctionnalités

| Fonctionnalité | 🎓 Stagiaire | 🏢 Entreprise | 🛡️ Admin | 👑 Super Admin |
| :--- | :---: | :---: | :---: | :---: |
| Consultation & recherche avancée d'offres | ✅ | ✅ | ✅ | ✅ |
| Sauvegarde d'offres favorites | ✅ | — | — | — |
| Dépôt de candidatures (CV, lettre, statut) | ✅ | — | — | — |
| Publication, édition & gestion des offres | — | ✅ | ✅ | ✅ |
| Traitement des candidatures & entretiens | ✅ (suivi) | ✅ (gestion) | ✅ | ✅ |
| Messagerie intégrée & notifications | ✅ | ✅ | ✅ | ✅ |
| Tableau de bord analytique & statistiques | ✅ | ✅ | ✅ | ✅ |
| Changement de mot de passe personnel | ✅ | ✅ | ✅ | ✅ |
| Mode Nuit complet (haute lisibilité) | — | — | ✅ | ✅ |
| Validation des demandes d'administrateurs | — | — | — | ✅ |
| Impersonation (*Se connecter en tant que*) | — | — | — | ✅ |
| Activation / Désactivation de comptes en 1 clic | — | — | — | ✅ |
| Modification directe & réinitialisation email MDP | — | — | — | ✅ |

---

## 🚀 Améliorations & Optimisations majeures

Toutes les améliorations ci-dessous ont été réalisées **dans le strict respect de la logique métier d'origine** :

### 1. 🎨 Design classique professionnel, Logos officiels & Emails refondus
- **Logos officiels des partenaires maliens** intégrés dans la bande de confiance, la section *Partenaires* et les cartes d'offres récentes sur l'accueil : **Orange Mali**, **Bramali**, **Moov Africa / Sotelma**, **BMS**, **EDM-SA**, **Afribone** et **UNICEF**.
- **Refonte harmonisée de tout le parcours d'authentification** (`Connexion`, `Inscription`, `Vérification Email`) selon une charte graphique classique, claire et corporate (`#f4f7ff`, cartes blanches épurées, bleu royal `#1447e6`, logo officiel BamaStages).
- **Refonte complète des 3 templates d'emails** (*Vérification email*, *Bienvenue*, *Annonces Admin*) avec le **vrai logo BamaStages**, un design épuré compatible Gmail/Outlook/Apple Mail et les adresses officielles `bama-stages.danayaplus.com`.
- **Nettoyage visuel global** : suppression du double cadre bleu autour du logo `favicon.png` dans tous les layouts, menus latéraux, pages d'authentification et pied de page.

### 2. 📱 Ultra-responsivité Smartphone (Accueil, Sidebars & Tous les modules)
- **Page d'accueil mobile optimisée** : visibilité du logo blanc sur le hero, bouton **Connexion** direct dans la barre de navigation mobile, menu déroulant propre en carte blanche, barre de recherche structurée avec bouton *Rechercher*, boutons d'action *S'inscrire / Se connecter*, et refonte de la section *« Comment ça marche ? »* en cartes horizontales professionnelles.
- **Sidebars mobiles `100dvh` & Navigation basse** : barre de navigation fixe en bas d'écran dans les 3 espaces (**Stagiaire**, **Entreprise**, **Admin**), tiroirs latéraux adaptatifs (`min(295px, 84vw)`) avec fond flouté, bouton fermer tactile et bouton **Déconnexion** toujours visible (`safe-area`).
- **Optimisation complète des modules Stagiaire** : titre de page visible sur la topbar mobile, cartes KPI 2×2 aérées, recherche de stages et filtres pleine largeur, onglets Paramètres en barre horizontale défilable, aperçu PDF CV adapté mobile et champs `16px` anti-zoom iOS/Android.

### 3. 🔐 Sécurité renforcée & Vérification Email Anti-Bots
- **Vérification d'email obligatoire (`MustVerifyEmail`)** pour toute nouvelle inscription afin d'empêcher les faux comptes et bots malveillants, avec envoi SMTP synchrone immédiat et compteur anti-spam de 60 secondes.
- **Suppression de l'auto-inscription Administrateur** (côté formulaire et contrôleur) : seuls les comptes **Stagiaire** et **Entreprise** sont ouverts à l'inscription publique.
- **Correction critique PHP 8** sur `VerifyEmailNotification::toMail()` (résolution de l'erreur serveur 500 à la création de compte).

### 4. 👑 Pouvoirs complets du Super Administrateur & Gestion enrichie
- **Impersonation sécurisée** : connexion instantanée sur le compte de n'importe quel utilisateur (Stagiaire, Entreprise ou Admin) avec bandeau rouge persistant permettant de revenir en un clic à la session Super Admin.
- **Contrôle total des comptes** : activation/désactivation instantanée, modification directe du mot de passe dans la fiche utilisateur, réinitialisation avec envoi réel par email, et changement de mot de passe personnel dans les *Paramètres Admin*.
- **Vue détaillée Entreprises & Stagiaires en Admin** : onglets rapides (*Tous / Entreprises / Stagiaires* avec compteurs), recherche étendue (téléphone, ville, secteur, université), nombre d'offres/candidatures dans le tableau et fiche profil complète (secteur, téléphone, ville, adresse, effectif, site web, description, université, filière, compétences).

### 5. 🔄 Fiabilité du cycle des offres, Filtres & Notifications temps réel
- **Visibilité immédiate des offres** : correction du filtre de date d'inscription qui masquait les offres existantes aux nouveaux stagiaires — toutes les offres sont désormais visibles immédiatement dans tous les comptes.
- **Filtres 100 % fonctionnels** : branchement complet des filtres de recherche (*Domaine, Ville, Durée, Type*) et des filtres de statut dans *Mes candidatures*.
- **Notifications in-app en temps réel** : notification automatique de l'entreprise lors d'une nouvelle candidature, et du stagiaire lors d'une acceptation ou d'un refus.
- **Cohérence des données** : validation automatique de l'email pour les comptes créés par l'Admin et nettoyage des favoris (`OffreSauvegardee`) lors de la suppression d'une offre.

### 6. 🌙 Mode Nuit & Finitions Interface Admin
- **Refonte complète du contraste en Mode Nuit** sur l'ensemble des vues d'administration (titres, cartes, tableaux, formulaires, modales, journal d'activité).
- **Correction des icônes Bootstrap** manquantes dans le menu latéral (*Tableau de bord* et *Demandes admin*).

### 7. 📊 Jeu de données Soutenance & Déploiement Production
- Création du seeder `DemoSoutenanceSeeder` injectant un écosystème complet de démonstration à Bamako : **4 entreprises**, **5 stagiaires**, **8 offres de stage**, **10 candidatures**, **3 entretiens programmés**, échanges de messages et notifications.
- Correction de l'encodage UTF-16 LE → UTF-8 de `Candidature.php` et préparation complète au déploiement cPanel (`.htaccess`, `.cpanel.yml`, assets Vite précompilés).

---

## 💻 Installation & Déploiement

### Installation en local

```bash
# 1. Cloner le dépôt
git clone https://github.com/mbalama-lgtm/Bama-Stages.git
cd Bama-Stages

# 2. Installer les dépendances PHP
composer install

# 3. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 4. Créer le lien de stockage, migrer et injecter les données de démonstration
php artisan storage:link
php artisan migrate --seed
php artisan db:seed --class=DemoSoutenanceSeeder

# 5. Lancer le serveur local
php artisan serve
```

### Mise à jour en production (cPanel)

```bash
cd /home/vuxe8870/bama-stages.danayaplus.com
git pull origin main
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
```

---

## 📄 Licence

Projet développé dans un cadre académique et professionnel — **BamaStages Mali** © 2026. Tous droits réservés.
