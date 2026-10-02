@extends('layouts.admin')
@php $pageTitle = 'Notifications'; @endphp
@section('title', 'Notifications')

@section('content')

{{-- ── Bouton retour au tableau de bord ──────────────────── --}}
<div style="margin-bottom:1.5rem">
    <a href="{{ route('admin.dashboard') }}"
       style="display:inline-flex;align-items:center;gap:.5rem;
              padding:.5rem 1rem;border-radius:10px;
              background:#f8fafc;color:#dc2626;text-decoration:none;
              font-size:.85rem;font-weight:600;
              transition:all .2s;border:1px solid #e2e8f5"
       onmouseover="this.style.background='#fee2e2';this.style.borderColor='#dc2626'"
       onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f5'">
        <i class="bi bi-arrow-left"></i> Retour au tableau de bord
    </a>
</div>

<div class="d-flex align-items-center justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;color:#0f172a;margin-bottom:.2rem">
            Notifications & Annonces
        </h4>
        <p style="color:#64748b;font-size:.875rem;margin:0">Envoyez des messages et des annonces aux utilisateurs.</p>
    </div>
</div>

<div class="row g-4">

    {{-- Formulaire envoi --}}
    <div class="col-lg-7" data-sp-animate>
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-megaphone-fill me-2" style="color:#dc2626"></i>
                    Envoyer une annonce
                </h6>
            </div>
            <div class="sp-card-body">
                <form method="POST" action="{{ route('admin.notifications.send') }}" class="notif-form">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="sp-form-label">Destinataires *</label>
                        <select name="destinataires" class="sp-form-control" required>
                            <option value="">-- Sélectionnez les destinataires --</option>
                            <option value="stagiaires">Stagiaires uniquement</option>
                            <option value="entreprises">Entreprises uniquement</option>
                            <option value="tous">Tous les utilisateurs</option>
                        </select>
                        @error('destinataires')
                        <div style="font-size:.72rem;color:#dc2626;margin-top:.3rem">
                            <i class="bi bi-exclamation-circle-fill me-1"></i>{{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="sp-form-label">Titre de l'annonce *</label>
                        <input type="text" name="titre" class="sp-form-control"
                               placeholder="Ex : Nouvelle fonctionnalité disponible…" required
                               minlength="3" maxlength="200"
                               value="{{ old('titre') }}">
                        @error('titre')
                        <div style="font-size:.72rem;color:#dc2626;margin-top:.3rem">
                            <i class="bi bi-exclamation-circle-fill me-1"></i>{{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="sp-form-label">Message *</label>
                        <textarea name="message" rows="5" class="sp-form-control"
                                  placeholder="Rédigez votre message ici…" required
                                  minlength="10" maxlength="5000">{{ old('message') }}</textarea>
                        <div style="font-size:.72rem;color:#94a3b8;margin-top:.3rem">
                            <i class="bi bi-info-circle me-1"></i>Minimum 10 caractères
                        </div>
                        @error('message')
                        <div style="font-size:.72rem;color:#dc2626;margin-top:.3rem">
                            <i class="bi bi-exclamation-circle-fill me-1"></i>{{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="sp-form-label">Type d'annonce *</label>
                        <div class="d-flex gap-3 flex-wrap">
                            @foreach([['info','ℹ️ Information','#eff6ff','#1447e6'],
                                       ['success','✅ Succès','#dcfce7','#16a34a'],
                                       ['warning','⚠️ Avertissement','#fef3c7','#d97706'],
                                       ['danger','🚨 Urgent','#fee2e2','#ef4444']] as [$v,$l,$bg,$ic])
                            <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;font-size:.875rem;
                                        padding:.4rem .8rem;border-radius:10px;border:1.5px solid transparent;
                                        background:#fff;transition:all .2s"
                                   onmouseover="this.style.borderColor='{{ $ic }}'"
                                   onmouseout="this.style.borderColor='transparent'">
                                <input type="radio" name="type" value="{{ $v }}"
                                       {{ old('type', 'info') === $v ? 'checked' : '' }}
                                       style="accent-color:{{ $ic }}">
                                <span style="background:{{ $bg }};color:{{ $ic }};padding:.2rem .7rem;
                                             border-radius:99px;font-size:.75rem;font-weight:600;white-space:nowrap">
                                    {{ $l }}
                                </span>
                            </label>
                            @endforeach
                        </div>
                        @error('type')
                        <div style="font-size:.72rem;color:#dc2626;margin-top:.3rem">
                            <i class="bi bi-exclamation-circle-fill me-1"></i>{{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <button type="reset" class="sp-btn sp-btn-ghost">
                            <i class="bi bi-x-circle"></i> Réinitialiser
                        </button>
                        <button type="submit" class="sp-btn sp-btn-red">
                            <i class="bi bi-send-fill"></i> Envoyer à {{ session('destinataires_count', '?') }} destinataire(s)
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Historique --}}
    <div class="col-lg-5" data-sp-animate data-delay="100">
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-clock-history me-2" style="color:#64748b"></i>
                    Historique (10 dernières)
                </h6>
            </div>
            <div class="sp-card-body p-0">
                @php
                // Récupérer les 10 dernières notifications envoyées (par GROUP BY sur titre+sender+created_at)
                $historique = \App\Models\Notification::selectRaw('titre, type, sender, created_at, COUNT(*) as count')
                    ->groupBy('titre', 'type', 'sender', 'created_at')
                    ->orderByDesc('created_at')
                    ->limit(10)
                    ->get();
                @endphp
                
                @if($historique->count() > 0)
                    @foreach($historique as $h)
                    @php
                    $iconMap = [
                        'success' => 'bi-check-circle-fill',
                        'info'    => 'bi-bell-fill',
                        'warning' => 'bi-exclamation-circle-fill',
                        'danger'  => 'bi-x-circle-fill',
                    ];
                    $colorMap = [
                        'success' => '#16a34a',
                        'info'    => '#1447e6',
                        'warning' => '#d97706',
                        'danger'  => '#ef4444',
                    ];
                    @endphp
                    <div style="padding:1rem 1.4rem;border-bottom:1px solid #e2e8f0;display:flex;align-items:flex-start;gap:.75rem"
                         onmouseover="this.style.background='#f8fafc'"
                         onmouseout="this.style.background='transparent'">
                        <div style="width:32px;height:32px;border-radius:8px;background:{{ $colorMap[$h->type] ?? '#94a3b8' }};
                                   opacity:0.15;display:flex;align-items:center;justify-content:center;flex-shrink:0;
                                   color:{{ $colorMap[$h->type] ?? '#94a3b8' }};font-size:.9rem">
                            <i class="bi {{ $iconMap[$h->type] ?? 'bi-bell-fill' }}"></i>
                        </div>
                        <div style="flex:1;min-width:0">
                            <div style="font-weight:600;font-size:.82rem;color:#0f172a;margin-bottom:.2rem">
                                {{ $h->titre }}
                            </div>
                            <div style="font-size:.72rem;color:#64748b;margin-bottom:.3rem">
                                <i class="bi bi-person-circle me-1"></i>{{ $h->sender }} • 
                                <span title="{{ $h->created_at->format('d/m/Y H:i') }}">
                                    {{ $h->created_at->diffForHumans() }}
                                </span>
                            </div>
                            @if($h->count > 1)
                            <span style="display:inline-flex;align-items:center;gap:.3rem;
                                        font-size:.7rem;color:#94a3b8;background:#f1f5f9;
                                        padding:.2rem .6rem;border-radius:99px">
                                <i class="bi bi-people-fill"></i>{{ $h->count }} destinataire(s)
                            </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                @else
                <div class="p-3 text-center" style="font-size:.78rem;color:#94a3b8">
                    <i class="bi bi-inbox" style="font-size:1.5rem;display:block;margin-bottom:.5rem;opacity:0.5"></i>
                    Aucune notification envoyée encore.
                </div>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection

