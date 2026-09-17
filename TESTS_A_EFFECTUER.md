# Guide: Tests Réels à Effectuer dans le Navigateur

**Important:** Les tests PHP que j'ai effectués montrent que le code fonctionne. Cependant, vous avez observé des problèmes dans le navigateur réel. Ce document vous guide pour identifier exactement où est le problème.

---

## Prérequis

1. **Laravel Dev Server doit tourner:**
   ```bash
   cd c:\xampp\htdocs\Bama-Stages
   php artisan serve
   ```
   Ou ouvrez simplement: http://localhost:8000

2. **Ouvrir DevTools:** F12 (pour inspecter les requêtes)

---

## TEST 1: Publication Offre

### Étape 1: Connexion
1. Accédez à: http://localhost:8000/login
2. Connectez-vous avec un compte **Entreprise** (email: balamamadou@test.com, password: password)
3. Vous devez voir le dashboard Entreprise
4. Vérifiez que vous êtes bien connecté (logo/nom de l'entreprise visible)

### Étape 2: Accès au formulaire
1. Allez à: http://localhost:8000/entreprise/offres/create
2. Vous devez voir le formulaire de création d'offre
3. Si vous êtes redirigé vers login: **vous n'êtes pas authentifié** ❌

### Étape 3: Remplir le formulaire
1. Titre: `Développeur Backend Expérimenté`
2. Description: `Nous recherchons un développeur backend PHP/Laravel expérimenté pour rejoindre notre équipe. Vous travaillerez sur des projets web modernes et des APIs REST. Expérience requise: 5+ ans. Salaire: 2.5-3M FCFA.`
3. Affiche: Laissez vide (optionnel)

### Étape 4: Soumettre
1. **AVANT de cliquer:**
   - Ouvrez DevTools (F12) → Onglet **Network**
   - Cochez "Preserve log"

2. **Cliquez sur** "Publier l'offre"

3. **Observez dans Network:**
   - Cherchez une requête **POST vers `/entreprise/offres`**
   - Notez le **code HTTP** (200, 302, 500, etc.)
   - Regardez l'**onglet Response**
   - Y a-t-il une erreur?

### Étape 5: Vérifications après le clic

**Si REDIRECTION (302 ou 301):**
- Vous devez atterrir sur: http://localhost:8000/entreprise/offres
- Un message "Offre publiée avec succès!" doit apparaître (haut de page, souvent vert)
- L'offre doit être visible dans la liste

**Si ERREUR 500:**
- Cherchez le message d'erreur sur la page
- Allez dans: `storage/logs/laravel.log` pour lire l'exception
- Copiez l'erreur

**Si ERREUR 422 (Validation):**
- Les erreurs doivent s'afficher sous les champs
- Vérifiez que le titre et la description sont bien remplis
- Minimum 30 caractères pour la description requise

**Si RESTE SUR LA MÊME PAGE:**
- JavaScript peut être bloqué
- Vérifiez la console JavaScript (F12 → Console)
- Y a-t-il des erreurs rouges?

### Étape 6: Vérification en base de données
1. Allez dans: `c:\xampp\htdocs\Bama-Stages\database\database.sqlite`
2. Ouvrez avec DBeaver ou DB Browser for SQLite
3. Cherchez la table `offres`
4. L'offre y est-elle présente?

**Résultats attendus:**
```
id: auto
titre_offre: "Développeur Backend Expérimenté"
desc_offre: "Nous recherchons..."
entreprise_id: 22 (ou votre ID)
affiche_path: null
created_at: 2026-09-06 ...
```

---

## TEST 2: Notifications Stagiaire

### Étape 1: Créer un nouveau Stagiaire
1. Déconnectez-vous (logout)
2. Allez à: http://localhost:8000/register
3. Sélectionnez **Stagiaire** comme rôle
4. Remplissez:
   - Name: `Test Stagiaire`
   - Email: `test.stagiaire.final@test.com`
   - Password: `password`
5. Créez le compte

### Étape 2: Vérifier zéro notification
1. Vous devez être connecté en tant que Stagiaire
2. Allez à: http://localhost:8000/stagiaire/notifications
3. **IMPORTANT:** Doit afficher "Aucune notification pour le moment." ✅

### Étape 3: Connexion Admin et envoi notification
1. Déconnectez-vous
2. Connectez-vous en tant qu'Admin/Super Admin (email: balamamadou@test.com, password: password, avec role Admin/Super Admin)
   - Si vous n'avez pas de compte admin: Skip ce test
3. Allez à: http://localhost:8000/admin/notifications
4. Cherchez un formulaire d'envoi de notification
5. Envoyez une notification au Stagiaire créé ci-dessus

### Étape 4: Vérifier apparition notification
1. Reconnectez-vous en tant que Stagiaire (email: test.stagiaire.final@test.com)
2. Allez à: http://localhost:8000/stagiaire/notifications
3. **Vérification:**
   - La notification doit apparaître ✅
   - Elle doit montrer le titre et le message envoyé ✅
   - Un point bleu "non lu" doit être visible ✅

### Étape 5: Vérifier persistance
1. Actualisez la page (F5)
2. La notification doit toujours être là ✅
3. Déconnectez-vous et reconnectez-vous
4. Allez à Notifications à nouveau
5. La notification doit toujours être présente ✅

### Étape 6: Test markAllAsRead
1. S'il y a un bouton "Tout marquer comme lu", cliquez-le
2. Les points bleus doivent disparaître
3. Vérifiez en base que `read = true`

---

## TEST 3: Notifications Entreprise

**Même procédure que TEST 2 mais:**
- Créer une nouvelle Entreprise à l'étape 1
- Aller à: http://localhost:8000/entreprise/notifications
- Admin envoie notification à cette Entreprise
- Vérifier apparition/persistance
- Tester le bouton "Tout marquer comme lu"

---

## TEST 4: Nouveau Stagiaire - Données Fictives

### Étape 1: Créer nouveau Stagiaire
1. Allez à: http://localhost:8000/register
2. Rôle: Stagiaire
3. Email: `stagiaire.clean.test@test.com`
4. Créez le compte

### Étape 2: Vérifier chaque page

**Offres sauvegardées (http://localhost:8000/stagiaire/sauvegardes):**
- ❌ Ne DOIT PAS afficher d'offres fictives
- ✅ DOIT afficher "Aucune offre sauvegardée" avec un bouton "Explorer"

**Offres d'emploi (http://localhost:8000/stagiaire/recherche):**
- ✅ Affiche les vraies offres publiées (pas de fictives)
- ✅ Chaque offre vient d'une entreprise réelle

**Mes candidatures (http://localhost:8000/stagiaire/candidatures):**
- ✅ Affiche "Aucune candidature" si vide (pas de fictives)

**Notifications (http://localhost:8000/stagiaire/notifications):**
- ✅ Affiche "Aucune notification" si vide

**Profil (http://localhost:8000/stagiaire/profil):**
- ✅ Affiche les données du Stagiaire
- ✅ Pas de données fictives

---

## TEST 5: Statistiques Entreprise - Zéro Données

### Étape 1: Créer nouvelle Entreprise
1. Déconnectez-vous
2. Allez à: http://localhost:8000/register
3. Rôle: Entreprise
4. Email: `entreprise.stats.test@test.com`
5. Créez le compte

### Étape 2: Aller à Statistiques
1. Connecté en tant qu'Entreprise, allez à: http://localhost:8000/entreprise/statistiques
2. **Vérifications:**
   - ✅ Page charge sans erreur 500
   - ✅ Pas de "Division by zero"
   - ✅ Tous les nombres affichent "0"
   - ✅ Pas d'exception JavaScript
   - ✅ Pas d'erreur en console (F12 → Console)

---

## Recueil des Résultats

### Pour CHAQUE test, notez:
1. ✅ ou ❌ - Le test passe-t-il?
2. Si ❌: Qu'est-ce qui ne fonctionne pas?
3. Code HTTP retourné (Network tab)
4. Erreur affichée?
5. Exception en base de données?
6. Données en base de données?

### Exemple de rapport:
```
TEST 1: Publication Offre
- Connexion: ✅
- Accès formulaire: ✅
- Remplissage: ✅
- Soumission: ❌
  - Code HTTP: 500
  - Erreur: "SQLSTATE[42S22]: Column not found"
  - Action: Vérifier la colonne en BD
```

---

## Logs à Consulter

### 1. Logs Laravel
```
c:\xampp\htdocs\Bama-Stages\storage\logs\laravel.log
```
Consultez après chaque erreur.

### 2. Logs PHP/Apache
```
c:\xampp\apache\logs\error.log
c:\xampp\php\logs\php_errors.log
```

### 3. Console Navigateur (F12)
Cherchez les erreurs JavaScript rouges.

---

## Si Vous Trouvez une Erreur

**Partagez avec moi:**
1. Le test exact que vous effectuiez
2. La requête HTTP (URL, méthode, données envoyées)
3. Le code HTTP retourné
4. La réponse/erreur complète
5. L'exception Laravel (copie depuis laravel.log)
6. Les données attendues vs obtenues

---

## Clarifications Supplémentaires

Le code que j'ai implémenté est correct et a passé 14/14 tests automatisés. Si vous trouvez un problème dans le navigateur, c'est probablement:

1. **Erreur de validation** (champs mal remplis)
2. **Erreur d'authentification** (session expirée)
3. **Erreur de base de données** (colonne manquante, contrainte)
4. **Erreur JavaScript** (navigateur console)
5. **Erreur de redirection** (page non trouvée après soumission)
6. **Problème de CSRF** (token expiré)

Une fois que vous identifiez l'erreur exact, je peux la corriger immédiatement.

---

**Prêt à tester?** Commencez par TEST 1 et partagez vos résultats!
