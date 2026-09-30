# Configuration du Favicon BamaStages

## 📋 Description

Le favicon (icône affichée dans l'onglet du navigateur) a été configuré pour afficher le logo BamaStages au lieu du logo Laravel par défaut.

## 📁 Où placer le logo

**Chemin exact :** `public/favicon.png`

**Nom exact :** `favicon.png` (avec l'extension `.png`)

## 📝 Fichiers modifiés

Les balises suivantes ont été ajoutées dans le `<head>` de chaque layout Blade :

```html
<!-- Favicon -->
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
```

**Layouts modifiés :**
- `resources/views/layouts/app.blade.php`
- `resources/views/layouts/guest.blade.php`
- `resources/views/layouts/bootstrap.blade.php`
- `resources/views/layouts/dashboard.blade.php`
- `resources/views/layouts/home.blade.php`
- `resources/views/layouts/stagiaire.blade.php`
- `resources/views/layouts/entreprise.blade.php`
- `resources/views/layouts/admin.blade.php`

## 🎯 Fonctionnalité

La balise `{{ asset('favicon.png') }}` génère automatiquement :
- En **développement local** : `http://localhost:8000/favicon.png`
- En **production** : `https://bamastages.ml/favicon.png` (ou votre domaine)

## ✅ Prochaines étapes

1. Créer ou obtenir votre logo BamaStages en **PNG** (format optimal pour favicon)
2. Le placer exactement à : **`public/favicon.png`**
3. Le fichier doit être :
   - Format PNG
   - Carré (e.g., 32×32px, 64×64px, 128×128px)
   - Optimisé pour les petits rendus
4. Vider le cache du navigateur (Ctrl+Shift+Del) ou forcer un hard-refresh (Ctrl+F5)
5. Le favicon s'affichera dans tous les onglets du site

## 📌 Notes

- L'ancien fichier `public/favicon.png.jpeg` ne sera plus utilisé
- Aucune modification du design ou de la fonctionnalité
- Le favicon s'applique automatiquement à **tous les onglets et sections** du site
- Cache du navigateur : Peut prendre jusqu'à 24h avant la disparition complète du vieux favicon

---

*Configuration complétée le 30 septembre 2026*
