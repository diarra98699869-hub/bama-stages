@extends('layouts.entreprise')

@php $pageTitle = 'Statistiques'; @endphp
@section('title', 'Statistiques')

@section('content')

{{-- ── Bouton retour au tableau de bord ──────────────────── --}}
<div style="margin-bottom:1.5rem">
    <a href="{{ route('entreprise.dashboard') }}"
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
                   color:#0f172a;margin-bottom:.2rem">Statistiques</h4>
        <p style="color:#64748b;font-size:.88rem;margin:0">
            Suivez les statistiques de vos offres et candidatures.
        </p>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Offres -->
    <div class="col-md-6 col-lg-3" data-sp-animate>
        <div class="sp-stat-card" style="color:#1447e6">
            <div class="icon-wrap" style="background:#eff6ff;color:#1447e6">
                <i class="bi bi-briefcase-fill"></i>
            </div>
            <div>
                <div class="stat-num">{{ $kpis['offres'] ?? 0 }}</div>
                <div class="stat-label">Offres publiées</div>
            </div>
        </div>
    </div>

    <!-- Candidatures -->
    <div class="col-md-6 col-lg-3" data-sp-animate data-delay="100">
        <div class="sp-stat-card" style="color:#f97316">
            <div class="icon-wrap" style="background:#fff7ed;color:#f97316">
                <i class="bi bi-send-fill"></i>
            </div>
            <div>
                <div class="stat-num">{{ $kpis['candidatures'] ?? 0 }}</div>
                <div class="stat-label">Candidatures reçues</div>
            </div>
        </div>
    </div>

    <!-- Acceptées -->
    <div class="col-md-6 col-lg-3" data-sp-animate data-delay="200">
        <div class="sp-stat-card" style="color:#16a34a">
            <div class="icon-wrap" style="background:#dcfce7;color:#16a34a">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div>
                <div class="stat-num">{{ $kpis['acceptees'] ?? 0 }}</div>
                <div class="stat-label">Candidatures acceptées</div>
            </div>
        </div>
    </div>

    <!-- Taux -->
    <div class="col-md-6 col-lg-3" data-sp-animate data-delay="300">
        <div class="sp-stat-card" style="color:#9333ea">
            <div class="icon-wrap" style="background:#fdf4ff;color:#9333ea">
                <i class="bi bi-percent"></i>
            </div>
            <div>
                <div class="stat-num">{{ $kpis['taux'] ?? 0 }}%</div>
                <div class="stat-label">Taux d'acceptation</div>
            </div>
        </div>
    </div>
</div>

<!-- Graphique candidatures par mois -->
<div class="sp-card" data-sp-animate>
    <div class="sp-card-header">
        <h5 class="sp-card-title">Candidatures par mois (6 derniers mois)</h5>
    </div>
    <div class="sp-card-body">
        <div style="height: 300px; display: flex; align-items: flex-end; gap: 0.5rem;">
            @php
            $max = max($chartData['data'] ?? [1]);
            $max = $max > 0 ? $max : 1; // Éviter division par zéro
            @endphp
            @foreach($chartData['data'] ?? [] as $index => $value)
            <div style="flex: 1; background: linear-gradient(180deg, #1447e6 0%, #60a5fa 100%); 
                        height: {{ ($value / $max) * 100 }}%; border-radius: 8px 8px 0 0;
                        position: relative; min-height: 20px;" 
                 title="{{ $chartData['labels'][$index] ?? '' }}: {{ $value }} candidature(s)">
                <span style="position: absolute; bottom: -25px; left: 50%; transform: translateX(-50%);
                             font-size: 0.75rem; color: #64748b; white-space: nowrap;">
                    {{ $chartData['labels'][$index] ?? '' }}
                </span>
            </div>
            @endforeach
        </div>
        @if(!isset($chartData['data']) || count($chartData['data'] ?? []) === 0)
        <div style="text-align: center; padding: 2rem; color: #94a3b8;">
            <p>Aucune donnée disponible</p>
        </div>
        @endif
    </div>
</div>

@endsection
