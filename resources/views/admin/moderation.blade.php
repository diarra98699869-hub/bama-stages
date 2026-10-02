@extends('layouts.admin')
@php $pageTitle = 'Modération'; @endphp
@section('title', 'Modération')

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
            Modération
        </h4>
        <p style="color:#64748b;font-size:.875rem;margin:0">Gérez les signalements et les contenus inappropriés.</p>
    </div>
</div>

<div class="row g-4">

    {{-- Signalements fictifs --}}
    <div class="col-lg-8" data-sp-animate>
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-flag-fill me-2" style="color:#dc2626"></i>
                    Contenus signalés
                </h6>
                <span style="background:#fee2e2;color:#dc2626;font-size:.72rem;font-weight:700;
                             padding:.2rem .65rem;border-radius:99px">3 en attente</span>
            </div>
            <div class="sp-card-body p-0">
                @foreach([
                    ['Offre suspecte','Offre "Stage rémunéré 500.000 FCFA/mois"','Contenu trompeur','Il y a 1h','orange'],
                    ['Profil abusif','Profil entreprise "Recrutement Mali 2025"','Informations fausses','Il y a 3h','red'],
                    ['Message inapproprié','Message dans la messagerie #2847','Harcèlement','Il y a 6h','red'],
                ] as [$cat,$titre,$raison,$date,$color])
                @php $ic = $color === 'red' ? '#dc2626' : '#d97706'; $bg = $color === 'red' ? '#fee2e2' : '#fef3c7'; @endphp
                <div style="padding:1.1rem 1.5rem;border-bottom:1px solid #f1f5f9;transition:background .15s"
                     onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                    <div class="d-flex align-items-start justify-content-between gap-3">
                        <div style="flex:1;min-width:0">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span style="background:{{ $bg }};color:{{ $ic }};font-size:.7rem;
                                             font-weight:700;padding:.18rem .65rem;border-radius:99px">
                                    {{ $cat }}
                                </span>
                                <span style="font-size:.72rem;color:#94a3b8">{{ $date }}</span>
                            </div>
                            <div style="font-weight:600;font-size:.875rem;color:#0f172a;margin-bottom:.2rem">{{ $titre }}</div>
                            <div style="font-size:.78rem;color:#64748b">
                                <i class="bi bi-chat-right-text me-1"></i>{{ $raison }}
                            </div>
                        </div>
                        <div class="d-flex gap-2 flex-shrink-0">
                            <button class="sp-btn sp-btn-ghost sp-btn-sm" onclick="alert('Ignorer le signalement')">
                                <i class="bi bi-check2"></i>
                            </button>
                            <button class="sp-btn sp-btn-danger sp-btn-sm" onclick="alert('Bloquer le contenu')">
                                <i class="bi bi-slash-circle-fill"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Actions de modération --}}
    <div class="col-lg-4" data-sp-animate data-delay="100">
        <div class="sp-card mb-4">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-tools me-2" style="color:#64748b"></i>
                    Actions rapides
                </h6>
            </div>
            <div class="sp-card-body d-flex flex-column gap-2">
                @foreach([
                    ['Voir tous les utilisateurs','bi-people-fill','#eff6ff','#1447e6',route('admin.utilisateurs')],
                    ['Gérer les offres','bi-briefcase-fill','#dcfce7','#16a34a',route('admin.offres')],
                    ['Toutes les candidatures','bi-send-fill','#fff7ed','#f97316',route('admin.candidatures')],
                ] as [$lbl,$icon,$bg,$ic,$url])
                <a href="{{ $url }}"
                   style="display:flex;align-items:center;gap:.85rem;padding:.75rem .9rem;
                          border-radius:12px;border:1px solid #e2e8f0;
                          background:#fff;transition:all .2s;text-decoration:none"
                   onmouseover="this.style.borderColor='{{ $ic }}';this.style.background='{{ $bg }}'"
                   onmouseout="this.style.borderColor='#e2e8f0';this.style.background='#fff'">
                    <div style="width:34px;height:34px;border-radius:10px;background:{{ $bg }};
                                color:{{ $ic }};font-size:.9rem;display:flex;align-items:center;
                                justify-content:center;flex-shrink:0">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                    <span style="font-size:.875rem;font-weight:600;color:#334155">{{ $lbl }}</span>
                    <i class="bi bi-chevron-right ms-auto" style="font-size:.7rem;color:#94a3b8"></i>
                </a>
                @endforeach
            </div>
        </div>

        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title"><i class="bi bi-info-circle-fill me-2" style="color:#1447e6"></i>Note</h6>
            </div>
            <div class="sp-card-body">
                <p style="font-size:.82rem;color:#64748b;line-height:1.7;margin:0">
                    Pour un système de modération complet avec signalements en BDD,
                    créez une table <code style="background:#f1f5f9;padding:.1rem .4rem;border-radius:5px">reports</code>
                    et branchez-la aux modèles Offre, User et Message.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection
