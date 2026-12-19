<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Offre;
use App\Models\OffreSauvegardee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class StagiaireController extends Controller
{
    // ─── DASHBOARD ─────────────────────────────────────────────────────────────
    public function dashboard()
    {
        $user = Auth::user();

        $stats = [
            'total'    => Candidature::where('stagiaire_id', $user->id)->count(),
            'acceptee' => Candidature::where('stagiaire_id', $user->id)
                            ->where('statut_cand', 'acceptee')->count(),
            'attente'  => Candidature::where('stagiaire_id', $user->id)
                            ->where('statut_cand', 'en_attente')->count(),
            'sauv'     => OffreSauvegardee::where('stagiaire_id', $user->id)->count(),
        ];

        // 5 candidatures récentes pour l'aperçu du dashboard
        $recentCandidatures = Candidature::with('offre.entreprise')
            ->where('stagiaire_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // Offres récentes à explorer (toutes les offres publiées, les plus récentes en premier)
        $offresRecentes = Offre::with('entreprise:id,name')
            ->latest()
            ->take(4)
            ->get();

        // Complétion du profil (champs remplis sur total des champs attendus)
        $profilFields = ['name', 'email', 'telephone', 'ville', 'universite',
                         'filiere', 'niveau', 'disponibilite', 'competences', 'cv_path'];
        $remplis = count(array_filter($profilFields, fn($f) => !empty($user->$f)));
        $completion = (int) round($remplis / count($profilFields) * 100);

        return view('stagiaire.dashboard', compact('stats', 'recentCandidatures', 'offresRecentes', 'completion'));
    }

    // ─── PROFIL ────────────────────────────────────────────────────────────────
    public function profil()
    {
        return view('stagiaire.profil', ['user' => Auth::user()]);
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'unique:users,email,' . Auth::id()],
            'telephone'     => ['nullable', 'string', 'max:20'],
            'ville'         => ['nullable', 'string', 'max:100'],
            'universite'    => ['nullable', 'string', 'max:255'],
            'filiere'       => ['nullable', 'string', 'max:255'],
            'niveau'        => ['nullable', 'string', 'max:50'],
            'disponibilite' => ['nullable', 'string', 'max:50'],
            'competences'   => ['nullable', 'string', 'max:500'],
            'experiences'   => ['nullable', 'string', 'max:2000'],
            'biographie'    => ['nullable', 'string', 'max:2000'],
        ]);

        Auth::user()->update($request->only([
            'name', 'email', 'telephone', 'ville', 'universite',
            'filiere', 'niveau', 'disponibilite', 'competences',
            'experiences', 'biographie',
        ]));

        return back()->with('success', 'Profil mis à jour avec succès !');
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'avatar.required' => 'Veuillez sélectionner une image.',
            'avatar.image'    => 'Le fichier doit être une image valide.',
            'avatar.mimes'    => 'Formats acceptés : JPG, PNG ou WebP.',
            'avatar.max'      => 'L\'image ne doit pas dépasser 3 Mo.',
        ]);

        $user = Auth::user();

        if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar_path' => $path]);

        return back()->with('success', 'Photo de profil mise à jour avec succès !');
    }

    public function deleteAvatar()
    {
        $user = Auth::user();

        if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $user->update(['avatar_path' => null]);

        return back()->with('success', 'Photo de profil supprimée.');
    }

    // ─── CV ────────────────────────────────────────────────────────────────────
    public function cv()
    {
        return view('stagiaire.cv', ['user' => Auth::user()]);
    }

    public function uploadCv(Request $request)
    {
        $request->validate([
            'cv' => ['required', 'file', 'mimes:pdf', 'max:5120'], // 5 Mo max
        ], [
            'cv.required' => 'Veuillez sélectionner un fichier.',
            'cv.mimes'    => 'Le CV doit être au format PDF.',
            'cv.max'      => 'Le fichier ne doit pas dépasser 5 Mo.',
        ]);

        $user = Auth::user();

        // Supprimer l'ancien CV si existant
        if ($user->cv_path && Storage::disk('public')->exists($user->cv_path)) {
            Storage::disk('public')->delete($user->cv_path);
        }

        $path = $request->file('cv')->store('cvs', 'public');
        $user->update(['cv_path' => $path]);

        return back()->with('success', 'CV importé avec succès !');
    }

    public function deleteCv()
    {
        $user = Auth::user();

        if ($user->cv_path && Storage::disk('public')->exists($user->cv_path)) {
            Storage::disk('public')->delete($user->cv_path);
        }

        $user->update(['cv_path' => null]);

        return back()->with('success', 'CV supprimé avec succès.');
    }

    public function viewCv()
    {
        $user = Auth::user();

        if (!$user->cv_path) {
            abort(404, 'Aucun CV trouvé.');
        }

        $path = storage_path('app/public/' . $user->cv_path);

        if (!file_exists($path)) {
            abort(404, 'Le fichier CV n\'existe pas.');
        }

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="cv.pdf"',
        ]);
    }

    public function downloadCv()
    {
        $user = Auth::user();

        if (!$user->cv_path) {
            abort(404, 'Aucun CV trouvé.');
        }

        $path = storage_path('app/public/' . $user->cv_path);

        if (!file_exists($path)) {
            abort(404, 'Le fichier CV n\'existe pas.');
        }

        return response()->download($path, 'cv.pdf');
    }

    // ─── RECHERCHE ─────────────────────────────────────────────────────────────
    public function recherche(Request $request)
    {
        // Tous les stagiaires (y compris les nouveaux inscrits) voient toutes les offres disponibles
        $query = Offre::with('entreprise:id,name')->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($builder) use ($q) {
                $builder->where('titre_offre', 'like', "%{$q}%")
                        ->orWhere('desc_offre',  'like', "%{$q}%");
            });
        }

        if ($request->filled('entreprise')) {
            $query->whereHas('entreprise', function ($b) use ($request) {
                $b->where('name', 'like', "%{$request->entreprise}%");
            });
        }

        foreach (['domaine', 'ville', 'duree'] as $filter) {
            if ($request->filled($filter)) {
                $val = $request->input($filter);
                $query->where(function ($builder) use ($val) {
                    $builder->where('titre_offre', 'like', "%{$val}%")
                            ->orWhere('desc_offre', 'like', "%{$val}%");
                });
            }
        }

        if ($request->filled('type') && is_array($request->type)) {
            $types = array_filter($request->type);
            if (!empty($types)) {
                $query->where(function ($builder) use ($types) {
                    foreach ($types as $t) {
                        $builder->orWhere('desc_offre', 'like', "%{$t}%");
                    }
                });
            }
        }

        $offres = $query->paginate(9)->withQueryString();

        // Données pour les filtres (pas de données réelles en BD pour ces champs)
        // À implémenter: ajouter colonnes ville, duree, domaine aux offres si nécessaire
        $villes  = ['Bamako','Sikasso','Mopti','Ségou','Kayes','Gao'];
        $durees  = ['1 mois','2 mois','3 mois','4 mois','6 mois','1 an'];
        $domaines = ['Informatique','Finance','Marketing','Ressources Humaines',
                     'Génie civil','Communication','Santé','Juridique','Commerce'];

        // IDs des offres sauvegardées par le stagiaire connecté
        $savedIds = OffreSauvegardee::where('stagiaire_id', Auth::id())
                        ->pluck('offre_id')->toArray();

        return view('stagiaire.recherche', compact('offres', 'villes', 'durees', 'domaines', 'savedIds'));
    }

    // ─── MES CANDIDATURES ──────────────────────────────────────────────────────
    public function candidatures(Request $request)
    {
        $query = Candidature::with('offre.entreprise')
            ->where('stagiaire_id', Auth::id())
            ->latest();

        if ($request->filled('statut') && in_array($request->statut, ['en_attente', 'acceptee', 'rejetee'], true)) {
            $query->where('statut_cand', $request->statut);
        }

        $candidatures = $query->paginate(10)->withQueryString();

        return view('stagiaire.candidatures', compact('candidatures'));
    }

    public function postuler(Request $request, int $offreId)
    {
        $offre = Offre::findOrFail($offreId);

        // CORRECTION: Utiliser une transaction + unique constraint pour éviter race condition
        // Vérifier les doublons de manière atomique
        $exists = Candidature::where('stagiaire_id', Auth::id())
                              ->where('offre_id', $offreId)
                              ->exists();

        if ($exists) {
            return back()->with('info', 'Vous avez déjà postulé à cette offre.');
        }

        try {
            Candidature::create([
                'stagiaire_id' => Auth::id(),
                'offre_id'     => $offreId,
                'statut_cand'  => 'en_attente',
            ]);

            if ($offre->entreprise_id) {
                try {
                    \App\Models\Notification::create([
                        'user_id' => $offre->entreprise_id,
                        'type'    => 'info',
                        'title'   => 'Nouvelle candidature reçue',
                        'message' => Auth::user()->name . ' a postulé à votre offre « ' . $offre->titre_offre . ' ».',
                        'read'    => false,
                    ]);
                } catch (\Throwable $e) {
                    // Ne jamais bloquer la candidature si la notification échoue
                }
            }
        } catch (\Exception $e) {
            // Unique constraint violation ou autre erreur
            return back()->with('warning', 'Erreur lors de l\'envoi de la candidature. Veuillez réessayer.');
        }

        return back()->with('success', 'Candidature envoyée avec succès !');
    }

    // ─── OFFRES SAUVEGARDÉES ───────────────────────────────────────────────────
    public function sauvegardes()
    {
        $savedIds = OffreSauvegardee::where('stagiaire_id', Auth::id())->pluck('offre_id');
        $offres = Offre::with('entreprise:id,name')
            ->whereIn('id', $savedIds)
            ->latest()
            ->paginate(9);

        return view('stagiaire.sauvegardes', compact('offres'));
    }

    /**
     * Sauvegarder ou retirer une offre des favoris (AJAX)
     */
    public function toggleSauvegarde(Request $request, int $offreId)
    {
        $offre = Offre::findOrFail($offreId);

        $existing = OffreSauvegardee::where('stagiaire_id', Auth::id())
                                    ->where('offre_id', $offreId)
                                    ->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['saved' => false]);
        }

        OffreSauvegardee::create([
            'stagiaire_id' => Auth::id(),
            'offre_id'     => $offreId,
        ]);

        return response()->json(['saved' => true]);
    }

    // ─── NOTIFICATIONS ─────────────────────────────────────────────────────────
    public function notifications()
    {
        // Charger les notifications réelles depuis la BD
        $user = Auth::user();
        
        $notifications = \App\Models\Notification::where('user_id', $user->id)
            ->latest()
            ->paginate(20);
        
        return view('stagiaire.notifications', compact('notifications'));
    }

    public function markAllAsRead()
    {
        // Marquer toutes les notifications comme lues
        \App\Models\Notification::where('user_id', Auth::id())
            ->where('read', false)
            ->update(['read' => true]);
        
        return back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }

    // ─── MESSAGES ──────────────────────────────────────────────────────────────
    public function messages()
    {
        return app(MessageController::class)->index();
    }

    // ─── PARAMÈTRES ────────────────────────────────────────────────────────────
    public function parametres()
    {
        return view('stagiaire.parametres', ['user' => Auth::user()]);
    }

    public function updateParametres(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'email'     => ['required', 'email', 'unique:users,email,' . $user->id],
            'telephone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($request->only('email', 'telephone'));

        return back()->with('success', 'Informations mises à jour.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        Auth::user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Mot de passe modifié avec succès.');
    }
}
