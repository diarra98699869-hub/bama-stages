@extends('layouts.admin')
@php $pageTitle = 'Journal d\'activité'; @endphp
@section('title', "Journal d'activité")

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
            Journal d'activité
        </h4>
        <p style="color:#64748b;font-size:.875rem;margin:0">Historique complet des actions sur la plateforme.</p>
    </div>
    <span style="background:#fee2e2;color:#dc2626;font-size:.75rem;font-weight:700;
                 padding:.3rem .9rem;border-radius:99px;border:1px solid #fecaca">
        <i class="bi bi-info-circle-fill me-1"></i>Extensible avec Spatie Activity Log
    </span>
</div>

@php
$fakeLog = [
    ['Admin','Connexion à l\'interface admin','success','bi-box-arrow-in-right','Il y a 5 min'],
    ['Admin','Suppression de l\'utilisateur #47','danger','bi-trash3-fill','Il y a 18 min'],
    ['Admin','Modification de l\'utilisateur Fatoumata Coulibaly','warning','bi-pencil-fill','Il y a 42 min'],
    ['Admin','Création d\'un nouvel utilisateur (Entreprise)','success','bi-person-plus-fill','Il y a 1h'],
    ['Admin','Suppression de l\'offre "Dev Web Full Stack"','danger','bi-briefcase-fill','Il y a 3h'],
    ['Système','Sauvegarde automatique de la base de données','info','bi-database-fill','Il y a 6h'],
    ['Admin','Modification des paramètres de la plateforme','warning','bi-gear-fill','Il y a 1 jour'],
    ['Admin','Envoi d\'une notification à tous les utilisateurs','info','bi-megaphone-fill','Il y a 2 jours'],
    ['Admin','Connexion depuis une nouvelle adresse IP','warning','bi-shield-exclamation','Il y a 3 jours'],
    ['Système','Migration de la base de données','success','bi-database-check','Il y a 5 jours'],
];
$typeMap = [
    'success' => ['#dcfce7','#15803d'],
    'danger'  => ['#fee2e2','#dc2626'],
    'warning' => ['#fef3c7','#b45309'],
    'info'    => ['#eff6ff','#1447e6'],
];
@endphp

<div class="sp-card" data-sp-animate>
    <div class="sp-card-header">
        <h6 class="sp-card-title">
            <i class="bi bi-journal-text me-2" style="color:#1447e6"></i>
            Dernières actions
        </h6>
        <span style="font-size:.75rem;color:#94a3b8;background:#f1f5f9;
                     padding:.25rem .75rem;border-radius:99px">
            {{ count($fakeLog) }} entrées (fictives)
        </span>
    </div>
    <div class="sp-card-body p-0">
        @foreach($fakeLog as $i => $entry)
        @php [$lb,$lc] = $typeMap[$entry[2]]; @endphp
        <div style="display:flex;align-items:flex-start;gap:1rem;padding:1.1rem 1.5rem;
                    border-bottom:{{ $i < count($fakeLog)-1 ? '1px solid #f1f5f9' : 'none' }};
                    transition:background .15s"
             onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
            <div style="width:38px;height:38px;border-radius:10px;background:{{ $lb }};
                        color:{{ $lc }};font-size:.95rem;display:flex;align-items:center;
                        justify-content:center;flex-shrink:0;margin-top:1px">
                <i class="bi {{ $entry[3] }}"></i>
            </div>
            <div style="flex:1;min-width:0">
                <div style="font-weight:600;font-size:.875rem;color:#0f172a;margin-bottom:.15rem">
                    {{ $entry[1] }}
                </div>
                <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap">
                    <span style="background:#f1f5f9;color:#64748b;font-size:.7rem;
                                 font-weight:600;padding:.18rem .65rem;border-radius:99px">
                        <i class="bi bi-person-fill me-1"></i>{{ $entry[0] }}
                    </span>
                    <span style="font-size:.72rem;color:#94a3b8">{{ $entry[4] }}</span>
                </div>
            </div>
            <span style="background:{{ $lb }};color:{{ $lc }};font-size:.68rem;font-weight:700;
                         padding:.18rem .6rem;border-radius:99px;flex-shrink:0;margin-top:.2rem">
                {{ ucfirst($entry[2]) }}
            </span>
        </div>
        @endforeach
    </div>
    <div class="p-4 text-center">
        <p style="font-size:.8rem;color:#94a3b8;margin-bottom:.75rem">
            Pour un journal d'activité complet et persistant, installez
            <code style="background:#f1f5f9;padding:.2rem .5rem;border-radius:5px">spatie/laravel-activitylog</code>.
        </p>
        <a href="https://spatie.be/docs/laravel-activitylog/v4/introduction"
           target="_blank" class="sp-btn sp-btn-ghost sp-btn-sm">
            <i class="bi bi-box-arrow-up-right"></i> Documentation Spatie
        </a>
    </div>
</div>
@endsection
