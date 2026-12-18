@php
// Déterminer le layout basé sur le rôle de l'utilisateur
$role = Auth::user()->role_user;
$layout = match($role) {
    'Stagiaire' => 'layouts.stagiaire',
    'Entreprise' => 'layouts.entreprise',
    default => 'layouts.app',
};
$otherUser = $user;
$currentUser = Auth::user();
@endphp

@extends($layout)

@php $pageTitle = 'Messages'; @endphp
@section('title', 'Messages')

@section('content')

{{-- Variables utiles pour toute la vue --}}
@php
$initials = strtoupper(substr($otherUser->name ?? 'U', 0, 2));
$colors = ['#1447e6', '#f97316', '#16a34a', '#0ea5e9', '#f59e0b', '#9333ea'];
$colorIdx = ($otherUser->id) % count($colors);
$color = $colors[$colorIdx];
@endphp

<style>
.msg-wrapper {
    display: flex;
    height: calc(100vh - 140px);
    min-height: 500px;
    background: #fff;
    border: 1.5px solid var(--sp-border);
    border-radius: var(--sp-radius-lg);
    overflow: hidden;
    box-shadow: var(--sp-shadow);
}
.msg-sidebar {
    width: 320px;
    min-width: 280px;
    border-right: 1px solid var(--sp-border);
    display: flex;
    flex-direction: column;
    background: #fff;
}
.msg-chat {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-width: 0;
    background: #f8faff;
}
.msg-chat-header {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--sp-border);
    background: #fff;
    display: flex;
    align-items: center;
    gap: .85rem;
}
.msg-chat-body {
    flex: 1;
    overflow-y: auto;
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}
.msg-chat-footer {
    padding: 1rem 1.25rem;
    border-top: 1px solid var(--sp-border);
    background: #fff;
    display: flex;
    align-items: flex-end;
    gap: .75rem;
}
.msg-input {
    flex: 1;
    border: 1.5px solid var(--sp-border);
    border-radius: 12px;
    padding: .65rem 1rem;
    font-size: .875rem;
    color: var(--sp-text);
    background: var(--sp-bg);
    outline: none;
    resize: none;
    max-height: 120px;
    line-height: 1.5;
    transition: border-color .2s;
    font-family: 'Inter', sans-serif;
}
.msg-input:focus {
    border-color: var(--sp-primary);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(20,71,230,.08);
}
.msg-send-btn {
    width: 42px; height: 42px;
    border-radius: 12px;
    background: var(--sp-primary);
    border: none;
    color: #fff;
    font-size: 1rem;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all .2s;
    flex-shrink: 0;
}
.msg-send-btn:hover {
    background: var(--sp-primary-dk);
    transform: scale(1.05);
}
.msg-bubble {
    padding: .65rem 1rem;
    border-radius: 12px;
    font-size: .875rem;
    line-height: 1.5;
    width: fit-content;
    max-width: 75%;
    min-width: 60px;
    white-space: normal;
    word-break: normal;
    overflow-wrap: anywhere;
}
.msg-bubble-in {
    background: #e2e8f5;
    color: #0f172a;
}
.msg-bubble-out {
    background: #1447e6;
    color: #fff;
}
.msg-conv-item {
    padding: .85rem 1rem;
    border-bottom: 1px solid #f1f5f9;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: .85rem;
    transition: background .2s;
    text-decoration: none;
    color: inherit;
}
.msg-conv-item:hover {
    background: #f8faff;
}
.msg-conv-item.active {
    background: #eff6ff;
    border-right: 3px solid #1447e6;
}
@media (max-width: 767.98px) {
    .msg-sidebar { display: none; }
    .msg-wrapper { height: calc(100vh - 120px); }
}
</style>

<div class="d-flex align-items-center justify-content-between gap-3 mb-3" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;
                   color:#0f172a;margin-bottom:.2rem">Messages</h4>
        <p style="color:#64748b;font-size:.88rem;margin:0">
            Conversation avec {{ $otherUser->name }}
        </p>
    </div>
</div>

<div class="msg-wrapper" data-sp-animate>

    {{-- Colonne gauche : conversations (liste) --}}
    <div class="msg-sidebar">
        {{-- Recherche --}}
        <div style="padding:.85rem 1rem;border-bottom:1px solid var(--sp-border)">
            <div style="position:relative">
                <i class="bi bi-search" style="position:absolute;left:.8rem;top:50%;
                    transform:translateY(-50%);color:#94a3b8;font-size:.8rem"></i>
                <input type="text" placeholder="Rechercher une conversation…"
                       style="width:100%;padding:.5rem .8rem .5rem 2.2rem;
                              border:1.5px solid var(--sp-border);border-radius:10px;
                              font-size:.82rem;background:#f6f8ff;color:var(--sp-text);
                              outline:none;transition:border-color .2s"
                       onfocus="this.style.borderColor='#1447e6'"
                       onblur="this.style.borderColor='var(--sp-border)'">
            </div>
        </div>

        {{-- Lien retour à conversations --}}
        <div style="padding:.85rem 1rem;border-bottom:1px solid var(--sp-border)">
            <a href="{{ route('messages.index') }}"
               style="display:flex;align-items:center;gap:.5rem;
                      padding:.5rem .7rem;border-radius:8px;
                      font-size:.82rem;color:#1447e6;
                      text-decoration:none;transition:background .2s"
               onmouseover="this.style.background='#eff6ff'"
               onmouseout="this.style.background='transparent'">
                <i class="bi bi-chevron-left" style="font-size:.8rem"></i>
                Retour aux conversations
            </a>
        </div>

        {{-- Conversation actuelle --}}
        <div class="msg-conv-item active"
             style="background:#eff6ff;border-right:3px solid #1447e6;pointer-events:none">
            @php
                $colors = ['#1447e6', '#f97316', '#16a34a', '#0ea5e9', '#f59e0b', '#9333ea'];
                $colorIdx = ($otherUser->id) % count($colors);
                $color = $colors[$colorIdx];
                $initials = strtoupper(substr($otherUser->name ?? 'U', 0, 2));
            @endphp
            <div style="width:44px;height:44px;border-radius:50%;
                        background:{{ $color }};color:#fff;
                        font-family:'Poppins',sans-serif;font-weight:800;
                        font-size:.9rem;display:flex;align-items:center;
                        justify-content:center;flex-shrink:0">
                {{ $initials }}
            </div>
            <div style="flex:1;min-width:0">
                <div style="font-weight:700;font-size:.875rem;color:#0f172a">
                    {{ $otherUser->name }}
                </div>
                <div style="font-size:.75rem;color:#94a3b8">
                    {{ ucfirst($otherUser->role_user) }}
                </div>
            </div>
        </div>
    </div>

    {{-- Colonne droite : discussion active --}}
    <div class="msg-chat">

        {{-- Header --}}
        <div class="msg-chat-header">
            <div style="width:40px;height:40px;border-radius:50%;
                        background:{{ $color }};color:#fff;font-family:'Poppins',sans-serif;
                        font-weight:800;font-size:.88rem;display:flex;
                        align-items:center;justify-content:center;flex-shrink:0">
                {{ $initials }}
            </div>
            <div style="flex:1;min-width:0">
                <div style="font-family:'Poppins',sans-serif;font-weight:700;
                            font-size:.95rem;color:#0f172a">{{ $otherUser->name }}</div>
                <div style="font-size:.75rem;color:#94a3b8;display:flex;
                            align-items:center;gap:.35rem">
                    <span style="width:7px;height:7px;border-radius:50%;
                                 background:#16a34a;display:inline-block"></span>
                    {{ ucfirst($otherUser->role_user) }}
                </div>
            </div>
        </div>

        {{-- Messages --}}
        <div class="msg-chat-body" id="chatBody">

            @if($messages && count($messages) > 0)
                {{-- Grouper par date --}}
                @php
                    $messagesByDate = $messages->groupBy(fn($m) => $m->created_at->toDateString());
                @endphp

                @foreach($messagesByDate as $date => $dayMessages)
                <div class="text-center">
                    <span style="background:#e2e8f5;color:#64748b;font-size:.72rem;
                                 font-weight:600;padding:.25rem .9rem;border-radius:99px">
                        @php
                            $msgDate = \Carbon\Carbon::parse($date);
                            if ($msgDate->isToday()) {
                                echo 'Aujourd\'hui';
                            } elseif ($msgDate->isYesterday()) {
                                echo 'Hier';
                            } else {
                                echo $msgDate->format('d M Y');
                            }
                        @endphp
                    </span>
                </div>

                @foreach($dayMessages as $msg)
                <div class="d-flex {{ $msg->sender_id === $currentUser->id ? 'justify-content-end' : 'justify-content-start' }} align-items-end gap-2">

                    @if($msg->sender_id !== $currentUser->id)
                    <div style="width:32px;height:32px;border-radius:50%;background:{{ $color }};
                                color:#fff;font-size:.72rem;font-weight:800;
                                display:flex;align-items:center;justify-content:center;
                                flex-shrink:0">{{ $initials }}</div>
                    @endif

                    <div>
                        <div class="msg-bubble {{ $msg->sender_id === $currentUser->id ? 'msg-bubble-out' : 'msg-bubble-in' }}">
                            {{ $msg->content }}
                        </div>
                        <div style="font-size:.68rem;color:#94a3b8;margin-top:.3rem;
                                    text-align:{{ $msg->sender_id === $currentUser->id ? 'right' : 'left' }}">
                            {{ $msg->created_at->format('H:i') }}
                            @if($msg->sender_id === $currentUser->id)
                            &nbsp;<i class="bi {{ $msg->read ? 'bi-check2-all' : 'bi-check2' }}"
                                     style="color:{{ $msg->read ? '#60a5fa' : '#94a3b8' }}"></i>
                            @endif
                        </div>
                    </div>

                    @if($msg->sender_id === $currentUser->id)
                    <div style="width:32px;height:32px;border-radius:50%;
                                background:linear-gradient(135deg,#1447e6,#60a5fa);
                                color:#fff;font-size:.72rem;font-weight:800;
                                display:flex;align-items:center;justify-content:center;
                                flex-shrink:0">
                        {{ strtoupper(substr($currentUser->name ?? 'U', 0, 2)) }}
                    </div>
                    @endif

                </div>
                @endforeach
                @endforeach

            @else
            <div class="text-center" style="flex:1;display:flex;flex-direction:column;
                align-items:center;justify-content:center;color:#94a3b8">
                <i class="bi bi-chat-left-dots" style="font-size:2.5rem;margin-bottom:1rem;opacity:.5"></i>
                <p style="font-size:.875rem;margin:0">Aucun message pour le moment.</p>
                <p style="font-size:.8rem;color:#cbd5e1;margin-top:.5rem">
                    Envoyez un message pour commencer la conversation.
                </p>
            </div>
            @endif

        </div>

        {{-- Footer : zone de saisie --}}
        <div class="msg-chat-footer">
            <form method="POST" action="{{ route('messages.store', $otherUser) }}"
                  class="d-flex align-items-flex-end gap-2" style="width:100%">
                @csrf

                {{-- Textarea --}}
                <textarea name="content"
                          class="msg-input"
                          rows="1"
                          placeholder="Écrivez votre message…"
                          onkeydown="handleMsgKey(event)"
                          oninput="autoResize(this)"
                          required></textarea>

                {{-- Envoyer --}}
                <button type="submit" class="msg-send-btn" title="Envoyer (Entrée)">
                    <i class="bi bi-send-fill"></i>
                </button>
            </form>
        </div>

    </div>

</div>

@endsection

@section('page-scripts')
<script>
/* Auto-scroll vers le bas */
const chatBody = document.getElementById('chatBody');
if (chatBody) {
    chatBody.scrollTop = chatBody.scrollHeight;
}

/* Auto-resize textarea */
function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 120) + 'px';
}

/* Envoyer avec Entrée (Shift+Entrée = saut de ligne) */
function handleMsgKey(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        e.target.closest('form').submit();
    }
}

// Auto-scroll après envoi
window.addEventListener('load', function() {
    const chatBody = document.getElementById('chatBody');
    if (chatBody) {
        chatBody.scrollTop = chatBody.scrollHeight;
    }
});
</script>
@endsection
