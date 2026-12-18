@extends('layouts.stagiaire')

@php $pageTitle = 'Offres sauvegardées'; @endphp
@section('title', 'Offres sauvegardées')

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
                   color:#0f172a;margin-bottom:.2rem">Offres sauvegardées</h4>
        <p style="color:#64748b;font-size:.88rem;margin:0">
            Retrouvez ici toutes les offres que vous avez mises de côté.
        </p>
    </div>
    <a href="{{ route('stagiaire.recherche') }}" class="sp-btn sp-btn-primary">
        <i class="bi bi-search"></i> Explorer les offres
    </a>
</div>

@php
$palettes = [
    ['#1447e6','#eff6ff'],['#16a34a','#dcfce7'],['#d97706','#fef3c7'],
    ['#9333ea','#fdf4ff'],['#0ea5e9','#e0f2fe'],['#ef4444','#fee2e2'],
];
@endphp

@if($offres->isEmpty())
{{-- Aucune offre sauvegardée --}}
<div class="sp-card" data-sp-animate>
    <div class="sp-card-body" style="text-align: center; padding: 3rem 2rem;">
        <i class="bi bi-bookmark" style="font-size: 3rem; color: #94a3b8; margin-bottom: 1rem;"></i>
        <p style="color: #64748b; font-size: 0.95rem;">Vous n'avez aucune offre sauvegardée.</p>
        <p style="color: #94a3b8; font-size: 0.85rem; margin-bottom: 1.5rem;">Explorez les offres d'emploi et enregistrez vos favorites!</p>
        <a href="{{ route('stagiaire.recherche') }}" class="sp-btn sp-btn-primary">
            <i class="bi bi-search"></i> Explorer les offres
        </a>
    </div>
</div>
@else
{{-- Données BDD réelles --}}
<div class="row g-3 offre-grid-2">
    @foreach($offres as $idx => $offre)
    @php
        [$ic,$bg] = $palettes[$idx % count($palettes)];
        $partnerLogo = $offre->entreprise?->partnerLogoUrl();
    @endphp
    <div class="col-6 col-xl-4" data-sp-animate>
        <div class="offre-search-card">
            <div class="d-flex align-items-start gap-2 gap-md-3 mb-3">
                @if($partnerLogo)
                <div class="offre-logo" style="background:#ffffff;border:1px solid #e2e8f5;padding:4px;overflow:hidden">
                    <img src="{{ $partnerLogo }}" alt="{{ $offre->entreprise->name ?? 'Entreprise' }}" style="width:100%;height:100%;object-fit:contain">
                </div>
                @else
                <div class="offre-logo" style="background:{{ $ic }}">
                    {{ strtoupper(substr($offre->entreprise->name ?? 'E', 0, 2)) }}
                </div>
                @endif
                <div style="min-width:0;flex:1">
                    <h6 class="offre-title-clamp" style="font-family:'Poppins',sans-serif;font-weight:700;
                               font-size:.92rem;color:#0f172a;margin-bottom:.2rem">
                        {{ $offre->titre_offre }}
                    </h6>
                    <div class="offre-company-name" style="font-size:.78rem;color:#64748b">
                        <i class="bi bi-building me-1"></i>
                        {{ $offre->entreprise->name ?? '—' }}
                    </div>
                </div>
            </div>
            <p class="offre-desc-clamp" style="font-size:.82rem;color:#64748b;line-height:1.7;margin-bottom:1rem;flex:1">
                {{ Str::limit($offre->desc_offre, 100) }}
            </p>
            <div class="d-flex gap-2 mt-auto pt-2 offre-actions-row" style="border-top:1px solid #f1f5f9">
                <form method="POST" action="{{ route('stagiaire.sauvegarder', $offre->id) }}" style="display:inline">
                    @csrf
                    <button type="submit" class="sp-btn sp-btn-danger sp-btn-sm">
                        <i class="bi bi-bookmark-x-fill"></i> Retirer
                    </button>
                </form>
                <a href="{{ route('stagiaire.recherche') }}"
                   class="sp-btn sp-btn-ghost sp-btn-sm flex-grow-1 justify-content-center">
                    Voir l'offre
                </a>
                <form method="POST" action="{{ route('stagiaire.postuler', $offre->id) }}">
                    @csrf
                    <button type="submit" class="sp-btn sp-btn-primary sp-btn-sm">
                        <i class="bi bi-send-fill"></i> Postuler
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection
