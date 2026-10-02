@extends('layouts.stagiaire')

@php $pageTitle = 'Notifications'; @endphp
@section('title', 'Notifications')

@section('content')

{{-- ── Bouton retour au tableau de bord ──────────────────── --}}
<div style="margin-bottom:1.5rem">
    <a href="{{ route('stagiaire.dashboard') }}"
       style="display:inline-flex;align-items:center;gap:.5rem;
              padding:.5rem 1rem;border-radius:10px;
              background:#f8fafc;color:#1447e6;text-decoration:none;
              font-size:.85rem;font-weight:600;
              transition:all .2s;border:1px solid #e2e8f5"
       onmouseover="this.style.background='#eff6ff';this.style.borderColor='#1447e6'"
       onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f5'">
        <i class="bi bi-arrow-left"></i> Retour au tableau de bord
    </a>
</div>

<div class="d-flex align-items-center justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;
                   color:#0f172a;margin-bottom:.2rem">Notifications</h4>
        <p style="color:#64748b;font-size:.88rem;margin:0">
            Restez informé des dernières activités liées à votre compte.
        </p>
    </div>
    @php
    $unreadCount = isset($notifications) ? $notifications->where('read', false)->count() : 0;
    @endphp
    @if($unreadCount > 0)
    <button class="sp-btn sp-btn-ghost sp-btn-sm"
            onclick="fetch('{{ route('stagiaire.markAllAsRead') }}', { method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} }).then(() => location.reload())">
        <i class="bi bi-check2-all"></i> Tout marquer comme lu
    </button>
    @endif
</div>

{{-- Compteur non lus --}}
@if($unreadCount > 0)
<div style="background:#eff6ff;border:1.5px solid #bfdbfe;border-radius:14px;
            padding:.85rem 1.25rem;margin-bottom:1.25rem;
            display:flex;align-items:center;gap:.75rem" data-sp-animate>
    <i class="bi bi-bell-fill" style="color:#1447e6;font-size:1.1rem"></i>
    <span style="font-size:.875rem;font-weight:600;color:#1447e6">
        {{ $unreadCount }} notification(s) non lue(s)
    </span>
</div>
@endif

{{-- Liste notifications --}}
@if(isset($notifications) && $notifications->count() > 0)
<div class="sp-card" data-sp-animate>
    <div class="sp-card-body p-0">
        @foreach($notifications as $n)
        @php
        $iconMap = [
            'success' => ['bi-check-circle-fill', '#dcfce7', '#16a34a'],
            'info'    => ['bi-bell-fill', '#eff6ff', '#1447e6'],
            'warning' => ['bi-exclamation-circle-fill', '#fef3c7', '#d97706'],
            'danger'  => ['bi-x-circle-fill', '#fee2e2', '#ef4444'],
        ];
        [$icon, $bg, $ic] = $iconMap[$n->type] ?? ['bi-bell-fill', '#eff6ff', '#1447e6'];
        @endphp
        <div class="notif-item"
             style="display:flex;align-items:flex-start;gap:1rem;
                    padding:1.1rem 1.5rem;
                    background:{{ !$n->read ? '#f8fbff' : 'transparent' }};
                    border-bottom:{{ !$loop->last ? '1px solid #f1f5f9' : 'none' }};
                    transition:background .2s;cursor:pointer;position:relative"
             onmouseover="this.style.background='#f8faff'"
             onmouseout="this.style.background='{{ !$n->read ? '#f8fbff' : 'transparent' }}'">

            {{-- Point non-lu --}}
            @if(!$n->read)
            <div style="position:absolute;top:1.2rem;left:.6rem;
                        width:8px;height:8px;border-radius:50%;
                        background:#1447e6;flex-shrink:0"></div>
            @endif

            {{-- Icône --}}
            <div style="width:44px;height:44px;border-radius:12px;
                        background:{{ $bg }};color:{{ $ic }};
                        font-size:1.1rem;display:flex;align-items:center;
                        justify-content:center;flex-shrink:0;margin-left:.5rem">
                <i class="bi {{ $icon }}"></i>
            </div>

            {{-- Contenu --}}
            <div style="flex:1;min-width:0">
                <div class="d-flex align-items-start justify-content-between gap-2">
                    <div style="font-weight:700;font-size:.875rem;color:#0f172a;
                                margin-bottom:.25rem">
                        {{ $n->titre }}
                    </div>
                    <span style="font-size:.72rem;color:#94a3b8;
                                 white-space:nowrap;flex-shrink:0">
                        {{ $n->created_at->diffForHumans() }}
                    </span>
                </div>
                <p style="font-size:.82rem;color:#64748b;line-height:1.65;margin:0">
                    {{ $n->message }}
                </p>
                <div style="font-size:.72rem;color:#94a3b8;margin-top:.35rem">
                    <em>De: {{ $n->sender }}</em>
                </div>
            </div>

        </div>
        @endforeach
    </div>
</div>
@else
<div class="sp-card" data-sp-animate>
    <div class="sp-card-body" style="text-align: center; padding: 3rem 2rem;">
        <i class="bi bi-bell" style="font-size: 3rem; color: #94a3b8; margin-bottom: 1rem;"></i>
        <p style="color: #64748b; font-size: 0.95rem;">Aucune notification pour le moment.</p>
        <p style="color: #94a3b8; font-size: 0.85rem;">Vous serez notifié des mises à jour importantes ici.</p>
    </div>
</div>
@endif

@endsection
