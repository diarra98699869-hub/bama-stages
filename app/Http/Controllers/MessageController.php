<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class MessageController extends Controller
{
    /**
     * Afficher les conversations pour l'utilisateur connecté
     */
    public function index()
    {
        $user = Auth::user();
        
        // Récupérer les conversations (utilisateurs avec qui l'utilisateur a échangé)
        $conversations = $this->getConversations($user);
        
        return view('messages.index', compact('conversations'));
    }

    /**
     * Afficher les messages avec un utilisateur spécifique
     */
    public function show(User $user)
    {
        $currentUser = Auth::user();
        
        // Vérifier que les utilisateurs peuvent communiquer
        if (!$this->canCommunicate($currentUser, $user)) {
            abort(403, 'Vous ne pouvez pas communiquer avec cet utilisateur.');
        }
        
        // Récupérer les messages entre les deux utilisateurs
        $messages = Message::where(function($query) use ($currentUser, $user) {
            $query->where('sender_id', $currentUser->id)
                  ->where('receiver_id', $user->id);
        })->orWhere(function($query) use ($currentUser, $user) {
            $query->where('sender_id', $user->id)
                  ->where('receiver_id', $currentUser->id);
        })
        ->with(['sender', 'receiver'])
        ->orderBy('created_at', 'asc')
        ->get();
        
        // Marquer les messages non lus comme lus
        Message::where('sender_id', $user->id)
               ->where('receiver_id', $currentUser->id)
               ->where('read', false)
               ->update(['read' => true]);
        
        return view('messages.show', compact('user', 'messages'));
    }

    /**
     * Envoyer un message
     */
    public function store(Request $request, User $receiver)
    {
        $sender = Auth::user();
        
        // Vérifier que les utilisateurs peuvent communiquer
        if (!$this->canCommunicate($sender, $receiver)) {
            throw ValidationException::withMessages([
                'content' => 'Vous ne pouvez pas communiquer avec cet utilisateur.',
            ]);
        }
        
        $request->validate([
            'content' => ['required', 'string', 'max:2000'],
        ]);
        
        // Trouver la candidature associée (si elle existe)
        $candidatureId = $this->findRelatedCandidature($sender, $receiver);
        
        // Créer le message
        $message = Message::create([
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'candidature_id' => $candidatureId,
            'content' => $request->content,
            'read' => false,
        ]);
        
        return back()->with('success', 'Message envoyé avec succès.');
    }

    /**
     * Récupérer les conversations de l'utilisateur
     */
    private function getConversations(User $user)
    {
        // Récupérer les utilisateurs avec qui l'utilisateur a échangé des messages
        $conversationUserIds = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->selectRaw('CASE WHEN sender_id = ? THEN receiver_id ELSE sender_id END as other_user_id', [$user->id])
            ->groupBy('other_user_id')
            ->pluck('other_user_id');
        
        // Récupérer les utilisateurs avec qui l'utilisateur peut communiquer (candidatures acceptées)
        $candidatureUserIds = $this->getCommunicationEligibleUsers($user);
        
        // Combiner les deux listes (sans doublons)
        $allUserIds = $conversationUserIds->merge($candidatureUserIds)->unique();
        
        // Charger les utilisateurs avec le dernier message
        $conversations = [];
        foreach ($allUserIds as $otherUserId) {
            $otherUser = User::find($otherUserId);
            if (!$otherUser || !$this->canCommunicate($user, $otherUser)) {
                continue;
            }
            
            $lastMessage = Message::where(function($query) use ($user, $otherUserId) {
                $query->where('sender_id', $user->id)
                      ->where('receiver_id', $otherUserId);
            })->orWhere(function($query) use ($user, $otherUserId) {
                $query->where('sender_id', $otherUserId)
                      ->where('receiver_id', $user->id);
            })->latest()->first();
            
            $unreadCount = Message::where('sender_id', $otherUserId)
                ->where('receiver_id', $user->id)
                ->where('read', false)
                ->count();
            
            $conversations[] = [
                'user' => $otherUser,
                'last_message' => $lastMessage,
                'unread_count' => $unreadCount,
            ];
        }
        
        // Trier par date du dernier message (le plus récent d'abord)
        usort($conversations, function($a, $b) {
            if (!$a['last_message'] && !$b['last_message']) return 0;
            if (!$a['last_message']) return 1;
            if (!$b['last_message']) return -1;
            return $b['last_message']->created_at <=> $a['last_message']->created_at;
        });
        
        return $conversations;
    }

    /**
     * Vérifier si deux utilisateurs peuvent communiquer
     */
    private function canCommunicate(User $user1, User $user2): bool
    {
        // Un utilisateur ne peut pas communiquer avec lui-même
        if ($user1->id === $user2->id) {
            return false;
        }
        
        // Vérifier les rôles : stagiaire <-> entreprise uniquement
        if (!(($user1->isStagiaire() && $user2->isEntreprise()) || 
              ($user1->isEntreprise() && $user2->isStagiaire()))) {
            return false;
        }
        
        // Trouver la candidature entre les deux utilisateurs
        $candidature = $this->findCandidatureBetweenUsers($user1, $user2);
        
        // La communication n'est autorisée que si la candidature est acceptée
        return $candidature && $candidature->statut_cand === 'acceptee';
    }

    /**
     * Trouver une candidature entre deux utilisateurs
     */
    private function findCandidatureBetweenUsers(User $user1, User $user2)
    {
        // Déterminer qui est le stagiaire et qui est l'entreprise
        $stagiaire = $user1->isStagiaire() ? $user1 : $user2;
        $entreprise = $user1->isEntreprise() ? $user1 : $user2;
        
        if (!$stagiaire->isStagiaire() || !$entreprise->isEntreprise()) {
            return null;
        }
        
        // CORRECTION: Chercher une candidature ACCEPTÉE (pas juste la première)
        return Candidature::where('stagiaire_id', $stagiaire->id)
            ->where('statut_cand', 'acceptee')  // ← NOUVEAU: Filtre sur acceptée
            ->whereHas('offre', function($query) use ($entreprise) {
                $query->where('entreprise_id', $entreprise->id);
            })
            ->first();
    }

    /**
     * Trouver la candidature associée à une conversation
     */
    private function findRelatedCandidature(User $sender, User $receiver)
    {
        $candidature = $this->findCandidatureBetweenUsers($sender, $receiver);
        return $candidature ? $candidature->id : null;
    }

    /**
     * Récupérer les utilisateurs avec qui l'utilisateur peut communiquer
     */
    private function getCommunicationEligibleUsers(User $user)
    {
        if ($user->isStagiaire()) {
            // Pour un stagiaire : entreprises qui ont accepté ses candidatures
            return Candidature::where('stagiaire_id', $user->id)
                ->where('statut_cand', 'acceptee')
                ->with('offre.entreprise')
                ->get()
                ->pluck('offre.entreprise.id')
                ->unique()
                ->filter()
                ->toArray();
        } elseif ($user->isEntreprise()) {
            // Pour une entreprise : stagiaires dont les candidatures ont été acceptées
            return Candidature::whereHas('offre', function($query) use ($user) {
                    $query->where('entreprise_id', $user->id);
                })
                ->where('statut_cand', 'acceptee')
                ->pluck('stagiaire_id')
                ->unique()
                ->toArray();
        }
        
        return [];
    }
}