<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'candidature_id',
        'content',
        'read',
    ];

    protected $casts = [
        'read' => 'boolean',
    ];

    /**
     * Relation avec l'expéditeur
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Relation avec le destinataire
     */
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    /**
     * Relation avec la candidature associée
     */
    public function candidature(): BelongsTo
    {
        return $this->belongsTo(Candidature::class);
    }

    /**
     * Vérifie si l'utilisateur peut voir ce message
     */
    public function canBeViewedBy(User $user): bool
    {
        return $user->id === $this->sender_id || $user->id === $this->receiver_id;
    }

    /**
     * Marquer le message comme lu
     */
    public function markAsRead(): void
    {
        if (!$this->read) {
            $this->update(['read' => true]);
        }
    }
}
