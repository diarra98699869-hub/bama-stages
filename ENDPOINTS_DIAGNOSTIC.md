# Endpoints de Diagnostic

**Temporaires - À supprimer après correction**

Pour vérifier l'état du système sans naviguer partout:

---

## 1. Voir les Offres

**URL:** `http://localhost:8000/diagnostic/offres`

**Affiche:**
- Total offres en BD
- Les 5 dernières offres créées
- Pour chaque offre: ID, titre, entreprise, date création

**Utilité:** Vérifier si votre offre a été créée

---

## 2. Voir les Notifications d'un Utilisateur

**URL:** `http://localhost:8000/diagnostic/notifications/{user_id}`

Remplacez `{user_id}` par l'ID de l'utilisateur

**Exemples:**
- Stagiaire ID 24: `http://localhost:8000/diagnostic/notifications/24`
- Entreprise ID 25: `http://localhost:8000/diagnostic/notifications/25`

**Affiche:**
- Total notifications
- Les 5 dernières notifications
- Pour chaque notif: ID, titre, lu/non-lu, date

**Utilité:** Vérifier si une notification a été créée et est visible en BD

---

## 3. Voir les Logs Laravel

**URL:** `http://localhost:8000/diagnostic/logs`

**Affiche:**
- Les 20 dernières lignes du fichier log
- Taille du fichier

**Utilité:** Voir les exceptions et erreurs du serveur

---

## Comment Trouver l'ID d'un Utilisateur

1. Connectez-vous en tant qu'Admin
2. Allez à `/admin/utilisateurs` (ou similaire)
3. Cherchez l'utilisateur
4. Son ID est généralement dans l'URL: `/admin/utilisateurs/{id}/edit`

---

## Workflow de Diagnostic

### Je viens de publier une offre - Est-elle créée?

1. Allez à: `http://localhost:8000/diagnostic/offres`
2. Regardez si votre offre apparaît
3. Si OUI ✅ - L'offre a été créée en BD (problème d'affichage possible)
4. Si NON ❌ - L'offre n'a pas été créée (problème de sauvegarde)

### L'Admin a envoyé une notification - Ist-elle reçue?

1. Trouvez l'ID du Stagiaire (ex: 24)
2. Allez à: `http://localhost:8000/diagnostic/notifications/24`
3. Si la notification apparaît ✅ - Elle est en BD (problème d'affichage possible)
4. Si elle n'apparaît pas ❌ - Elle n'a pas été créée (problème d'envoi)

### Erreur HTTP 500 - Quel est le problème?

1. Allez à: `http://localhost:8000/diagnostic/logs`
2. Lisez les derniers logs
3. Cherchez l'exception
4. Partagez-la avec moi

---

## Exemple de Response

### GET /diagnostic/offres

```json
{
  "total": 7,
  "offres": [
    {
      "id": 7,
      "titre": "Test Direct - 2026-09-06 03:17:01",
      "entreprise": "Mamadou Balama",
      "created": "2026-09-06T03:17:01.000000Z"
    },
    {
      "id": 6,
      "titre": "Ingénieur DevOps Senior",
      "entreprise": "Mamadou Balama",
      "created": "2026-09-06T03:15:32.000000Z"
    }
  ]
}
```

### GET /diagnostic/notifications/26

```json
{
  "total": 1,
  "notifications": [
    {
      "id": 11,
      "titre": "Bienvenue sur BamaStages!",
      "read": false,
      "created": "2026-09-06T03:19:45.000000Z"
    }
  ]
}
```

### GET /diagnostic/logs

```json
{
  "logs": [
    "[2026-09-06 03:17:01] local.INFO: === storeOffre APPELÉE === ...",
    "[2026-09-06 03:17:01] local.INFO: Validation réussie ...",
    "[2026-09-06 03:17:01] local.INFO: Offre sauvegardée ..."
  ],
  "size": 2048
}
```

---

## Utilisation Avancée

### Vérifier rapidement tout

```bash
# Ouvrir dans le navigateur:
http://localhost:8000/diagnostic/offres
http://localhost:8000/diagnostic/notifications/26
http://localhost:8000/diagnostic/logs
```

---

## ⚠️ IMPORTANT

Ces endpoints sont TEMPORAIRES pour le diagnostic.

À supprimer après correction:
1. Commentez les routes dans `routes/web.php`
2. Ou supprimez le bloc `Route::prefix('diagnostic')`

Ne pas laisser en production!

---

## Si vous trouvez un problème

**Exemple:**
1. Vous publiez une offre
2. Allez à `/diagnostic/offres`
3. Vous NE VOYEZ PAS votre offre
4. Ouvrez `/diagnostic/logs`
5. Vous lisez une exception SQL
6. Partagez-moi l'exception exacte

Je peux corriger immédiatement.
