@extends('layouts.entreprise')
@php $pageTitle = 'Gérer les offres'; @endphp
@section('title', 'Mes offres de stage')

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

{{-- En-tête --}}
<div class="d-flex align-items-center justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;
                   color:#0f172a;margin-bottom:.2rem">
            Gestion des offres
        </h4>
        <p style="color:#64748b;font-size:.88rem;margin:0">
            Créez, modifiez et gérez vos offres de stage.
        </p>
    </div>
    <a href="{{ route('entreprise.offres.create') }}" class="sp-btn sp-btn-orange">
        <i class="bi bi-plus-circle-fill"></i> Nouvelle offre
    </a>
</div>

@if($offres->count() > 0)

    {{-- Grille d'offres --}}
    <div class="row g-4" data-sp-animate>
        @foreach($offres as $i => $offre)
        <div class="col-lg-6" data-delay="{{ ($i % 2) * 100 }}">
            <div class="sp-card h-100 d-flex flex-column">
                {{-- Header carte --}}
                <div class="sp-card-header">
                    <div class="flex-grow-1 min-width-0">
                        <h5 class="sp-card-title mb-1" style="margin-bottom:.25rem">
                            {{ $offre->titre_offre }}
                        </h5>
                        <div style="font-size:.75rem;color:#94a3b8;display:flex;align-items:center;gap:.4rem">
                            <i class="bi bi-calendar3"></i>
                            {{ $offre->created_at->format('d M Y') }}
                        </div>
                    </div>
                    <span style="background:var(--sp-green-lt);color:var(--sp-green);
                                 font-size:.65rem;font-weight:700;padding:.25rem .6rem;
                                 border-radius:99px;white-space:nowrap;margin-left:1rem">
                        <i class="bi bi-dot"></i> Actif
                    </span>
                </div>

                {{-- Corps carte --}}
                <div class="sp-card-body flex-grow-1">
                    {{-- Aperçu description --}}
                    <p style="font-size:.85rem;color:var(--sp-text-mid);line-height:1.6;margin-bottom:1rem;
                              display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;
                              overflow:hidden">
                        {{ $offre->desc_offre }}
                    </p>

                    {{-- Statistiques --}}
                    <div class="d-flex gap-3 py-2" style="border-top:1px solid var(--sp-border);
                                                          border-bottom:1px solid var(--sp-border)">
                        <div style="flex:1;text-align:center">
                            <div style="font-family:'Poppins',sans-serif;font-weight:800;
                                        font-size:1.4rem;color:var(--sp-primary)">
                                {{ $offre->candidatures->count() }}
                            </div>
                            <div style="font-size:.7rem;color:var(--sp-text-soft);font-weight:600">
                                Candidatures
                            </div>
                        </div>
                        <div style="flex:1;text-align:center;border-left:1px solid var(--sp-border)">
                            <div style="font-family:'Poppins',sans-serif;font-weight:800;
                                        font-size:1.4rem;color:var(--sp-orange)">
                                {{ $offre->candidatures->where('statut_cand', 'acceptee')->count() }}
                            </div>
                            <div style="font-size:.7rem;color:var(--sp-text-soft);font-weight:600">
                                Acceptées
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Boutons action --}}
                <div class="d-flex gap-2 pt-3" style="border-top:1px solid var(--sp-border)">
                    <a href="{{ route('entreprise.candidatures') }}" 
                       class="sp-btn sp--btn-primary flex-grow-1 text-center" style="border:1.5px solid var(--sp-primary);background:transparent;color:var(--sp-primary)">
                        <i class="bi bi-eye"></i> Candidatures
                    </a>
                    <form action="{{ route('entreprise.offres.delete', $offre->id) }}" 
                          method="POST" 
                          onsubmit="return confirm('Supprimer cette offre ?')"
                          style="flex:1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="sp-btn sp-btn-danger w-100">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($offres->hasPages())
    <div class="mt-4" style="text-align:center">
        {{ $offres->links() }}
    </div>
    @endif

@else

    {{-- État vide --}}
    <div class="sp-card" data-sp-animate>
        <div class="sp-card-body text-center py-5">
            <div style="font-size:3rem;margin-bottom:1rem">📭</div>
            <h5 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:1.1rem;
                       color:var(--sp-text);margin-bottom:.5rem">
                Aucune offre créée
            </h5>
            <p style="color:var(--sp-text-soft);font-size:.9rem;margin-bottom:1.5rem">
                Créez votre première offre de stage pour commencer à recevoir des candidatures.
            </p>
            <a href="{{ route('entreprise.offres.create') }}" class="sp-btn sp-btn-orange">
                <i class="bi bi-plus-circle-fill"></i> Créer une offre
            </a>
        </div>
    </div>

@endif

@endsection
