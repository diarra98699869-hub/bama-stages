<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Offre extends Model
{
    use HasFactory;
    protected $fillable = [
        'entreprise_id',
        'titre_offre',
        'desc_offre',
        'affiche_path',
    ];

    protected $dates = ['created_at', 'updated_at'];

    /**
     * La relation avec l'entreprise (User)
     */
    public function entreprise(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entreprise_id');
    }

    /**
     * Les candidatures pour cette offre
     */
    public function candidatures(): HasMany
    {
        return $this->hasMany(Candidature::class, 'offre_id');
    }

    /**
     * Nombre de candidatures pour cette offre
     */
    public function getCandidaturesCount()
    {
        return $this->candidatures()->count();
    }

    /**
     * Vérifier si l'offre a une affiche
     */
    public function hasAffiche()
    {
        return !is_null($this->affiche_path) && file_exists(storage_path('app/public/' . $this->affiche_path));
    }
}
