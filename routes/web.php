<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StagiaireController;
use App\Http\Controllers\EntrepriseController;
use App\Http\Controllers\OffreController;
use Illuminate\Support\Facades\Route;

// Page d'accueil du site
Route::get('/', function () {
    // 6 offres les plus récentes avec le nom de l'entreprise
    try {
        $offres = \App\Models\Offre::with('entreprise:id,name')
            ->latest()
            ->take(6)
            ->get();
    } catch (\Exception $e) {
        // En cas d'erreur de connexion BD, afficher la page d'accueil vide
        $offres = collect();
    }

    return view('welcome', compact('offres'));
});

// Dashboard générique par défaut - redirige vers le bon espace selon le rôle
Route::get('/dashboard', function () {
    if (!Auth::check()) {
        return redirect('/');
    }
    
    $role = Auth::user()->role_user;
    
    return match($role) {
        'Stagiaire' => redirect()->route('stagiaire.dashboard'),
        'Entreprise' => redirect()->route('entreprise.dashboard'),
        'Admin' => redirect()->route('admin.dashboard'),
        default => redirect('/'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes d'authentification
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/impersonate/leave', [AdminController::class, 'leaveImpersonation'])->name('impersonate.leave');
});

// ═══════════════════════════════════════════════════════════════
//  ESPACE STAGIAIRE
//  Préfixe : /stagiaire        Nom de base : stagiaire.*
//  Middleware : auth + verified + stagiaire.only
// ═══════════════════════════════════════════════════════════════
Route::middleware(['auth', 'verified', 'stagiaire.only'])
    ->prefix('stagiaire')
    ->name('stagiaire.')
    ->group(function () {

        // ── Tableau de bord ───────────────────────────────────────
        Route::get('/dashboard',      [StagiaireController::class, 'dashboard'])
             ->name('dashboard');

        // ── Profil ────────────────────────────────────────────────
        Route::get('/profil',         [StagiaireController::class, 'profil'])
             ->name('profil');
        Route::patch('/profil',       [StagiaireController::class, 'updateProfil'])
             ->name('profil.update');
        Route::post('/profil/avatar', [StagiaireController::class, 'uploadAvatar'])
             ->name('profil.avatar');
        Route::delete('/profil/avatar', [StagiaireController::class, 'deleteAvatar'])
             ->name('profil.avatar.delete');

        // ── CV ────────────────────────────────────────────────────
        Route::get('/cv',             [StagiaireController::class, 'cv'])
             ->name('cv');
        Route::post('/cv/upload',     [StagiaireController::class, 'uploadCv'])
             ->name('uploadCv');
        Route::delete('/cv',          [StagiaireController::class, 'deleteCv'])
             ->name('deleteCv');
        Route::get('/cv/view',        [StagiaireController::class, 'viewCv'])
             ->name('viewCv');
        Route::get('/cv/download',    [StagiaireController::class, 'downloadCv'])
             ->name('downloadCv');

        // ── Recherche de stage ────────────────────────────────────
        Route::get('/recherche',      [StagiaireController::class, 'recherche'])
             ->name('recherche');

        // ── Postuler à une offre (POST) ───────────────────────────
        Route::post('/offres/{offreId}/postuler', [StagiaireController::class, 'postuler'])
             ->name('postuler');

        // ── Mes candidatures ──────────────────────────────────────
        Route::get('/candidatures',   [StagiaireController::class, 'candidatures'])
             ->name('candidatures');

        // ── Offres savegardées ───────────────────────────────────
        Route::get('/sauvegardes',    [StagiaireController::class, 'sauvegardes'])
             ->name('sauvegardes');

        // ── Sauvegarder / Retirer une offre (AJAX) ───────────────
        Route::post('/offres/{offreId}/sauvegarder', [StagiaireController::class, 'toggleSauvegarde'])
             ->name('sauvegarder');

        // ── Notifications ─────────────────────────────────────────
        Route::get('/notifications',  [StagiaireController::class, 'notifications'])
             ->name('notifications');
        Route::post('/notifications/mark-all-read', [StagiaireController::class, 'markAllAsRead'])
             ->name('markAllAsRead');

        // ── Messages ──────────────────────────────────────────────
        Route::get('/messages',       [StagiaireController::class, 'messages'])
             ->name('messages');

        // ── Paramètres ────────────────────────────────────────────
        Route::get('/parametres',     [StagiaireController::class, 'parametres'])
             ->name('parametres');
        Route::patch('/parametres',   [StagiaireController::class, 'updateParametres'])
             ->name('parametres.update');
        Route::patch('/password',     [StagiaireController::class, 'updatePassword'])
             ->name('password.update');
    });

// ═══════════════════════════════════════════════════════════════
//  ESPACE ENTREPRISE
//  Préfixe : /entreprise       Nom de base : entreprise.*
//  Middleware : auth + verified + entreprise.only
// ═══════════════════════════════════════════════════════════════
Route::middleware(['auth', 'verified', 'entreprise.only'])
    ->prefix('entreprise')
    ->name('entreprise.')
    ->group(function () {

        // ── Tableau de bord ───────────────────────────────────────
        Route::get('/dashboard',            [EntrepriseController::class, 'dashboard'])
             ->name('dashboard');

        // ── Profil ────────────────────────────────────────────────
        Route::get('/profil',               [EntrepriseController::class, 'profil'])
             ->name('profil');
        Route::patch('/profil',             [EntrepriseController::class, 'updateProfil'])
             ->name('profil.update');
        Route::post('/profil/avatar',       [EntrepriseController::class, 'uploadAvatar'])
             ->name('profil.avatar');
        Route::delete('/profil/avatar',     [EntrepriseController::class, 'deleteAvatar'])
             ->name('profil.avatar.delete');

        // ── Offres ────────────────────────────────────────────────
        Route::get('/offres',               [EntrepriseController::class, 'offres'])
             ->name('offres');
        Route::get('/offres/create',        [EntrepriseController::class, 'createOffre'])
             ->name('offres.create');
        Route::post('/offres',              [EntrepriseController::class, 'storeOffre'])
             ->name('offres.store');
        Route::delete('/offres/{id}',       [EntrepriseController::class, 'deleteOffre'])
             ->name('offres.delete');

        // ── Candidatures ──────────────────────────────────────────
        Route::get('/candidatures',         [EntrepriseController::class, 'candidatures'])
             ->name('candidatures');
        Route::post('/candidatures/{id}/accepter', [EntrepriseController::class, 'accepterCandidature'])
             ->name('candidatures.accepter');
        Route::post('/candidatures/{id}/rejeter',  [EntrepriseController::class, 'rejeterCandidature'])
             ->name('candidatures.rejeter');

        // ── CV d'un candidat (consultation sécurisée) ─────────────
        Route::get('/candidats/{stagiaireId}/cv/voir',         [EntrepriseController::class, 'voirCvCandidat'])
             ->name('candidats.cv.voir');
        Route::get('/candidats/{stagiaireId}/cv/telecharger',  [EntrepriseController::class, 'telechargerCvCandidat'])
             ->name('candidats.cv.telecharger');

        // ── Recherche stagiaires ──────────────────────────────────
        Route::get('/stagiaires',           [EntrepriseController::class, 'stagiaires'])
             ->name('stagiaires');

        // ── Entretiens ────────────────────────────────────────────
        Route::get('/entretiens',           [EntrepriseController::class, 'entretiens'])
             ->name('entretiens');
        Route::post('/entretiens',          [EntrepriseController::class, 'storeEntretien'])
             ->name('entretiens.store');

        // ── Messages ──────────────────────────────────────────────
        Route::get('/messages',             [EntrepriseController::class, 'messages'])
             ->name('messages');

        // ── Notifications ─────────────────────────────────────────
        Route::get('/notifications',        [EntrepriseController::class, 'notifications'])
             ->name('notifications');
        Route::post('/notifications/mark-all-read', [EntrepriseController::class, 'markAllAsRead'])
             ->name('markAllAsRead');

        // ── Statistiques ──────────────────────────────────────────
        Route::get('/statistiques',         [EntrepriseController::class, 'statistiques'])
             ->name('statistiques');

        // ── Paramètres ────────────────────────────────────────────
        Route::get('/parametres',           [EntrepriseController::class, 'parametres'])
             ->name('parametres');
        Route::patch('/parametres',         [EntrepriseController::class, 'updateParametres'])
             ->name('parametres.update');
        Route::patch('/password',           [EntrepriseController::class, 'updatePassword'])
             ->name('password.update');
    });

// ═══════════════════════════════════════════════════════════════
//  ESPACE ADMIN
//  Préfixe : /admin            Nom de base : admin.*
//  Middleware : auth + verified + admin.approved
// ═══════════════════════════════════════════════════════════════

// ── Page d'attente (accessible à tout admin connecté, même pending) ──────────
Route::middleware(['auth', 'verified'])
    ->get('/admin/pending', [AdminController::class, 'pending'])
    ->name('admin.pending');

// ── Toutes les autres routes admin (admin approuvé ou super admin uniquement) ──
Route::middleware(['auth', 'verified', 'admin.approved'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // ── Tableau de bord ───────────────────────────────────────
        Route::get('/dashboard',            [AdminController::class, 'dashboard'])
             ->name('dashboard');

        // ── Demandes d'administration (Super Admin uniquement) ────
        Route::get('/demandes',             [AdminController::class, 'demandes'])
             ->name('demandes');
        Route::post('/demandes/{id}/approuver', [AdminController::class, 'approuverAdmin'])
             ->name('demandes.approuver');
        Route::post('/demandes/{id}/refuser',   [AdminController::class, 'refuserAdmin'])
             ->name('demandes.refuser');
        Route::post('/demandes/{id}/suspendre', [AdminController::class, 'suspendreAdmin'])
             ->name('demandes.suspendre');
        Route::post('/demandes/{id}/reactiver', [AdminController::class, 'reactiverAdmin'])
             ->name('demandes.reactiver');

        // ── Utilisateurs ──────────────────────────────────────────
        Route::get('/utilisateurs',         [AdminController::class, 'utilisateurs'])
             ->name('utilisateurs');
        Route::get('/utilisateurs/create',  [AdminController::class, 'createUser'])
             ->name('utilisateurs.create');
        Route::post('/utilisateurs',        [AdminController::class, 'storeUser'])
             ->name('utilisateurs.store');
        Route::get('/utilisateurs/{id}/edit', [AdminController::class, 'editUser'])
             ->name('utilisateurs.edit');
        Route::patch('/utilisateurs/{id}',  [AdminController::class, 'updateUser'])
             ->name('utilisateurs.update');
        Route::delete('/utilisateurs/{id}', [AdminController::class, 'deleteUser'])
             ->name('utilisateurs.delete');
        Route::post('/utilisateurs/{id}/reset-password', [AdminController::class, 'resetUserPassword'])
             ->name('utilisateurs.reset-password');
        Route::post('/utilisateurs/{id}/toggle-active', [AdminController::class, 'toggleUserActive'])
             ->name('utilisateurs.toggle-active');
        Route::post('/utilisateurs/{id}/impersonate', [AdminController::class, 'impersonateUser'])
             ->name('utilisateurs.impersonate');

        // ── Offres ────────────────────────────────────────────────
        Route::get('/offres',               [AdminController::class, 'offres'])
             ->name('offres');
        Route::delete('/offres/{id}',       [AdminController::class, 'deleteOffre'])
             ->name('offres.delete');

        // ── Candidatures ──────────────────────────────────────────
        Route::get('/candidatures',         [AdminController::class, 'candidatures'])
             ->name('candidatures');

        // ── Statistiques ──────────────────────────────────────────
        Route::get('/statistiques',         [AdminController::class, 'statistiques'])
             ->name('statistiques');

        // ── Journal d'activité ────────────────────────────────────
        Route::get('/journal',              [AdminController::class, 'journal'])
             ->name('journal');

        // ── Notifications ─────────────────────────────────────────
        Route::get('/notifications',        [AdminController::class, 'notifications'])
             ->name('notifications');
        Route::post('/notifications/send',  [AdminController::class, 'sendNotification'])
             ->name('notifications.send');

        // ── Modération ────────────────────────────────────────────
        Route::get('/moderation',           [AdminController::class, 'moderation'])
             ->name('moderation');

        // ── Paramètres ────────────────────────────────────────────
        Route::get('/parametres',           [AdminController::class, 'parametres'])
             ->name('parametres');
        Route::patch('/parametres',         [AdminController::class, 'updateParametres'])
             ->name('parametres.update');
    });

// Routes d'authentification de Breeze
require __DIR__.'/auth.php';

// ═══════════════════════════════════════════════════════════════
//  IMAGES OFFRES
//  Route publique pour afficher les images d'offres
// ═══════════════════════════════════════════════════════════════
Route::get('/offres/{offre}/image', [OffreController::class, 'getImage'])
     ->name('offres.image');

// ═══════════════════════════════════════════════════════════════
//  MESSAGERIE
//  Routes pour la messagerie entre stagiaires et entreprises
// ═══════════════════════════════════════════════════════════════
Route::middleware(['auth', 'verified'])
    ->name('messages.')
    ->group(function () {
        Route::get('/messages', [\App\Http\Controllers\MessageController::class, 'index'])
             ->name('index');
        Route::get('/messages/{user}', [\App\Http\Controllers\MessageController::class, 'show'])
             ->name('show');
        Route::post('/messages/{user}', [\App\Http\Controllers\MessageController::class, 'store'])
             ->name('store');
    });