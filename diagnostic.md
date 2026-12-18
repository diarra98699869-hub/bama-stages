# Diagnostic Bama-Stages

## État initial
- Les migrations ont déjà été vérifiées/exécutées avec succès avant cette reprise.
- Le seeder a déjà créé le compte Super Admin avec succès.
- Le fichier login.blade.php avait été commencé mais l'analyse n'était pas terminée.
- Aucune modification de structure de base de données n'a été faite dans cette reprise.

## Vérification Super Admin
- Compte existant : [email défini dans SUPER_ADMIN_EMAIL]
- Rôle : Admin
- Statut : approved
- Super admin : true
- Mot de passe : [défini dans SUPER_ADMIN_PASSWORD — ne jamais stocker en clair]
- La vérification côté application a été contrôlée sans modifier la structure de la base.

## Problèmes corrigés

### 1) Formulaire de connexion / inscription : valeurs perdues après validation
Problème : les champs email du login et de l'inscription ne conservaient pas la valeur saisie après une erreur de validation, ce qui rendait le formulaire peu usable et cassait le comportement attendu par Laravel sur les anciens champs.
Correction : ajout de `value="{{ old('email') }}"` sur les inputs email et retour de `autocomplete="email"`.
Pourquoi : cela permet de réafficher l'email saisi sans toucher à la structure DB ni au flux d'authentification.

### 2) Publication d'offre : validation côté contrôleur incohérente avec le schéma existant
Problème : le contrôleur `EntrepriseController::storeOffre()` exigeait des champs (`domaine`, `ville`, `duree`, `niveau`, `type_stage`, etc.) que la table `offres` actuelle ne contient pas.
Correction : les règles de validation ont été rendues compatibles avec le schéma actuel et donc non bloquantes pour les champs inexistants dans la base.
Pourquoi : il s'agit d'un correctif fonctionnel sans migration ni modification de structure.

### 3) Candidature / postulation
Vérification : les formulaires de candidature déjà présents utilisent bien le routeur `stagiaire.postuler` avec `@csrf` et ne nécessitent pas de modification de structure de table.
Statut : conforme à la base actuelle, aucune altération de la logique n'a été nécessaire.

## Fichiers non touchés
- Messagerie
- Menus généraux
- Structure de base de données

## À suivre
- Contrôler le parcours complet du Super Admin dans l'interface admin après validation du compte.
- Vérifier les accès par rôle selon les règles `Stagiaire`, `Entreprise`, `Admin` et `Super Admin`.
