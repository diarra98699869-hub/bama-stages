# AUDIT INTERFACE ENTREPRISE — DIAGNOSTIC

**Date:** 3 septembre 2026  
**Statut:** 🔴 PROBLÈMES TROUVÉS - EN COURS DE CORRECTION

---

## PROBLÈMES CRITIQUES TROUVÉS

### 1. 🔴 DASHBOARD: Stats fictives affichées

**Emplacement:** `app/Http/Controllers/EntrepriseController.php` ligne ~25

**Problème:**
```php
$stats = [
    'offres_total'    => $user->offres()->count(),
    'offres_actives'  => $user->offres()->count(),  // ← IDENTIQUE à offres_total!
    'offres_expirees' => 0,                           // ← TOUJOURS 0
    'candidatures'    => ...,
    'entretiens'      => 0,                           // ← TOUJOURS 0
    'recrutes'        => ...,
];
```

**Conséquence:** Interface affiche des données incorrectes (pas de distinction offres actives/expirées, aucun entretien affiché)

**Solution:** Calculer réellement les valeurs depuis BD

---

### 2. 🔴 PUBLIER OFFRE: Champs validés mais perdus

**Emplacement:** `app/Http/Controllers/EntrepriseController.php` ligne ~100

**Problème:**
- Formulaire valide 9 champs: `domaine`, `ville`, `duree`, `niveau`, `type_stage`, `date_limite`, `nb_places`, `missions`, `competences`, `avantages`
- **AUCUN de ces champs n'est sauvegardé en BD**
- Données perdues silencieusement

```php
$offre = new Offre();
$offre->entreprise_id = Auth::id();
$offre->titre_offre   = $request->titre_offre;  // ← Sauvegardé
$offre->desc_offre    = $request->desc_offre;    // ← Sauvegardé
// ❌ domaine, ville, duree, niveau, etc. JAMAIS assignés
$offre->save();
```

**Solution:** Soit supprimer les champs du formulaire, soit les ajouter au modèle/migration

---

### 3. 🟠 ACCEPTER/REJETER CANDIDATURE: N+1 Query

**Emplacement:** `app/Http/Controllers/EntrepriseController.php` lignes ~168, ~176

**Problème:**
```php
$c = Candidature::findOrFail($id);
abort_if($c->offre->entreprise_id !== Auth::id(), 403);  // ← Lazy load de offre!
```

À chaque appel, 2 queries au lieu de 1:
1. SELECT candidature WHERE id = ?
2. SELECT offre WHERE id = ?

**Solution:** Eager loading avec `with('offre')`

---

### 4. ⚠️ CANDIDATURES: Pas de validation du statut

**Emplacement:** `app/Http/Controllers/EntrepriseController.php` ligne ~150

**Problème:**
```php
if ($request->filled('statut')) {
    $query->where('statut_cand', $request->statut);  // ← Aucune validation!
}
```

Quelqu'un peut passer `?statut=anything` → Pas d'erreur 500 mais requête bizarre

**Solution:** Valider le statut est une valeur connue

---

## MENUS VÉRIFIÉS

| Menu | Statut | Problèmes |
|------|--------|----------|
| Tableau de bord | ⚠️ Partiellement | Stats fictives |
| Profil | ✅ OK | - |
| Publier offre | 🔴 Cassé | Champs validés mais perdus |
| Gérer offres | ✅ OK | - |
| Candidatures | ⚠️ Partiellement | N+1 queries, pas de validation |
| Recherche stagiaires | ✅ OK | - |
| Entretiens | ⚠️ Vide | Aucune implémentation |
| Messages | ✅ OK | Délégué à MessageController |
| Notifications | ⚠️ Vide | Aucune implémentation |
| Statistiques | ✅ OK | - |
| Paramètres | ✅ OK | - |

---

## TESTS BD VIDE

Tous les menus fonctionnent sans erreur 500 quand la BD est vide. ✅

---

## ÉTAPES DE CORRECTION

- [ ] Corriger stats fictives du dashboard
- [ ] Corriger perte de champs dans storeOffre()
- [ ] Optimiser N+1 queries
- [ ] Valider statut
- [ ] Implémenter ou nettoyer entretiens/notifications

