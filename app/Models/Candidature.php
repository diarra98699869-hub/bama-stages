<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Candidature extends Model
{
    use HasFactory;

    protected $fillable = ['stagiaire_id', 'offre_id', 'statut_cand'];

    protected $dates = ['created_at', 'updated_at'];

    // Constantes pour les statuts
    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_ACCEPTEE = 'acceptee';
    const STATUT_REJETEE = 'rejetee';

    /**
     * La candidature appartient à un stagiaire (User)
     */
    public function stagiaire(): BelongsTo
    {
        return $this->belongsTo(User::class, 'stagiaire_id');
    }

    /**
     * La candidature concerne une offre spécifique
     */
    public function offre(): BelongsTo
    {
        return $this->belongsTo(Offre::class, 'offre_id');
    }

    /**
     * Obtenir le label du statut
     */
    public function getStatutLabel()
    {
        return match($this->statut_cand) {
            self::STATUT_EN_ATTENTE => 'En attente',
            self::STATUT_ACCEPTEE => 'Acceptée',
            self::STATUT_REJETEE => 'Rejetée',
            default => 'Inconnu',
        };
    }

    /**
     * Obtenir la couleur du statut
     */
    public function getStatutColor()
    {
        return match($this->statut_cand) {
            self::STATUT_EN_ATTENTE => 'yellow',
            self::STATUT_ACCEPTEE => 'green',
            self::STATUT_REJETEE => 'red',
            default => 'gray',
        };
    }
}