@php
// Déterminer le layout basé sur le rôle de l'utilisateur
$role = Auth::user()->role_user;
$layout = match($role) {
    'Stagiaire' => 'layouts.stagiaire',
    'Entreprise' => 'layouts.entreprise',
    default => 'layouts.app',
};
@endphp

@extends($layout)

@php $pageTitle = 'Messages'; @endphp
@section('title', 'Messages')

@section('page-css')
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
    max-width: 70%;
    word-wrap: break-word;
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
@endsection

@section('content')

<div class="d-flex align-items-center justify-content-between gap-3 mb-3" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;
                   color:#0f172a;margin-bottom:.2rem">Messages</h4>
        <p style="color:#64748b;font-size:.88rem;margin:0">
            Communiquez directement avec vos partenaires.
        </p>
    </div>
</div>

<div class="msg-wrapper" data-sp-animate>

    {{-- Colonne gauche : conversations --}}
    <div class="msg-sidebar">

        {{-- Recherche --}}
        <div style="padding:.85rem 1rem;border-bottom:1px solid var(--sp-border)">
            <div style="position:relative">
                <i class="bi bi-search"
                   style="position:absolute;left:.8rem;top:50%;transform:translateY(-50%);
                          color:#94a3b8;font-size:.8rem"></i>
                <input type="text"
                       id="searchInput"
                       placeholder="Rechercher une conversation…"
                       style="width:100%;padding:.5rem .8rem .5rem 2.2rem;
                              border:1.5px solid var(--sp-border);border-radius:10px;
                              font-size:.82rem;background:#f6f8ff;color:var(--sp-text);
                              outline:none;transition:border-color .2s"
                       onfocus="this.style.borderColor='#1447e6'"
                       onblur="this.style.borderColor='var(--sp-border)'">
            </div>
        </div>

        {{-- Liste conversations --}}
        <div style="flex:1;overflow-y:auto">
            @if($conversations && count($conversations) > 0)
                @foreach($conversations as $conv)
                @php
                    $otherUser = $conv['user'];
                    $lastMsg = $conv['last_message'];
                    $unread = $conv['unread_count'];
                    $initials = strtoupper(substr($otherUser->name ?? 'U', 0, 2));
                    $colors = ['#1447e6', '#f97316', '#16a34a', '#0ea5e9', '#f59e0b', '#9333ea'];
                    $colorIdx = ($otherUser->id) % count($colors);
                    $color = $colors[$colorIdx];
                @endphp
                <a href="{{ route('messages.show', $otherUser) }}"
                   class="msg-conv-item"
                   style="text-decoration:none">
                    {{-- Avatar --}}
                    <div style="width:44px;height:44px;border-radius:50%;
                                background:{{ $color }};color:#fff;
                                font-family:'Poppins',sans-serif;font-weight:800;
                                font-size:.9rem;display:flex;align-items:center;
                                justify-content:center;flex-shrink:0;position:relative">
                        {{ $initials }}
                        @if($unread > 0)
                        <span style="position:absolute;top:-2px;right:-2px;
                                     width:20px;height:20px;border-radius:50%;
                                     background:#ef4444;color:#fff;font-size:.65rem;
                                     font-weight:700;border:2px solid #fff;
                                     display:flex;align-items:center;justify-content:center">
                            {{ min($unread, 9) }}{{ $unread > 9 ? '+' : '' }}
                        </span>
                        @endif
                    </div>
                    {{-- Texte --}}
                    <div style="flex:1;min-width:0">
                        <div class="d-flex justify-content-between align-items-center">
                            <span style="font-weight:{{ $unread > 0 ? '700' : '600' }};
                                         font-size:.875rem;color:#0f172a">
                                {{ $otherUser->name }}
                            </span>
                            @if($lastMsg)
                            <span style="font-size:.7rem;color:#94a3b8;flex-shrink:0">
                                {{ $lastMsg->created_at->diffForHumans() }}
                            </span>
                            @endif
                        </div>
                        <div style="font-size:.78rem;color:#94a3b8;
                                    white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
                                    font-weight:{{ $unread > 0 ? '600' : '400' }};
                                    color:{{ $unread > 0 ? '#334155' : '#94a3b8' }}">
                            @if($lastMsg)
                                @if($lastMsg->sender_id === Auth::id())
                                    Vous: {{ Str::limit($lastMsg->content, 40) }}
                                @else
                                    {{ Str::limit($lastMsg->content, 40) }}
                                @endif
                            @else
                                (Aucun message)
                            @endif
                        </div>
                    </div>
                </a>
                @endforeach
            @else
            <div style="display:flex;flex-direction:column;align-items:center;
                        justify-content:center;height:100%;color:#94a3b8;
                        padding:2rem;text-align:center">
                <i class="bi bi-chat-dots" style="font-size:2.5rem;margin-bottom:1rem;opacity:.5"></i>
                <p style="font-size:.875rem;margin:0">Aucune conversation pour le moment.</p>
                <p style="font-size:.8rem;color:#cbd5e1;margin-top:.5rem">
                    Vos conversations apparaîtront ici.
                </p>
            </div>
            @endif
        </div>

    </div>

    {{-- Colonne droite : discussion --}}
    <div class="msg-chat">
        @if($conversations && count($conversations) > 0)
            {{-- Rediriger vers la première conversation --}}
            @php
                $firstConv = $conversations[0];
                $firstUser = $firstConv['user'];
            @endphp
            <script>window.location.href = "{{ route('messages.show', $firstUser) }}";</script>
        @else
        <div style="display:flex;flex-direction:column;align-items:center;
                    justify-content:center;height:100%;color:#94a3b8">
            <i class="bi bi-chat-left-dots" style="font-size:3rem;margin-bottom:1rem;opacity:.3"></i>
            <p style="font-size:1rem;margin:0">Pas de conversation sélectionnée.</p>
            <p style="font-size:.875rem;color:#cbd5e1;margin-top:.5rem">
                Sélectionnez une conversation à gauche.
            </p>
        </div>
        @endif
    </div>

</div>

@endsection
