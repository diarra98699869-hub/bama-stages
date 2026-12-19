<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Entretien;
use App\Models\Offre;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class EntrepriseController extends Controller
{
    // ─── DASHBOARD ────────────────────────────────────────────────────────────
    public function dashboard()
    {
        $user  = Auth::user();
        $offreIds = $user->offres()->pluck('id');

        // Statistiques réelles depuis la BD
        $stats = [
            'offres_total'    => $user->offres()->count(),
            'offres_actives'  => $user->offres()->count(), // NOTE: pas de statut, toutes les offres sont "actives"
            'offres_expirees' => 0, // NOTE: pas de colonne date_limite, calcul impossible
            'candidatures'    => Candidature::whereIn('offre_id', $offreIds)->count(),
            'entretiens'      => Entretien::where('entreprise_id', $user->id)
                                    ->where('statut', 'planifie')->count(),
            'recrutes'        => Candidature::whereIn('offre_id', $offreIds)
                                    ->where('statut_cand', 'acceptee')->count(),
            'rejetees'        => Candidature::whereIn('offre_id', $offreIds)
                                    ->where('statut_cand', 'rejetee')->count(),
        ];

        // 5 candidatures récentes avec relations
        $recentCandidatures = Candidature::with(['stagiaire', 'offre'])
            ->whereIn('offre_id', $offreIds)
            ->latest()
            ->take(5)
            ->get();

        // Données graphiques : candidatures par mois (6 derniers mois)
        $chartData = $this->chartDataCandidatures($offreIds);

        // Données graphiques : offres publiées par mois (6 derniers mois)
        $chartOffres = $this->chartDataOffres($user);

        return view('entreprise.dashboard', compact('stats', 'recentCandidatures', 'chartData', 'chartOffres'));
    }

    // ─── PROFIL ────────────────────────────────────────────────────────────────
    public function profil()
    {
        return view('entreprise.profil', ['user' => Auth::user()]);
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'unique:users,email,' . Auth::id()],
            'telephone'     => ['nullable', 'string', 'max:20'],
            'secteur'       => ['nullable', 'string', 'max:100'],
            'description'   => ['nullable', 'string', 'max:2000'],
            'adresse'       => ['nullable', 'string', 'max:255'],
            'ville'         => ['nullable', 'string', 'max:100'],
            'site_web'      => ['nullable', 'url', 'max:255'],
            'nb_employes'   => ['nullable', 'string', 'max:50'],
        ]);

        Auth::user()->update($request->only([
            'name', 'email', 'telephone', 'secteur', 'description',
            'adresse', 'ville', 'site_web', 'nb_employes',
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

        if ($user->avatar_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar_path);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar_path' => $path]);

        return back()->with('success', 'Logo / photo de profil mis à jour avec succès !');
    }

    public function deleteAvatar()
    {
        $user = Auth::user();

        if ($user->avatar_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar_path);
        }

        $user->update(['avatar_path' => null]);

        return back()->with('success', 'Photo de profil supprimée.');
    }

    // ─── OFFRES : CRÉER ───────────────────────────────────────────────────────
    public function createOffre()
    {
        return view('entreprise.create-offre');
    }

    public function storeOffre(Request $request)
    {
        // LOG: Demandes reçues
        \Illuminate\Support\Facades\Log::info('=== storeOffre APPELÉE ===', [
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'input_keys' => array_keys($request->all()),
            'titre_offre' => $request->input('titre_offre'),
            'desc_length' => strlen($request->input('desc_offre')),
            'has_file' => $request->hasFile('affiche'),
        ]);
        
        // CORRECTION: Valider uniquement les champs qui peuvent être sauvegardés
        // Les colonnes BD: id, titre_offre, desc_offre, entreprise_id, affiche_path, timestamps
        $validated = $request->validate([
            'titre_offre' => ['required', 'string', 'max:200'],
            'desc_offre'  => ['required', 'string', 'min:30'],
            'affiche'     => ['nullable', 'image', 'max:5120'],
        ], [
            'titre_offre.required' => 'Le titre est obligatoire.',
            'desc_offre.required'  => 'La description de l\'offre est obligatoire.',
            'desc_offre.min'       => 'La description doit faire au moins 30 caractères.',
        ]);
        
        \Illuminate\Support\Facades\Log::info('Validation réussie', $validated);

        $offre = new Offre();
        $offre->entreprise_id = \Illuminate\Support\Facades\Auth::id();
        $offre->titre_offre   = $request->titre_offre;
        $offre->desc_offre    = $request->desc_offre;

        if ($request->hasFile('affiche')) {
            $path = $request->file('affiche')->store('offres', 'public');
            $offre->affiche_path = $path;
            \Illuminate\Support\Facades\Log::info('Fichier uploadé', ['path' => $path]);
        }

        $saved = $offre->save();
        \Illuminate\Support\Facades\Log::info('Offre sauvegardée', [
            'saved' => $saved,
            'offre_id' => $offre->id,
            'entreprise_id' => $offre->entreprise_id,
        ]);

        return redirect()->route('entreprise.offres')
            ->with('success', 'Offre publiée avec succès !');
    }

    // ─── OFFRES : LISTE ───────────────────────────────────────────────────────
    public function offres()
    {
        $offres = Auth::user()
            ->offres()
            ->withCount('candidatures')
            ->latest()
            ->paginate(10);

        return view('entreprise.offres', compact('offres'));
    }

    public function deleteOffre(int $id)
    {
        $offre = Offre::findOrFail($id);
        abort_if($offre->entreprise_id !== Auth::id(), 403);

        Candidature::where('offre_id', $id)->delete();
        \App\Models\OffreSauvegardee::where('offre_id', $id)->delete();

        if ($offre->affiche_path) {
            \Storage::disk('public')->delete($offre->affiche_path);
        }

        $offre->delete();

        return back()->with('success', 'Offre supprimée.');
    }

    // ─── CANDIDATURES ─────────────────────────────────────────────────────────
    public function candidatures(Request $request)
    {
        $offreIds = Auth::user()->offres()->pluck('id');

        $query = Candidature::with(['stagiaire', 'offre'])
            ->whereIn('offre_id', $offreIds)
            ->latest();

        // CORRECTION: Valider le statut pour éviter les injections
        if ($request->filled('statut')) {
            $validStatuts = ['en_attente', 'acceptee', 'rejetee'];
            if (in_array($request->statut, $validStatuts)) {
                $query->where('statut_cand', $request->statut);
            }
        }

        if ($request->filled('offre_id')) {
            $query->where('offre_id', $request->offre_id);
        }

        $candidatures = $query->paginate(12)->withQueryString();
        $mesOffres    = Auth::user()->offres()->select('id', 'titre_offre')->get();

        return view('entreprise.candidatures', compact('candidatures', 'mesOffres'));
    }

    public function accepterCandidature(int $id)
    {
        // CORRECTION: Eager load la relation pour éviter N+1 queries
        $c = Candidature::with('offre', 'stagiaire')->findOrFail($id);
        abort_if($c->offre->entreprise_id !== Auth::id(), 403);
        $c->update(['statut_cand' => 'acceptee']);
        
        // NOUVEAU: Créer automatiquement un premier message pour initier la conversation
        // Vérifier qu'aucun message n'existe déjà pour cette candidature
        $existingMessage = \App\Models\Message::where('candidature_id', $c->id)->exists();
        
        if (!$existingMessage) {
            \App\Models\Message::create([
                'sender_id'      => Auth::id(),  // L'entreprise (qui accepte)
                'receiver_id'    => $c->stagiaire_id,  // Le stagiaire (candidat)
                'candidature_id' => $c->id,
                'content'        => "Votre candidature a été acceptée ! Nous avons hâte de discuter avec vous pour les détails du stage.",
                'read'           => false,
            ]);
        }

        try {
            \App\Models\Notification::create([
                'user_id' => $c->stagiaire_id,
                'type'    => 'success',
                'title'   => 'Candidature acceptée !',
                'message' => 'Félicitations ! Votre candidature pour « ' . ($c->offre->titre_offre ?? 'le stage') . ' » chez ' . Auth::user()->name . ' a été acceptée.',
                'read'    => false,
            ]);
        } catch (\Throwable $e) {
            // Non bloquant
        }
        
        return back()->with('success', 'Candidature acceptée !');
    }

    public function rejeterCandidature(int $id)
    {
        // CORRECTION: Eager load la relation pour éviter N+1 queries
        $c = Candidature::with('offre')->findOrFail($id);
        abort_if($c->offre->entreprise_id !== Auth::id(), 403);
        $c->update(['statut_cand' => 'rejetee']);

        try {
            \App\Models\Notification::create([
                'user_id' => $c->stagiaire_id,
                'type'    => 'warning',
                'title'   => 'Mise à jour de candidature',
                'message' => 'Votre candidature pour « ' . ($c->offre->titre_offre ?? 'le stage') . ' » chez ' . Auth::user()->name . ' n\'a pas été retenue.',
                'read'    => false,
            ]);
        } catch (\Throwable $e) {
            // Non bloquant
        }

        return back()->with('success', 'Candidature refusée.');
    }

    // ─── CV D'UN CANDIDAT (accès entreprise sécurisé) ─────────────────────────

    /**
     * Vérifie que l'entreprise connectée a au moins une candidature
     * pour ce stagiaire (peu importe le statut) avant d'autoriser l'accès.
     */
    private function autoriserAccesCvCandidat(int $stagiaireId): \App\Models\User
    {
        // Vérifier que le stagiaire existe avec ce rôle
        $stagiaire = \App\Models\User::where('id', $stagiaireId)
                        ->where('role_user', 'Stagiaire')
                        ->firstOrFail();

        // Vérifier qu'il a candidaté à une offre de cette entreprise
        $aCandidate = Candidature::whereHas('offre', fn($q) => $q->where('entreprise_id', Auth::id()))
                        ->where('stagiaire_id', $stagiaireId)
                        ->exists();

        abort_if(!$aCandidate, 403, 'Accès non autorisé.');

        // Vérifier que le stagiaire a un CV
        abort_if(!$stagiaire->cv_path, 404, 'Ce candidat n\'a pas importé de CV.');

        // Vérifier que le fichier existe physiquement
        $path = storage_path('app/public/' . $stagiaire->cv_path);
        abort_if(!file_exists($path), 404, 'Le fichier CV est introuvable.');

        return $stagiaire;
    }

    public function voirCvCandidat(int $stagiaireId)
    {
        $stagiaire = $this->autoriserAccesCvCandidat($stagiaireId);
        $path = storage_path('app/public/' . $stagiaire->cv_path);

        return response()->file($path, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="cv-' . \Str::slug($stagiaire->name) . '.pdf"',
        ]);
    }

    public function telechargerCvCandidat(int $stagiaireId)
    {
        $stagiaire = $this->autoriserAccesCvCandidat($stagiaireId);
        $path = storage_path('app/public/' . $stagiaire->cv_path);

        return response()->download($path, 'cv-' . \Str::slug($stagiaire->name) . '.pdf');
    }

    // ─── RECHERCHE STAGIAIRES ─────────────────────────────────────────────────
    public function stagiaires(Request $request)
    {
        // Une entreprise ne voit que les stagiaires inscrits depuis sa propre inscription
        $inscritLe = Auth::user()->created_at;

        $query = User::where('role_user', 'Stagiaire')
                     ->where('created_at', '>=', $inscritLe);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($b) => $b->where('name', 'like', "%$q%")
                                       ->orWhere('email', 'like', "%$q%")
                                       ->orWhere('competences', 'like', "%$q%"));
        }

        $stagiaires = $query->paginate(12)->withQueryString();

        return view('entreprise.stagiaires', compact('stagiaires'));
    }

    // ─── ENTRETIENS ───────────────────────────────────────────────────────────
    public function entretiens()
    {
        $user = Auth::user();

        // Entretiens à venir (planifiés, date >= aujourd'hui)
        $entretiensAVenir = Entretien::with('stagiaire:id,name,email', 'candidature.offre:id,titre_offre')
            ->where('entreprise_id', $user->id)
            ->where('statut', 'planifie')
            ->orderBy('date_entretien')
            ->orderBy('heure_entretien')
            ->get();

        // Entretiens passés (effectués ou annulés)
        $entretiensPasses = Entretien::with('stagiaire:id,name,email')
            ->where('entreprise_id', $user->id)
            ->whereIn('statut', ['effectue', 'annule'])
            ->orderBy('date_entretien', 'desc')
            ->get();

        // Candidatures acceptées pour le formulaire de planification
        $candidaturesAcceptees = Candidature::with('stagiaire:id,name', 'offre:id,titre_offre')
            ->whereHas('offre', fn($q) => $q->where('entreprise_id', $user->id))
            ->where('statut_cand', 'acceptee')
            ->get();

        // Statistiques
        $stats = [
            'a_venir'      => $entretiensAVenir->count(),
            'cette_semaine'=> Entretien::where('entreprise_id', $user->id)
                                ->where('statut', 'planifie')
                                ->whereBetween('date_entretien', [now()->startOfWeek(), now()->endOfWeek()])
                                ->count(),
            'effectues'    => Entretien::where('entreprise_id', $user->id)
                                ->where('statut', 'effectue')
                                ->count(),
            'annules'      => Entretien::where('entreprise_id', $user->id)
                                ->where('statut', 'annule')
                                ->count(),
            'taux_annul'   => 0,
        ];

        $total = Entretien::where('entreprise_id', $user->id)->count();
        if ($total > 0) {
            $stats['taux_annul'] = (int) round($stats['annules'] / $total * 100);
        }

        return view('entreprise.entretiens', compact(
            'entretiensAVenir', 'entretiensPasses', 'candidaturesAcceptees', 'stats'
        ));
    }

    public function storeEntretien(Request $request)
    {
        $request->validate([
            'stagiaire_id'    => ['required', 'exists:users,id'],
            'candidature_id'  => ['nullable', 'exists:candidatures,id'],
            'poste'           => ['required', 'string', 'max:200'],
            'date_entretien'  => ['required', 'date', 'after_or_equal:today'],
            'heure_entretien' => ['required'],
            'type'            => ['required', 'in:presentiel,visio,telephone'],
            'lieu'            => ['nullable', 'string', 'max:255'],
            'notes'           => ['nullable', 'string', 'max:1000'],
        ], [
            'stagiaire_id.required'    => 'Sélectionnez un stagiaire.',
            'poste.required'           => 'Le poste est obligatoire.',
            'date_entretien.required'  => 'La date est obligatoire.',
            'date_entretien.after_or_equal' => 'La date ne peut pas être dans le passé.',
            'heure_entretien.required' => 'L\'heure est obligatoire.',
            'type.required'            => 'Sélectionnez un type d\'entretien.',
        ]);

        // Vérifier que le stagiaire a une candidature acceptée par cette entreprise
        $candidature = Candidature::where('stagiaire_id', $request->stagiaire_id)
            ->whereHas('offre', fn($q) => $q->where('entreprise_id', Auth::id()))
            ->where('statut_cand', 'acceptee')
            ->first();

        if (!$candidature) {
            return back()->withErrors(['stagiaire_id' => 'Ce stagiaire n\'a pas de candidature acceptée.'])
                ->withInput();
        }

        Entretien::create([
            'entreprise_id'   => Auth::id(),
            'stagiaire_id'    => $request->stagiaire_id,
            'candidature_id'  => $request->candidature_id ?? $candidature->id,
            'poste'           => $request->poste,
            'date_entretien'  => $request->date_entretien,
            'heure_entretien' => $request->heure_entretien,
            'type'            => $request->type,
            'lieu'            => $request->lieu,
            'notes'           => $request->notes,
            'statut'          => 'planifie',
        ]);

        return redirect()->route('entreprise.entretiens')
            ->with('success', 'Entretien planifié avec succès !');
    }

    // ─── MESSAGES ─────────────────────────────────────────────────────────────
    public function messages()
    {
        return app(MessageController::class)->index();
    }

    // ─── NOTIFICATIONS ────────────────────────────────────────────────────────
    public function notifications()
    {
        $user = Auth::user();
        
        $notifications = \App\Models\Notification::where('user_id', $user->id)
            ->latest()
            ->paginate(20);
        
        return view('entreprise.notifications', compact('notifications'));
    }

    public function markAllAsRead()
    {
        // Marquer toutes les notifications comme lues
        \App\Models\Notification::where('user_id', Auth::id())
            ->where('read', false)
            ->update(['read' => true]);
        
        return back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }

    // ─── STATISTIQUES ─────────────────────────────────────────────────────────
    public function statistiques()
    {
        $user     = Auth::user();
        $offreIds = $user->offres()->pluck('id');

        $kpis = [
            'offres'       => $user->offres()->count(),
            'candidatures' => Candidature::whereIn('offre_id', $offreIds)->count(),
            'acceptees'    => Candidature::whereIn('offre_id', $offreIds)
                                ->where('statut_cand', 'acceptee')->count(),
            'taux'         => $this->tauxRecrutement($offreIds),
        ];

        $chartData = $this->chartDataCandidatures($offreIds);

        return view('entreprise.statistiques', compact('kpis', 'chartData'));
    }

    // ─── PARAMÈTRES ───────────────────────────────────────────────────────────
    public function parametres()
    {
        return view('entreprise.parametres', ['user' => Auth::user()]);
    }

    public function updateParametres(Request $request)
    {
        $request->validate([
            'email'     => ['required', 'email', 'unique:users,email,' . Auth::id()],
            'telephone' => ['nullable', 'string', 'max:20'],
        ]);

        Auth::user()->update($request->only('email', 'telephone'));

        return back()->with('success', 'Informations mises à jour.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Mot de passe actuel incorrect.']);
        }

        Auth::user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Mot de passe modifié avec succès.');
    }

    // ─── HELPERS PRIVÉS ───────────────────────────────────────────────────────
    private function chartDataCandidatures($offreIds): array
    {
        $labels = [];
        $data   = [];

        for ($i = 5; $i >= 0; $i--) {
            $month  = now()->subMonths($i);
            $labels[] = $month->locale('fr')->isoFormat('MMM YYYY');
            $data[]   = Candidature::whereIn('offre_id', $offreIds)
                ->whereYear('created_at',  $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        return ['labels' => $labels, 'data' => $data];
    }

    private function chartDataOffres($user): array
    {
        $labels = [];
        $data   = [];

        for ($i = 5; $i >= 0; $i--) {
            $month  = now()->subMonths($i);
            $labels[] = $month->locale('fr')->isoFormat('MMM YYYY');
            $data[]   = $user->offres()
                ->whereYear('created_at',  $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        return ['labels' => $labels, 'data' => $data];
    }

    private function tauxRecrutement($offreIds): int
    {
        $total = Candidature::whereIn('offre_id', $offreIds)->count();
        if ($total === 0) return 0;
        $acc = Candidature::whereIn('offre_id', $offreIds)
                ->where('statut_cand', 'acceptee')->count();
        return (int) round($acc / $total * 100);
    }
}
