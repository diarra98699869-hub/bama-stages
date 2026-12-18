@extends('layouts.admin')
@php $pageTitle = 'Gestion des utilisateurs'; @endphp
@section('title', 'Utilisateurs')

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

{{-- En-tête --}}
<div class="d-flex align-items-center justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;
                   color:#0f172a;margin-bottom:.2rem">Gestion des utilisateurs</h4>
        <p style="color:#64748b;font-size:.875rem;margin:0">
            {{ $users->total() }} utilisateur(s) enregistré(s) sur la plateforme.
        </p>
    </div>
    <a href="{{ route('admin.utilisateurs.create') }}" class="sp-btn sp-btn-red">
        <i class="bi bi-person-plus-fill"></i> Ajouter un utilisateur
    </a>
</div>

{{-- Onglets rapides par rôle --}}
<div class="d-flex flex-wrap gap-2 mb-3" data-sp-animate>
    @php
    $curRole = request('role', '');
    $quickTabs = [
        ['',           'Tous',        $roleCounts['all'] ?? $users->total(),        'bi-people-fill',      '#1447e6'],
        ['Entreprise', 'Entreprises', $roleCounts['Entreprise'] ?? 0,               'bi-building-fill',    '#f97316'],
        ['Stagiaire',  'Stagiaires',  $roleCounts['Stagiaire'] ?? 0,                'bi-mortarboard-fill', '#9333ea'],
    ];
    @endphp
    @foreach($quickTabs as [$val, $lbl, $cnt, $ico, $col])
    @php $isAct = $curRole === $val; @endphp
    <a href="{{ route('admin.utilisateurs', array_filter(['role' => $val, 'q' => request('q')])) }}"
       style="display:inline-flex;align-items:center;gap:.45rem;padding:.45rem .95rem;border-radius:99px;
              font-size:.82rem;font-weight:700;text-decoration:none;transition:all .18s;
              border:1.5px solid {{ $isAct ? $col : 'var(--a-border)' }};
              background:{{ $isAct ? $col : 'var(--a-surface)' }};
              color:{{ $isAct ? '#ffffff' : 'var(--a-text-mid)' }}">
        <i class="bi {{ $ico }}"></i>
        <span>{{ $lbl }}</span>
        <span style="padding:.1rem .48rem;border-radius:99px;font-size:.72rem;
                     background:{{ $isAct ? 'rgba(255,255,255,.22)' : 'var(--a-surface2)' }};
                     color:{{ $isAct ? '#ffffff' : 'var(--a-text-soft)' }}">{{ $cnt }}</span>
    </a>
    @endforeach
</div>

{{-- Filtres --}}
<div class="sp-card mb-4" data-sp-animate>
    <div class="sp-card-body">
        <form method="GET" action="{{ route('admin.utilisateurs') }}"
              class="d-flex flex-wrap gap-3 align-items-end">
            {{-- Recherche --}}
            <div class="flex-grow-1" style="min-width:200px">
                <label class="sp-form-label">Recherche</label>
                    <div class="adm-search-wrap">
                        <i class="bi bi-search adm-search-icon"></i>
                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Nom, email, téléphone, ville, secteur…"
                               style="max-width:100%;border:1px solid #e2e8f0;
                                      border-radius:10px;font-size:.875rem;color:#334155;
                                      outline:none;width:100%;background:#fff;
                                      padding:.5rem .85rem .5rem 2.4rem;transition:border-color .2s"
                               onfocus="this.style.borderColor='#e11d48'"
                               onblur="this.style.borderColor='#e2e8f0'">
                    </div>
            </div>
            {{-- Filtre rôle --}}
            <div>
                <label class="sp-form-label">Rôle</label>
                <select name="role" class="sp-form-control" style="min-width:150px"
                        onchange="this.form.submit()">
                    <option value="">Tous les rôles</option>
                    @foreach(['Entreprise','Stagiaire'] as $r)
                    <option value="{{ $r }}" {{ request('role') === $r ? 'selected' : '' }}>{{ $r }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="sp-btn sp-btn-primary">
                <i class="bi bi-search"></i> Filtrer
            </button>
            @if(request()->hasAny(['q','role']))
            <a href="{{ route('admin.utilisateurs') }}" class="sp-btn sp-btn-ghost">
                <i class="bi bi-x-circle"></i> Effacer
            </a>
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
                    <th class="ps-4" style="width:36%">Utilisateur / Coordonnées</th>
                    <th>Rôle</th>
                    <th class="d-none d-lg-table-cell">Détails &amp; Activité</th>
                    <th class="d-none d-md-table-cell">Inscrit le</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($users as $u)
            @php
            $roleMap = [
                'Stagiaire'  => ['#fdf4ff','#9333ea','bi-mortarboard-fill'],
                'Entreprise' => ['#fff7ed','#f97316','bi-building-fill'],
                'Admin'      => ['#fee2e2','#dc2626','bi-shield-fill'],
            ];
            [$rb,$rc,$ri] = $roleMap[$u->role_user] ?? ['#f1f5f9','#64748b','bi-person-fill'];
            @endphp
            <tr>
                <td class="ps-4">
                    <div class="d-flex align-items-center gap-3">
                        @php $partnerLogo = $u->partnerLogoUrl(); @endphp
                        @if($partnerLogo)
                        <div class="u-avatar" style="background:#ffffff;border:1px solid #e2e8f5;padding:3px;overflow:hidden">
                            <img src="{{ $partnerLogo }}" alt="{{ $u->name }}" style="width:100%;height:100%;object-fit:contain">
                        </div>
                        @else
                        <div class="u-avatar" style="background:{{ $rc }}1a;color:{{ $rc }};
                                    font-size:.75rem;font-weight:700">
                            {{ strtoupper(substr($u->name,0,2)) }}
                        </div>
                        @endif
                        <div>
                            <div style="font-weight:600;color:#0f172a;font-size:.875rem">{{ $u->name }}</div>
                            <div style="font-size:.75rem;color:#94a3b8">{{ $u->email }}</div>
                            @if($u->telephone || $u->ville)
                            <div style="font-size:.72rem;color:#64748b;margin-top:2px">
                                @if($u->telephone)<i class="bi bi-telephone me-1"></i>{{ $u->telephone }}@endif
                                @if($u->telephone && $u->ville) · @endif
                                @if($u->ville)<i class="bi bi-geo-alt me-1"></i>{{ $u->ville }}@endif
                            </div>
                            @endif
                        </div>
                    </div>
                </td>
                <td>
                    <span style="background:{{ $rb }};color:{{ $rc }};font-size:.7rem;font-weight:700;
                                 padding:.22rem .7rem;border-radius:99px;
                                 display:inline-flex;align-items:center;gap:.3rem">
                        <i class="bi {{ $ri }}"></i> {{ $u->role_user }}
                    </span>
                </td>
                <td class="d-none d-lg-table-cell">
                    @if($u->role_user === 'Entreprise')
                        <div class="d-flex flex-wrap gap-1 align-items-center">
                            <span style="background:#eff6ff;color:#1447e6;font-size:.7rem;font-weight:700;padding:.2rem .6rem;border-radius:99px">
                                <i class="bi bi-briefcase-fill me-1"></i>{{ $u->offres_count ?? 0 }} offre(s)
                            </span>
                            @if($u->secteur)
                            <span style="background:#f1f5f9;color:#475569;font-size:.7rem;font-weight:600;padding:.2rem .6rem;border-radius:99px">
                                {{ $u->secteur }}
                            </span>
                            @endif
                        </div>
                    @else
                        <div class="d-flex flex-wrap gap-1 align-items-center">
                            <span style="background:#fdf4ff;color:#9333ea;font-size:.7rem;font-weight:700;padding:.2rem .6rem;border-radius:99px">
                                <i class="bi bi-send-fill me-1"></i>{{ $u->candidatures_count ?? 0 }} cand.
                            </span>
                            @if($u->cv_path)
                            <span style="background:#dcfce7;color:#15803d;font-size:.7rem;font-weight:700;padding:.2rem .6rem;border-radius:99px">
                                <i class="bi bi-file-earmark-check-fill me-1"></i>CV
                            </span>
                            @endif
                            @if($u->universite)
                            <span style="font-size:.7rem;color:#64748b">{{ \Illuminate\Support\Str::limit($u->universite, 24) }}</span>
                            @endif
                        </div>
                    @endif
                </td>
                <td class="d-none d-md-table-cell" style="color:#94a3b8;font-size:.78rem">
                    {{ $u->created_at->format('d/m/Y') }}
                </td>
                <td class="text-end pe-4">
                    <div class="d-flex justify-content-end gap-1 flex-wrap">
                        <a href="{{ route('admin.utilisateurs.edit', $u->id) }}"
                           class="sp-btn sp-btn-ghost sp-btn-sm" title="Modifier">
                            <i class="bi bi-pencil-fill"></i>
                        </a>
                        @if(Auth::user()->isSuperAdmin() && !$u->isSuperAdmin() && $u->id !== Auth::id())
                        <form method="POST"
                              action="{{ route('admin.utilisateurs.impersonate', $u->id) }}"
                              onsubmit="return confirm('Se connecter en tant que {{ addslashes($u->name) }} ?')">
                            @csrf
                            <button type="submit" class="sp-btn sp-btn-primary sp-btn-sm" title="Se connecter en tant que cet utilisateur (Impersonnation)">
                                <i class="bi bi-person-bounding-box"></i>
                            </button>
                        </form>
                        @php $isActiveAcc = !is_null($u->email_verified_at) && !$u->isRejectedAdmin(); @endphp
                        <form method="POST"
                              action="{{ route('admin.utilisateurs.toggle-active', $u->id) }}"
                              onsubmit="return confirm('{{ $isActiveAcc ? 'Désactiver' : 'Activer' }} le compte de {{ addslashes($u->name) }} ?')">
                            @csrf
                            <button type="submit" class="sp-btn {{ $isActiveAcc ? 'sp-btn-success' : 'sp-btn-ghost' }} sp-btn-sm" title="{{ $isActiveAcc ? 'Compte actif — Cliquer pour désactiver' : 'Compte inactif — Cliquer pour activer' }}">
                                <i class="bi {{ $isActiveAcc ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                            </button>
                        </form>
                        @endif
                        <form method="POST"
                              action="{{ route('admin.utilisateurs.reset-password', $u->id) }}"
                              onsubmit="return confirm('Réinitialiser le mot de passe de {{ addslashes($u->name) }} ?')">
                            @csrf
                            <button type="submit" class="sp-btn sp-btn-amber sp-btn-sm" title="Réinitialiser mot de passe par email">
                                <i class="bi bi-key-fill"></i>
                            </button>
                        </form>
                        @if($u->id !== Auth::id())
                        <form method="POST"
                              action="{{ route('admin.utilisateurs.delete', $u->id) }}"
                              onsubmit="return confirm('Supprimer définitivement {{ addslashes($u->name) }} ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="sp-btn sp-btn-danger sp-btn-sm" title="Supprimer">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="ps-4 py-5 text-center" style="color:#94a3b8">
                    <i class="bi bi-people" style="font-size:2rem;display:block;margin-bottom:.75rem"></i>
                    Aucun utilisateur trouvé.
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($users->hasPages())
    <div class="d-flex justify-content-center py-4">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

@endsection
