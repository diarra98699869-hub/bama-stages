<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entretien extends Model
{
    protected $fillable = [
        'entreprise_id',
        'stagiaire_id',
        'candidature_id',
        'poste',
        'date_entretien',
        'heure_entretien',
        'type',
        'lieu',
        'notes',
        'statut',
    ];

    protected $casts = [
        'date_entretien' => 'date',
    ];

    public function entreprise(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entreprise_id');
    }

    public function stagiaire(): BelongsTo
    {
        return $this->belongsTo(User::class, 'stagiaire_id');
    }

    public function candidature(): BelongsTo
    {
        return $this->belongsTo(Candidature::class);
    }
}
