<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    public function sendEmailVerificationNotification(): void
    {
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        \Illuminate\Support\Facades\Cache::put(
            'email_otp_' . $this->id,
            [
                'hash'     => \Illuminate\Support\Facades\Hash::make($otp),
                'attempts' => 0,
            ],
            now()->addMinutes(15)
        );

        $this->notify(new \App\Notifications\VerifyEmailNotification($otp));
    }

    // ── Constantes des statuts admin ──────────────────────────────────────────
    const ADMIN_PENDING  = 'pending';
    const ADMIN_APPROVED = 'approved';
    const ADMIN_REJECTED = 'rejected';

    protected $fillable = [
        'name',
        'email',
        'email_verified_at',
        'password',
        'remember_token',
        'role_user',
        'admin_status',
        'is_super_admin',
        'cv_path',
        'avatar_path',
        'telephone',
        'ville',
        'universite',
        'filiere',
        'niveau',
        'disponibilite',
        'competences',
        'experiences',
        'biographie',
        'secteur',
        'description',
        'adresse',
        'site_web',
        'nb_employes',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_super_admin'    => 'boolean',
        ];
    }

    // ── Relations ─────────────────────────────────────────────────────────────

    /** Une entreprise possède plusieurs offres */
    public function offres(): HasMany
    {
        return $this->hasMany(Offre::class, 'entreprise_id');
    }

    /** Un stagiaire possède plusieurs candidatures */
    public function candidatures(): HasMany
    {
        return $this->hasMany(Candidature::class, 'stagiaire_id');
    }

    /** Un utilisateur possède plusieurs notifications */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    // ── Helpers de rôle ───────────────────────────────────────────────────────
    // IMPORTANT : la casse correspond exactement aux valeurs stockées en BDD
    // ('Stagiaire', 'Entreprise', 'Admin')

    public function isStagiaire(): bool
    {
        return $this->role_user === 'Stagiaire';
    }

    public function isEntreprise(): bool
    {
        return $this->role_user === 'Entreprise';
    }

    public function isAdmin(): bool
    {
        return $this->role_user === 'Admin';
    }

    /** Super Admin : tous les droits, gère les autres admins */
    public function isSuperAdmin(): bool
    {
        return $this->role_user === 'Admin' && $this->is_super_admin === true;
    }

    /** Admin dont la demande est en attente de validation */
    public function isPendingAdmin(): bool
    {
        return $this->role_user === 'Admin'
            && $this->admin_status === self::ADMIN_PENDING;
    }

    /** Admin dont la demande a été approuvée (accès complet) */
    public function isApprovedAdmin(): bool
    {
        return $this->role_user === 'Admin'
            && $this->admin_status === self::ADMIN_APPROVED;
    }

    /** Admin dont la demande a été refusée */
    public function isRejectedAdmin(): bool
    {
        return $this->role_user === 'Admin'
            && $this->admin_status === self::ADMIN_REJECTED;
    }

    /**
     * L'utilisateur a accès au panneau d'administration.
     * Un super admin ou un admin approuvé ont accès.
     */
    public function canAccessAdmin(): bool
    {
        if (! $this->isAdmin()) {
            return false;
        }
        return $this->isSuperAdmin() || $this->isApprovedAdmin();
    }

    /**
     * Retourne l'URL de la photo de profil / logo (upload personnalisé en priorité, puis logo partenaire).
     */
    public function avatarUrl(): ?string
    {
        if (!empty($this->avatar_path)) {
            return asset('storage/' . $this->avatar_path);
        }

        return $this->partnerLogoUrl();
    }

    /**
     * Retourne l'URL du logo officiel (ou du logo personnalisé uploadé par l'entreprise).
     */
    public function partnerLogoUrl(): ?string
    {
        if (!empty($this->avatar_path)) {
            return asset('storage/' . $this->avatar_path);
        }

        $name = mb_strtolower($this->name ?? '');
        $map = [
            'orange'   => 'images/partners/orange.jpg',
            'malitel'  => 'images/partners/sotelma.jpg',
            'sotelma'  => 'images/partners/sotelma.jpg',
            'moov'     => 'images/partners/sotelma.jpg',
            'bms'      => 'images/partners/bms.png',
            'bdm'      => 'images/partners/bms.png',
            'edm'      => 'images/partners/edm.jpg',
            'bramali'  => 'images/partners/bramali.jpg',
            'afribone' => 'images/partners/afribone.png',
            'unicef'   => 'images/partners/unicef.png',
        ];

        foreach ($map as $needle => $path) {
            if (str_contains($name, $needle)) {
                return asset($path);
            }
        }

        return null;
    }
}
