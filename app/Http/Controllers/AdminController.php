<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Offre;
use App\Models\User;
use App\Notifications\AdminAnnouncementNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    // ══════════════════════════════════════════════════════════════════════════
    //  GUARDS PRIVÉS
    // ══════════════════════════════════════════════════════════════════════════

    /** Exige un admin approuvé ou super admin. Le middleware gère déjà ça,
     *  mais on double-vérifie pour les appels directs. */
    private function requireAdmin(): void
    {
        $user = Auth::user();
        if (! $user || ! $user->canAccessAdmin()) {
            abort(403, 'Accès réservé aux administrateurs approuvés.');
        }
    }

    /** Exige exclusivement le Super Admin pour les actions sensibles. */
    private function requireSuperAdmin(): void
    {
        $user = Auth::user();
        if (! $user || ! $user->isSuperAdmin()) {
            abort(403, 'Action réservée au Super Administrateur.');
        }
    }

    // ══════════════════════════════════════════════════════════════════════════
    //  PAGE D'ATTENTE (admin pending)
    // ══════════════════════════════════════════════════════════════════════════

    public function pending(): \Illuminate\View\View
    {
        $user = Auth::user();
        if (! $user || ! $user->isAdmin()) {
            abort(403);
        }
        return view('admin.pending', compact('user'));
    }

    // ══════════════════════════════════════════════════════════════════════════
    //  TABLEAU DE BORD
    // ══════════════════════════════════════════════════════════════════════════

    public function dashboard(): \Illuminate\View\View
    {
        $this->requireAdmin();

        $stats = [
            'users'            => User::whereIn('role_user', ['Stagiaire', 'Entreprise'])->count(),
            'stagiaires'       => User::where('role_user', 'Stagiaire')->count(),
            'entreprises'      => User::where('role_user', 'Entreprise')->count(),
            'admins'           => User::where('role_user', 'Admin')
                                      ->where('admin_status', User::ADMIN_APPROVED)
                                      ->count(),
            'admins_pending'   => User::where('role_user', 'Admin')
                                      ->where('admin_status', User::ADMIN_PENDING)
                                      ->count(),
            'offres'           => Offre::count(),
            'candidatures'     => Candidature::count(),
            'acceptees'        => Candidature::where('statut_cand', 'acceptee')->count(),
            'en_attente'       => Candidature::where('statut_cand', 'en_attente')->count(),
            'rejetees'         => Candidature::where('statut_cand', 'rejetee')->count(),
            'this_month_users' => User::whereMonth('created_at', now()->month)
                                      ->whereYear('created_at', now()->year)->count(),
            'this_month_offres'=> Offre::whereMonth('created_at', now()->month)
                                       ->whereYear('created_at', now()->year)->count(),
        ];

        $recentUsers        = User::whereIn('role_user', ['Stagiaire', 'Entreprise'])
                                  ->latest()->take(8)->get();
        $recentOffres       = Offre::with('entreprise:id,name')->latest()->take(6)->get();
        $recentCandidatures = Candidature::with(['stagiaire:id,name', 'offre:id,titre_offre'])
                                ->latest()->take(6)->get();

        $chartUsers        = $this->chartMonthly('users');
        $chartOffres       = $this->chartMonthly('offres');
        $chartCandidatures = $this->chartMonthly('candidatures');

        return view('admin.dashboard', compact(
            'stats', 'recentUsers', 'recentOffres',
            'recentCandidatures', 'chartUsers', 'chartOffres', 'chartCandidatures'
        ));
    }

    // ══════════════════════════════════════════════════════════════════════════
    //  GESTION DES DEMANDES D'ADMINISTRATION (Super Admin uniquement)
    // ══════════════════════════════════════════════════════════════════════════

    /** Liste des demandes en attente + tous les admins */
    public function demandes(): \Illuminate\View\View
    {
        $this->requireSuperAdmin();

        $demandesEnAttente = User::where('role_user', 'Admin')
            ->where('admin_status', User::ADMIN_PENDING)
            ->latest()
            ->get();

        $adminsActifs = User::where('role_user', 'Admin')
            ->where('admin_status', User::ADMIN_APPROVED)
            ->where('is_super_admin', false)
            ->latest()
            ->get();

        $adminsRefuses = User::where('role_user', 'Admin')
            ->where('admin_status', User::ADMIN_REJECTED)
            ->latest()
            ->get();

        return view('admin.demandes', compact(
            'demandesEnAttente', 'adminsActifs', 'adminsRefuses'
        ));
    }

    /** Approuver une demande d'administration */
    public function approuverAdmin(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->requireSuperAdmin();

        $user = User::findOrFail($id);

        if (! $user->isAdmin()) {
            return back()->with('error', 'Cet utilisateur n\'est pas un administrateur.');
        }

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Impossible de modifier le Super Administrateur.');
        }

        $user->update(['admin_status' => User::ADMIN_APPROVED]);

        return back()->with('success', "La demande de {$user->name} a été approuvée.");
    }

    /** Refuser une demande d'administration */
    public function refuserAdmin(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->requireSuperAdmin();

        $user = User::findOrFail($id);

        if (! $user->isAdmin()) {
            return back()->with('error', 'Cet utilisateur n\'est pas un administrateur.');
        }

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Impossible de modifier le Super Administrateur.');
        }

        $user->update(['admin_status' => User::ADMIN_REJECTED]);

        return back()->with('success', "La demande de {$user->name} a été refusée.");
    }

    /** Suspendre un admin approuvé → le repasse en pending */
    public function suspendreAdmin(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->requireSuperAdmin();

        $user = User::findOrFail($id);

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Impossible de suspendre le Super Administrateur.');
        }

        $user->update(['admin_status' => User::ADMIN_PENDING]);

        return back()->with('success', "{$user->name} a été suspendu.");
    }

    /** Réactiver un admin suspendu/refusé */
    public function reactiverAdmin(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->requireSuperAdmin();

        $user = User::findOrFail($id);

        if (! $user->isAdmin()) {
            return back()->with('error', 'Cet utilisateur n\'est pas un administrateur.');
        }

        $user->update(['admin_status' => User::ADMIN_APPROVED]);

        return back()->with('success', "{$user->name} a été réactivé.");
    }

    // ══════════════════════════════════════════════════════════════════════════
    //  GESTION DES UTILISATEURS (Stagiaires & Entreprises)
    // ══════════════════════════════════════════════════════════════════════════

    public function utilisateurs(Request $request): \Illuminate\View\View
    {
        $this->requireAdmin();

        $query = User::whereIn('role_user', ['Stagiaire', 'Entreprise'])
            ->withCount(['offres', 'candidatures'])
            ->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($b) => $b->where('name', 'like', "%$q%")
                                       ->orWhere('email', 'like', "%$q%")
                                       ->orWhere('telephone', 'like', "%$q%")
                                       ->orWhere('ville', 'like', "%$q%")
                                       ->orWhere('secteur', 'like', "%$q%")
                                       ->orWhere('universite', 'like', "%$q%"));
        }
        if ($request->filled('role') && in_array($request->role, ['Stagiaire', 'Entreprise'], true)) {
            $query->where('role_user', $request->role);
        }

        $users = $query->paginate(15)->withQueryString();

        $roleCounts = [
            'all'        => User::whereIn('role_user', ['Stagiaire', 'Entreprise'])->count(),
            'Entreprise' => User::where('role_user', 'Entreprise')->count(),
            'Stagiaire'  => User::where('role_user', 'Stagiaire')->count(),
        ];

        return view('admin.utilisateurs', compact('users', 'roleCounts'));
    }

    public function createUser(): \Illuminate\View\View
    {
        $this->requireAdmin();
        return view('admin.create-user');
    }

    public function storeUser(Request $request): \Illuminate\Http\RedirectResponse
    {
        $this->requireAdmin();

        // Seul le Super Admin peut créer un compte Admin directement
        $allowedRoles = ['Stagiaire', 'Entreprise'];
        if (Auth::user()->isSuperAdmin()) {
            $allowedRoles[] = 'Admin';
        }

        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'unique:users'],
            'role_user' => ['required', 'in:' . implode(',', $allowedRoles)],
            'password'  => ['required', 'confirmed', Password::min(8)],
        ]);

        // Un admin créé directement par le Super Admin est immédiatement approuvé
        $adminStatus = null;
        if ($request->role_user === 'Admin') {
            $adminStatus = User::ADMIN_APPROVED;
        }

        User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'email_verified_at' => now(),
            'role_user'         => $request->role_user,
            'admin_status'      => $adminStatus,
            'password'          => Hash::make($request->password),
        ]);

        return redirect()->route('admin.utilisateurs')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function editUser(int $id): \Illuminate\View\View
    {
        $this->requireAdmin();
        $user = User::withCount(['offres', 'candidatures'])->findOrFail($id);
        return view('admin.edit-user', compact('user'));
    }

    public function updateUser(Request $request, int $id): \Illuminate\Http\RedirectResponse
    {
        $this->requireAdmin();

        $user = User::findOrFail($id);

        // Protéger le Super Admin contre toute modification de rôle
        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Le Super Administrateur ne peut pas être modifié.');
        }

        $allowedRoles = ['Stagiaire', 'Entreprise'];
        if (Auth::user()->isSuperAdmin()) {
            $allowedRoles[] = 'Admin';
        }

        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', "unique:users,email,$id"],
            'role_user' => ['required', 'in:' . implode(',', $allowedRoles)],
            'password'  => ['nullable', 'string', 'min:8'],
        ]);

        $data = $request->only('name', 'email', 'role_user');
        if ($request->filled('password') && Auth::user()->isSuperAdmin()) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.utilisateurs')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    public function deleteUser(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->requireAdmin();

        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        // Seul le Super Admin peut supprimer un autre admin
        if ($user->isAdmin() && ! Auth::user()->isSuperAdmin()) {
            return back()->with('error', 'Seul le Super Administrateur peut supprimer un administrateur.');
        }

        // Protéger le Super Admin
        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Le Super Administrateur ne peut pas être supprimé.');
        }

        $user->delete();

        return back()->with('success', 'Utilisateur supprimé.');
    }

    public function resetUserPassword(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->requireAdmin();

        $user = User::findOrFail($id);

        if ($user->isSuperAdmin() && ! Auth::user()->isSuperAdmin()) {
            return back()->with('error', 'Action non autorisée.');
        }

        // Générer un mot de passe sécurisé aléatoire et l'envoyer par email
        $newPwd = \Illuminate\Support\Str::random(10) . '!9';
        $user->update(['password' => Hash::make($newPwd)]);

        try {
            \Illuminate\Support\Facades\Mail::raw(
                "Bonjour {$user->name},\n\nVotre mot de passe BamaStages a été réinitialisé par un administrateur.\n\nNouveau mot de passe temporaire : {$newPwd}\n\nNous vous recommandons de le modifier dès votre prochaine connexion dans Paramètres.\n\nL'équipe BamaStages",
                fn($m) => $m->to($user->email)->subject('Réinitialisation de votre mot de passe — BamaStages')
            );
            return back()->with('success', "Mot de passe réinitialisé et envoyé par email à {$user->email}.");
        } catch (\Throwable $e) {
            return back()->with('success', "Mot de passe réinitialisé pour {$user->email} (échec envoi email : vérifiez SMTP).");
        }
    }

    /**
     * Activer ou désactiver un compte utilisateur (Super Admin uniquement).
     */
    public function toggleUserActive(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->requireSuperAdmin();

        $user = User::findOrFail($id);
        if ($user->id === Auth::id() || $user->isSuperAdmin()) {
            return back()->with('error', 'Impossible de désactiver le Super Administrateur.');
        }

        $currentlyActive = ! is_null($user->email_verified_at) && ! $user->isRejectedAdmin();

        if ($currentlyActive) {
            $updates = ['email_verified_at' => null];
            if ($user->isAdmin()) {
                $updates['admin_status'] = User::ADMIN_REJECTED;
            }
            $user->update($updates);
            return back()->with('success', "Le compte de {$user->name} a été désactivé.");
        }

        $updates = ['email_verified_at' => now()];
        if ($user->isAdmin()) {
            $updates['admin_status'] = User::ADMIN_APPROVED;
        }
        $user->update($updates);
        return back()->with('success', "Le compte de {$user->name} a été activé.");
    }

    /**
     * Impersonnation : se connecter en tant qu'un autre utilisateur (Super Admin uniquement).
     */
    public function impersonateUser(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->requireSuperAdmin();

        $target = User::findOrFail($id);
        if ($target->id === Auth::id() || $target->isSuperAdmin()) {
            return back()->with('error', 'Vous êtes déjà connecté en tant que Super Administrateur.');
        }

        session(['impersonator_id' => Auth::id()]);
        Auth::login($target);

        if ($target->isStagiaire()) {
            return redirect()->route('stagiaire.dashboard')
                ->with('info', "Mode impersonnation actif : connecté en tant que {$target->name}.");
        }
        if ($target->isEntreprise()) {
            return redirect()->route('entreprise.dashboard')
                ->with('info', "Mode impersonnation actif : connecté en tant que {$target->name}.");
        }
        return redirect()->route('admin.dashboard')
            ->with('info', "Mode impersonnation actif : connecté en tant que {$target->name}.");
    }

    /**
     * Quitter le mode impersonnation et revenir en Super Administrateur.
     */
    public function leaveImpersonation(): \Illuminate\Http\RedirectResponse
    {
        $impersonatorId = session()->pull('impersonator_id');
        if (! $impersonatorId) {
            return redirect('/');
        }

        $superAdmin = User::find($impersonatorId);
        if (! $superAdmin || ! $superAdmin->isSuperAdmin()) {
            return redirect('/');
        }

        Auth::login($superAdmin);

        return redirect()->route('admin.utilisateurs')
            ->with('success', 'Retour au compte Super Administrateur.');
    }

    // ══════════════════════════════════════════════════════════════════════════
    //  GESTION DES OFFRES
    // ══════════════════════════════════════════════════════════════════════════

    public function offres(Request $request): \Illuminate\View\View
    {
        $this->requireAdmin();

        $query = Offre::with('entreprise:id,name')->withCount('candidatures')->latest();

        if ($request->filled('q')) {
            $query->where('titre_offre', 'like', '%' . $request->q . '%');
        }

        $offres = $query->paginate(15)->withQueryString();

        return view('admin.offres', compact('offres'));
    }

    public function deleteOffre(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->requireAdmin();

        $offre = Offre::findOrFail($id);
        Candidature::where('offre_id', $id)->delete();
        \App\Models\OffreSauvegardee::where('offre_id', $id)->delete();

        if ($offre->affiche_path) {
            \Storage::disk('public')->delete($offre->affiche_path);
        }

        $offre->delete();

        return back()->with('success', 'Offre supprimée.');
    }

    // ══════════════════════════════════════════════════════════════════════════
    //  GESTION DES CANDIDATURES
    // ══════════════════════════════════════════════════════════════════════════

    public function candidatures(Request $request): \Illuminate\View\View
    {
        $this->requireAdmin();

        $query = Candidature::with(['stagiaire:id,name,email', 'offre.entreprise'])->latest();

        if ($request->filled('statut')) {
            $query->where('statut_cand', $request->statut);
        }

        $candidatures = $query->paginate(15)->withQueryString();

        return view('admin.candidatures', compact('candidatures'));
    }

    // ══════════════════════════════════════════════════════════════════════════
    //  STATISTIQUES
    // ══════════════════════════════════════════════════════════════════════════

    public function statistiques(): \Illuminate\View\View
    {
        $this->requireAdmin();

        $kpis = [
            'users'        => User::whereIn('role_user', ['Stagiaire', 'Entreprise'])->count(),
            'offres'       => Offre::count(),
            'candidatures' => Candidature::count(),
            'taux'         => $this->tauxRecrutement(),
        ];

        $chartUsers        = $this->chartMonthly('users');
        $chartOffres       = $this->chartMonthly('offres');
        $chartCandidatures = $this->chartMonthly('candidatures');

        return view('admin.statistiques', compact('kpis', 'chartUsers', 'chartOffres', 'chartCandidatures'));
    }

    // ══════════════════════════════════════════════════════════════════════════
    //  JOURNAL, NOTIFICATIONS, MODÉRATION, PARAMÈTRES
    // ══════════════════════════════════════════════════════════════════════════

    public function journal(): \Illuminate\View\View
    {
        $this->requireAdmin();
        return view('admin.journal');
    }

    public function notifications(): \Illuminate\View\View
    {
        $this->requireAdmin();

        // Statistiques pour l'affichage dans la vue
        $stats = [
            'tous'        => User::whereIn('role_user', ['Stagiaire', 'Entreprise'])->count(),
            'stagiaires'  => User::where('role_user', 'Stagiaire')->count(),
            'entreprises' => User::where('role_user', 'Entreprise')->count(),
        ];

        return view('admin.notifications', compact('stats'));
    }

    /**
     * Envoyer une annonce email aux utilisateurs sélectionnés.
     * Route : POST /admin/notifications/send
     */
    public function sendNotification(Request $request): \Illuminate\Http\RedirectResponse
    {
        $this->requireAdmin();

        $request->validate([
            'destinataires' => ['required', 'string', 'in:tous,stagiaires,entreprises'],
            'titre'         => ['required', 'string', 'min:3', 'max:200'],
            'message'       => ['required', 'string', 'min:10', 'max:5000'],
            'type'          => ['required', 'string', 'in:info,success,warning,danger'],
        ], [
            'destinataires.required' => 'Sélectionnez les destinataires.',
            'titre.required'         => 'Le titre est obligatoire.',
            'titre.min'              => 'Le titre doit faire au moins 3 caractères.',
            'message.required'       => 'Le message est obligatoire.',
            'message.min'            => 'Le message doit faire au moins 10 caractères.',
            'type.required'          => 'Sélectionnez un type d\'annonce.',
        ]);

        // Déterminer les destinataires
        $query = User::whereIn('role_user', ['Stagiaire', 'Entreprise']);

        if ($request->destinataires === 'stagiaires') {
            $query->where('role_user', 'Stagiaire');
        } elseif ($request->destinataires === 'entreprises') {
            $query->where('role_user', 'Entreprise');
        }

        $destinataires = $query->get();

        if ($destinataires->isEmpty()) {
            return back()
                ->withInput()
                ->with('error', 'Aucun destinataire trouvé pour cette sélection.');
        }

        $sender       = Auth::user()->name;
        $notification = new AdminAnnouncementNotification(
            titre  : $request->titre,
            message: $request->message,
            type   : $request->type,
            sender : $sender
        );

        $envoyes  = 0;
        $echecs   = 0;
        $erreursEmails = [];

        foreach ($destinataires as $user) {
            try {
                // 1. Envoyer email
                $user->notify($notification);
                
                // 2. Sauvegarder en BD pour affichage sur la plateforme
                \App\Models\Notification::create([
                    'user_id' => $user->id,
                    'titre'   => $request->titre,
                    'message' => $request->message,
                    'type'    => $request->type,
                    'sender'  => $sender,
                    'read'    => false,
                ]);
                
                $envoyes++;
            } catch (\Throwable $e) {
                $echecs++;
                $erreursEmails[] = $user->email;
                Log::error('[BamaStages] Échec envoi annonce admin', [
                    'admin_id'   => Auth::id(),
                    'user_id'    => $user->id,
                    'user_email' => $user->email,
                    'titre'      => $request->titre,
                    'error'      => $e->getMessage(),
                ]);
            }
        }

        // Message de retour selon les résultats
        if ($envoyes > 0 && $echecs === 0) {
            return back()->with('success',
                "✅ Annonce envoyée avec succès à {$envoyes} destinataire(s)."
            );
        }

        if ($envoyes > 0 && $echecs > 0) {
            return back()->with('info',
                "⚠️ Annonce envoyée à {$envoyes} destinataire(s). "
                . "{$echecs} envoi(s) ont échoué. Consultez les logs pour les détails."
            );
        }

        return back()
            ->withInput()
            ->with('error',
                "❌ Échec de l'envoi pour tous les destinataires ({$echecs}). "
                . "Vérifiez la configuration SMTP dans le fichier .env."
            );
    }

    public function parametres(): \Illuminate\View\View
    {
        $this->requireAdmin();
        $settings = \App\Models\AdminSetting::current();
        return view('admin.parametres', compact('settings'));
    }

    public function updateParametres(Request $request): \Illuminate\Http\RedirectResponse
    {
        $this->requireAdmin();

        $request->validate([
            'site_name'     => ['required', 'string', 'max:100'],
            'contact_email' => ['required', 'email'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'site_url'      => ['nullable', 'url'],
        ]);

        $settings = \App\Models\AdminSetting::current();
        $settings->update($request->only('site_name', 'contact_email', 'contact_phone', 'site_url'));

        return back()->with('success', 'Paramètres enregistrés avec succès.');
    }

    public function moderation(): \Illuminate\View\View
    {
        $this->requireAdmin();
        return view('admin.moderation');
    }

    // ══════════════════════════════════════════════════════════════════════════
    //  HELPERS PRIVÉS
    // ══════════════════════════════════════════════════════════════════════════

    private function chartMonthly(string $model): array
    {
        $class = match ($model) {
            'offres'        => Offre::class,
            'candidatures'  => Candidature::class,
            default         => User::class,
        };

        $labels = [];
        $data   = [];

        for ($i = 5; $i >= 0; $i--) {
            $month    = now()->subMonths($i);
            $labels[] = $month->locale('fr')->isoFormat('MMM YY');
            $data[]   = $class::whereYear('created_at', $month->year)
                               ->whereMonth('created_at', $month->month)
                               ->count();
        }

        return compact('labels', 'data');
    }

    private function tauxRecrutement(): int
    {
        $total = Candidature::count();
        if ($total === 0) return 0;

        return (int) round(
            Candidature::where('statut_cand', 'acceptee')->count() / $total * 100
        );
    }
}
