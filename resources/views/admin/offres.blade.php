@extends('layouts.admin')
@php $pageTitle = 'Gestion des offres'; @endphp
@section('title', 'Offres de stage')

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
            Gestion des offres de stage
        </h4>
        <p style="color:#64748b;font-size:.875rem;margin:0">{{ $offres->total() }} offre(s) publiée(s) sur la plateforme.</p>
    </div>
</div>

{{-- Filtres --}}
<div class="sp-card mb-4" data-sp-animate>
    <div class="sp-card-body">
        <form method="GET" action="{{ route('admin.offres') }}" class="d-flex flex-wrap gap-3 align-items-end">
            <div class="flex-grow-1" style="min-width:200px">
                <label class="sp-form-label">Recherche</label>
                <div style="position:relative">
                    <i class="bi bi-search" style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:.82rem"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Titre du stage…"
                           style="width:100%;padding:.5rem .85rem .5rem 2.4rem;border:1.5px solid var(--sp-border);
                                  border-radius:10px;font-size:.875rem;color:#334155;outline:none;background:#fff;transition:border-color .2s"
                           onfocus="this.style.borderColor='#1447e6'" onblur="this.style.borderColor='var(--sp-border)'">
                </div>
            </div>
            <button type="submit" class="sp-btn sp-btn-primary"><i class="bi bi-search"></i> Filtrer</button>
            @if(request('q'))
            <a href="{{ route('admin.offres') }}" class="sp-btn sp-btn-ghost"><i class="bi bi-x-circle"></i> Effacer</a>
            @endif
        </form>
    </div>
</div>

{{-- Tableau --}}
<div class="sp-card" data-sp-animate>
    <div class="table-responsive">
        <table class="adm-table">
            <thead>
                <tr>
                    <th class="ps-4" style="width:35%">Offre</th>
                    <th>Entreprise</th>
                    <th class="d-none d-md-table-cell">Candidatures</th>
                    <th class="d-none d-lg-table-cell">Publiée le</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($offres as $idx => $offre)
            @php
            $colors = ['#1447e6','#16a34a','#f97316','#9333ea','#0ea5e9','#ef4444'];
            $ic = $colors[$idx % count($colors)];
            $nom = $offre->entreprise->name ?? 'Entreprise';
            @endphp
            <tr>
                <td class="ps-4">
                    <div class="d-flex align-items-center gap-3">
                        @php $partnerLogo = $offre->entreprise?->partnerLogoUrl(); @endphp
                        @if($partnerLogo)
                        <div style="width:38px;height:38px;border-radius:10px;background:#ffffff;
                                    border:1px solid #e2e8f5;padding:3px;
                                    display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden">
                            <img src="{{ $partnerLogo }}" alt="{{ $nom }}" style="width:100%;height:100%;object-fit:contain">
                        </div>
                        @else
                        <div style="width:38px;height:38px;border-radius:10px;background:{{ $ic }}20;
                                    color:{{ $ic }};font-weight:700;font-size:.75rem;
                                    display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            {{ strtoupper(substr($nom,0,2)) }}
                        </div>
                        @endif
                        <div>
                            <div style="font-weight:600;color:#0f172a;font-size:.875rem;
                                        max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                                {{ $offre->titre_offre }}
                            </div>
                            @if($offre->affiche_path)
                            <span style="background:#eff6ff;color:#1447e6;font-size:.68rem;font-weight:600;
                                         padding:.15rem .55rem;border-radius:99px">Avec affiche</span>
                            @endif
                        </div>
                    </div>
                </td>
                <td style="font-size:.82rem;color:#64748b">{{ $nom }}</td>
                <td class="d-none d-md-table-cell">
                    <span style="background:#f1f5f9;color:#334155;font-size:.75rem;font-weight:600;
                                 padding:.2rem .65rem;border-radius:99px">
                        <i class="bi bi-send-fill me-1"></i>{{ $offre->candidatures_count }}
                    </span>
                </td>
                <td class="d-none d-lg-table-cell" style="color:#94a3b8;font-size:.78rem">
                    {{ $offre->created_at->format('d/m/Y') }}
                </td>
                <td class="text-end pe-4">
                    <form method="POST"
                          action="{{ route('admin.offres.delete', $offre->id) }}"
                          onsubmit="return confirm('Supprimer définitivement cette offre et ses candidatures ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="sp-btn sp-btn-danger sp-btn-sm">
                            <i class="bi bi-trash3-fill"></i> Supprimer
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="ps-4 py-5 text-center" style="color:#94a3b8">
                    <i class="bi bi-briefcase" style="font-size:2rem;display:block;margin-bottom:.75rem"></i>
                    Aucune offre trouvée.
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($offres->hasPages())
    <div class="d-flex justify-content-center py-4">{{ $offres->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
