@extends('layouts.stagiaire')

@php $pageTitle = 'Rechercher un stage'; @endphp
@section('title', 'Rechercher un stage')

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

{{-- ── En-tête + Hero recherche ────────────────────────────── --}}
<div style="background:linear-gradient(135deg,#0d1b2a 0%,#1447e6 100%);
            border-radius:20px;padding:2.5rem;margin-bottom:1.75rem;
            position:relative;overflow:hidden" data-sp-animate>
    <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;
                background:rgba(255,255,255,.05);border-radius:50%"></div>
    <div style="position:absolute;bottom:-60px;left:30%;width:160px;height:160px;
                background:rgba(255,255,255,.04);border-radius:50%"></div>
    <div class="position-relative">
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;color:#fff;
                   font-size:1.5rem;margin-bottom:.4rem">
            Trouvez votre stage idéal 🎯
        </h4>
        <p style="color:rgba(255,255,255,.7);font-size:.9rem;margin-bottom:1.5rem">
            {{ $offres->total() }} offre(s) disponible(s) au Mali — Postulez en un clic.
        </p>

        {{-- Barre de recherche principale --}}
        <form method="GET" action="{{ route('stagiaire.recherche') }}"
              class="d-flex gap-2 flex-wrap">
            <div style="flex:1;min-width:200px;position:relative">
                <i class="bi bi-search"
                   style="position:absolute;left:.9rem;top:50%;
                          transform:translateY(-50%);color:#94a3b8;font-size:.9rem"></i>
                <input type="text" name="q"
                       value="{{ request('q') }}"
                       placeholder="Titre du stage, compétence…"
                       style="width:100%;padding:.7rem .9rem .7rem 2.5rem;
                              border:none;border-radius:12px;font-size:.9rem;
                              color:#0f172a;background:#fff;outline:none;
                              box-shadow:0 4px 14px rgba(0,0,0,.1)">
            </div>
            <div style="min-width:160px;position:relative">
                <i class="bi bi-building"
                   style="position:absolute;left:.9rem;top:50%;
                          transform:translateY(-50%);color:#94a3b8;font-size:.9rem"></i>
                <input type="text" name="entreprise"
                       value="{{ request('entreprise') }}"
                       placeholder="Nom de l'entreprise"
                       style="width:100%;padding:.7rem .9rem .7rem 2.5rem;
                              border:none;border-radius:12px;font-size:.9rem;
                              color:#0f172a;background:#fff;outline:none;
                              box-shadow:0 4px 14px rgba(0,0,0,.1)">
            </div>
            <button type="submit"
                    style="background:#fff;color:#1447e6;font-family:'Poppins',sans-serif;
                           font-weight:700;font-size:.9rem;border:none;
                           border-radius:12px;padding:.7rem 1.75rem;cursor:pointer;
                           white-space:nowrap;box-shadow:0 4px 14px rgba(0,0,0,.1);
                           transition:transform .2s"
                    onmouseover="this.style.transform='translateY(-1px)'"
                    onmouseout="this.style.transform='none'">
                <i class="bi bi-search me-1"></i> Rechercher
            </button>
            @if(request()->hasAny(['q','entreprise']))
            <a href="{{ route('stagiaire.recherche') }}"
               style="background:rgba(255,255,255,.15);color:#fff;
                      border:1.5px solid rgba(255,255,255,.3);
                      border-radius:12px;padding:.7rem 1.2rem;
                      font-size:.875rem;font-weight:600;
                      display:flex;align-items:center;gap:.4rem;
                      text-decoration:none;white-space:nowrap">
                <i class="bi bi-x-circle"></i> Effacer
            </a>
            @endif
        </form>

        {{-- Tags populaires --}}
        <div class="d-flex flex-wrap gap-2 mt-3">
            <span style="color:rgba(255,255,255,.55);font-size:.75rem;
                         font-weight:600;align-self:center">Populaire :</span>
            @foreach(['Informatique','Finance','Marketing','RH','Génie civil','Santé','Communication'] as $tag)
            <a href="{{ route('stagiaire.recherche', ['q' => $tag]) }}"
               style="background:rgba(255,255,255,.12);color:rgba(255,255,255,.85);
                      border:1px solid rgba(255,255,255,.2);font-size:.75rem;
                      font-weight:600;padding:.25rem .85rem;border-radius:99px;
                      text-decoration:none;transition:background .2s"
               onmouseover="this.style.background='rgba(255,255,255,.22)'"
               onmouseout="this.style.background='rgba(255,255,255,.12)'">
                {{ $tag }}
            </a>
            @endforeach
        </div>
    </div>
</div>

{{-- ── Filtres + résultats ──────────────────────────────────── --}}
<div class="row g-4">

    {{-- Sidebar filtres --}}
    <div class="col-lg-3" data-sp-animate>
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-funnel-fill me-2" style="color:#1447e6"></i>
                    Filtres
                </h6>
                <a href="{{ route('stagiaire.recherche') }}"
                   style="font-size:.75rem;color:#94a3b8;text-decoration:none">
                    Réinitialiser
                </a>
            </div>
            <div class="sp-card-body">
                <form method="GET" action="{{ route('stagiaire.recherche') }}">
                    @if(request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif

                    {{-- Domaine --}}
                    <div class="mb-3">
                        <label class="sp-form-label">Domaine</label>
                        <select name="domaine" class="sp-form-control"
                                onchange="this.form.submit()">
                            <option value="">Tous les domaines</option>
                            @foreach($domaines as $d)
                            <option value="{{ $d }}"
                                    {{ request('domaine') === $d ? 'selected' : '' }}>
                                {{ $d }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Ville --}}
                    <div class="mb-3">
                        <label class="sp-form-label">Ville</label>
                        <select name="ville" class="sp-form-control"
                                onchange="this.form.submit()">
                            <option value="">Toutes les villes</option>
                            @foreach($villes as $v)
                            <option value="{{ $v }}"
                                    {{ request('ville') === $v ? 'selected' : '' }}>
                                {{ $v }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Durée --}}
                    <div class="mb-3">
                        <label class="sp-form-label">Durée</label>
                        <select name="duree" class="sp-form-control"
                                onchange="this.form.submit()">
                            <option value="">Toutes durées</option>
                            @foreach($durees as $dur)
                            <option value="{{ $dur }}"
                                    {{ request('duree') === $dur ? 'selected' : '' }}>
                                {{ $dur }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Type --}}
                    <div class="mb-3">
                        <label class="sp-form-label">Type de stage</label>
                        <div class="d-flex flex-column gap-2">
                            @foreach(['Présentiel','Télétravail','Hybride'] as $type)
                            <label style="display:flex;align-items:center;gap:.6rem;
                                          font-size:.85rem;color:#334155;cursor:pointer">
                                <input type="checkbox" name="type[]"
                                       value="{{ $type }}"
                                       style="accent-color:#1447e6;width:15px;height:15px"
                                       {{ in_array($type, (array)request('type')) ? 'checked' : '' }}>
                                {{ $type }}
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="sp-btn sp-btn-primary w-100 justify-content-center">
                        <i class="bi bi-funnel"></i> Appliquer
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Résultats --}}
    <div class="col-lg-9">

        {{-- Info résultats --}}
        <div class="d-flex align-items-center justify-content-between mb-3" data-sp-animate>
            <p style="font-size:.875rem;color:#64748b;margin:0">
                <strong style="color:#0f172a">{{ $offres->total() }}</strong>
                offre(s) trouvée(s)
                @if(request('q'))
                pour <strong style="color:#1447e6">« {{ request('q') }} »</strong>
                @endif
            </p>
            <select style="border:1.5px solid #e2e8f5;border-radius:10px;
                           padding:.4rem .85rem;font-size:.82rem;color:#334155;
                           background:#fff;outline:none;cursor:pointer">
                <option>Plus récentes</option>
                <option>Plus pertinentes</option>
            </select>
        </div>

        @if($offres->isEmpty())
        {{-- État vide --}}
        <div class="sp-card">
            <div class="sp-card-body text-center py-5">
                <div style="font-size:3.5rem;margin-bottom:1rem">🔍</div>
                <h5 style="font-family:'Poppins',sans-serif;font-weight:700;
                           color:#0f172a;margin-bottom:.5rem">
                    Aucune offre trouvée
                </h5>
                <p style="color:#94a3b8;font-size:.9rem;max-width:340px;margin:0 auto 1.5rem">
                    Essayez avec d'autres mots-clés ou supprimez les filtres appliqués.
                </p>
                <a href="{{ route('stagiaire.recherche') }}"
                   class="sp-btn sp-btn-primary">
                    <i class="bi bi-arrow-counterclockwise"></i> Réinitialiser
                </a>
            </div>
        </div>
        @else

        {{-- Grille offres --}}
        @php
        $palettes = [
            ['#1447e6','#eff6ff'], ['#16a34a','#dcfce7'],
            ['#d97706','#fef3c7'], ['#9333ea','#fdf4ff'],
            ['#0ea5e9','#e0f2fe'], ['#ef4444','#fee2e2'],
        ];
        @endphp

        <div class="row g-3">
        @foreach($offres as $idx => $offre)
        @php
            [$ic, $bg] = $palettes[$idx % count($palettes)];
            $nom = $offre->entreprise->name ?? 'Entreprise';
            $init = strtoupper(substr($nom, 0, 2));
        @endphp
        <div class="col-md-6" data-sp-animate data-delay="{{ ($idx % 4) * 80 }}">
            <div class="offre-search-card">
                {{-- Image offre (si existe) --}}
                @if($offre->affiche_path)
                <div style="margin-bottom:1rem;border-radius:12px;overflow:hidden;
                            background:#f1f5f9;height:140px">
                    <img src="{{ route('offres.image', $offre) }}"
                         alt="{{ $offre->titre_offre }}"
                         style="width:100%;height:100%;object-fit:cover">
                </div>
                @endif

                {{-- Header --}}
                <div class="d-flex align-items-start gap-3 mb-2">
                    <div class="offre-logo" style="background:{{ $ic }}">{{ $init }}</div>
                    <div style="min-width:0;flex:1">
                        <h6 style="font-family:'Poppins',sans-serif;font-weight:700;
                                   font-size:.92rem;color:#0f172a;margin-bottom:.2rem;
                                   line-height:1.3">
                            {{ $offre->titre_offre }}
                        </h6>
                        <div style="font-size:.78rem;color:#64748b">
                            <i class="bi bi-building me-1"></i>{{ $nom }}
                        </div>
                    </div>
                    <span style="background:{{ $bg }};color:{{ $ic }};font-size:.68rem;
                                 font-weight:700;padding:.2rem .6rem;border-radius:99px;
                                 white-space:nowrap;flex-shrink:0">
                        Nouveau
                    </span>
                </div>

                {{-- Description --}}
                <p style="font-size:.82rem;color:#64748b;line-height:1.7;
                          margin-bottom:.85rem;flex:1">
                    {{ Str::limit($offre->desc_offre, 110) }}
                </p>

                {{-- Tags - AFFICHAGE RÉEL (pas de données fictives) --}}
                <div class="d-flex flex-wrap gap-1 mb-3">
                    <span class="offre-tag" style="background:#f1f5f9;color:#475569">
                        <i class="bi bi-building"></i>{{ $offre->entreprise->name ?? 'Entreprise' }}
                    </span>
                    <span class="offre-tag" style="background:#f1f5f9;color:#475569">
                        <i class="bi bi-calendar3"></i>{{ $offre->created_at->format('d M Y') }}
                    </span>
                    @if($offre->affiche_path)
                    <span class="offre-tag" style="background:#dcfce7;color:#16a34a">
                        <i class="bi bi-image"></i>Avec affiche
                    </span>
                    @endif
                </div>

                {{-- Date + actions --}}
                <div class="d-flex align-items-center justify-content-between pt-3"
                     style="border-top:1px solid #f1f5f9;margin-top:auto">
                    <span style="font-size:.72rem;color:#94a3b8">
                        <i class="bi bi-calendar3 me-1"></i>
                        {{ $offre->created_at->diffForHumans() }}
                    </span>
                    <div class="d-flex gap-2">
                        {{-- Sauvegarder --}}
                        <button title="Sauvegarder"
                                style="width:32px;height:32px;border-radius:8px;
                                       background:#f1f5f9;border:1.5px solid #e2e8f5;
                                       color:#64748b;font-size:.85rem;cursor:pointer;
                                       display:flex;align-items:center;justify-content:center;
                                       transition:all .2s"
                                onmouseover="this.style.background='#fdf4ff';this.style.color='#9333ea';this.style.borderColor='#9333ea'"
                                onmouseout="this.style.background='#f1f5f9';this.style.color='#64748b';this.style.borderColor='#e2e8f5'">
                            <i class="bi bi-bookmark"></i>
                        </button>

                        {{-- Voir --}}
                        <a href="#" 
                           onclick="alert('{{ addslashes($offre->desc_offre) }}'); return false;"
                           style="background:#f1f5f9;color:#334155;border:1.5px solid #e2e8f5;
                                   border-radius:8px;padding:.3rem .8rem;font-size:.78rem;
                                   font-weight:600;cursor:pointer;transition:all .2s;
                                   text-decoration:none;display:inline-flex;align-items:center"
                           onmouseover="this.style.background='#eff6ff';this.style.color='#1447e6';this.style.borderColor='#1447e6'"
                           onmouseout="this.style.background='#f1f5f9';this.style.color='#334155';this.style.borderColor='#e2e8f5'">
                            Voir
                        </a>

                        {{-- Postuler --}}
                        <form method="POST" action="{{ route('stagiaire.postuler', $offre->id) }}">
                            @csrf
                            <button type="submit" class="sp-btn sp-btn-primary sp-btn-sm">
                                <i class="bi bi-send-fill"></i> Postuler
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        </div>

        {{-- Pagination --}}
        @if($offres->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $offres->links('pagination::bootstrap-5') }}
        </div>
        @endif

        @endif
    </div>
</div>

@endsection
