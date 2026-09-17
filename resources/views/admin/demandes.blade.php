@extends('layouts.admin')
@php $pageTitle = 'Demandes d\'administration'; @endphp
@section('title', 'Demandes d\'administration')

@section('content')

{{-- En-tête ──────────────────────────────────────────────────── --}}
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center
            justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;
                   color:var(--a-text);margin-bottom:.25rem">
            Demandes d'administration
        </h4>
        <p style="color:var(--a-text-soft);font-size:.875rem;margin:0">
            Gérez les demandes d'accès administrateur — réservé au Super Administrateur.
        </p>
    </div>
    {{-- Badge Super Admin --}}
    <span style="background:var(--a-red-lt);color:var(--a-red);
                 border:1px solid rgba(225,29,72,.25);border-radius:99px;
                 font-size:.75rem;font-weight:700;padding:.35rem 1rem;
                 display:inline-flex;align-items:center;gap:.4rem;white-space:nowrap">
        <i class="bi bi-shield-fill"></i> Super Admin — Accès exclusif
    </span>
</div>

{{-- Compteurs ────────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    @foreach([
        [$demandesEnAttente->count(), 'En attente', 'bi-hourglass-split', 'var(--a-amber)', 'var(--a-amber-lt)'],
        [$adminsActifs->count(),      'Actifs',     'bi-patch-check-fill','var(--a-green)', 'var(--a-green-lt)'],
        [$adminsRefuses->count(),     'Refusés',    'bi-x-circle-fill',  'var(--a-red)',   'var(--a-red-lt)'],
    ] as [$count, $label, $icon, $ic, $bg])
    <div class="col-sm-4" data-sp-animate>
        <div class="sp-stat-card" style="color:{{ $ic }}">
            <div class="icon-wrap" style="background:{{ $bg }};color:{{ $ic }}">
                <i class="bi {{ $icon }}"></i>
            </div>
            <div>
                <div class="stat-num">{{ $count }}</div>
                <div class="stat-label">{{ $label }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- ════════════════════════════════════════════════════════════
     SECTION 1 : DEMANDES EN ATTENTE
════════════════════════════════════════════════════════════ --}}
<div class="adm-card mb-4" data-sp-animate>
    <div class="adm-card-header">
        <h6 class="adm-card-title">
            <i class="bi bi-hourglass-split me-2" style="color:var(--a-amber)"></i>
            Demandes en attente
            @if($demandesEnAttente->count())
            <span style="background:var(--a-amber-lt);color:var(--a-amber);font-size:.7rem;
                         font-weight:700;padding:.18rem .65rem;border-radius:99px;margin-left:.5rem">
                {{ $demandesEnAttente->count() }} nouvelle(s)
            </span>
            @endif
        </h6>
    </div>

    @if($demandesEnAttente->isEmpty())
    <div style="padding:3rem 1.5rem;text-align:center">
        <i class="bi bi-check-circle-fill"
           style="font-size:2.5rem;color:var(--a-green);display:block;margin-bottom:.75rem"></i>
        <p style="color:var(--a-text-muted);font-size:.9rem;margin:0">
            Aucune demande en attente. Tout est à jour.
        </p>
    </div>
    @else
    <div class="table-responsive">
        <table class="adm-tbl">
            <thead>
                <tr>
                    <th style="padding-left:1.4rem">Candidat</th>
                    <th>Email</th>
                    <th class="hide-sm">Inscrit le</th>
                    <th style="text-align:right;padding-right:1.4rem">Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($demandesEnAttente as $u)
            <tr>
                <td style="padding-left:1.4rem">
                    <div style="display:flex;align-items:center;gap:.75rem">
                        <div class="adm-avatar"
                             style="background:linear-gradient(135deg,#f59e0b,#f97316)">
                            {{ strtoupper(substr($u->name, 0, 2)) }}
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:.875rem;
                                        color:var(--a-text)">{{ $u->name }}</div>
                            <div class="adm-badge adm-badge-amber" style="margin-top:2px">
                                <i class="bi bi-hourglass-split"></i> En attente
                            </div>
                        </div>
                    </div>
                </td>
                <td style="font-size:.82rem;color:var(--a-text-soft)">{{ $u->email }}</td>
                <td class="hide-sm" style="font-size:.78rem;color:var(--a-text-muted)">
                    {{ $u->created_at->format('d/m/Y à H:i') }}
                </td>
                <td style="text-align:right;padding-right:1.4rem">
                    <div style="display:flex;align-items:center;justify-content:flex-end;gap:.5rem">

                        {{-- Approuver --}}
                        <form method="POST"
                              action="{{ route('admin.demandes.approuver', $u->id) }}"
                              onsubmit="return confirm('Approuver la demande de {{ addslashes($u->name) }} ?')">
                            @csrf
                            <button type="submit" class="adm-btn adm-btn-success">
                                <i class="bi bi-check-lg"></i>
                                <span class="hide-sm">Approuver</span>
                            </button>
                        </form>

                        {{-- Refuser --}}
                        <form method="POST"
                              action="{{ route('admin.demandes.refuser', $u->id) }}"
                              onsubmit="return confirm('Refuser la demande de {{ addslashes($u->name) }} ? Cette action est définitive.')">
                            @csrf
                            <button type="submit" class="adm-btn adm-btn-danger">
                                <i class="bi bi-x-lg"></i>
                                <span class="hide-sm">Refuser</span>
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- ════════════════════════════════════════════════════════════
     SECTION 2 : ADMINS ACTIFS
════════════════════════════════════════════════════════════ --}}
<div class="adm-card mb-4" data-sp-animate>
    <div class="adm-card-header">
        <h6 class="adm-card-title">
            <i class="bi bi-patch-check-fill me-2" style="color:var(--a-green)"></i>
            Administrateurs actifs
        </h6>
        <a href="{{ route('admin.utilisateurs.create') }}"
           class="adm-btn adm-btn-primary" style="font-size:.78rem">
            <i class="bi bi-person-plus-fill"></i> Ajouter un admin
        </a>
    </div>

    @if($adminsActifs->isEmpty())
    <div style="padding:2.5rem 1.5rem;text-align:center">
        <p style="color:var(--a-text-muted);font-size:.875rem;margin:0">
            Aucun administrateur actif en dehors du Super Admin.
        </p>
    </div>
    @else
    <div class="table-responsive">
        <table class="adm-tbl">
            <thead>
                <tr>
                    <th style="padding-left:1.4rem">Administrateur</th>
                    <th>Email</th>
                    <th class="hide-sm">Approuvé le</th>
                    <th style="text-align:right;padding-right:1.4rem">Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($adminsActifs as $u)
            <tr>
                <td style="padding-left:1.4rem">
                    <div style="display:flex;align-items:center;gap:.75rem">
                        <div class="adm-avatar"
                             style="background:linear-gradient(135deg,#16a34a,#4ade80)">
                            {{ strtoupper(substr($u->name, 0, 2)) }}
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:.875rem;
                                        color:var(--a-text)">{{ $u->name }}</div>
                            <div class="adm-badge adm-badge-green" style="margin-top:2px">
                                <i class="bi bi-patch-check-fill"></i> Actif
                            </div>
                        </div>
                    </div>
                </td>
                <td style="font-size:.82rem;color:var(--a-text-soft)">{{ $u->email }}</td>
                <td class="hide-sm" style="font-size:.78rem;color:var(--a-text-muted)">
                    {{ $u->updated_at->format('d/m/Y') }}
                </td>
                <td style="text-align:right;padding-right:1.4rem">
                    <div style="display:flex;align-items:center;justify-content:flex-end;gap:.5rem">

                        {{-- Modifier --}}
                        <a href="{{ route('admin.utilisateurs.edit', $u->id) }}"
                           class="adm-btn adm-btn-secondary" style="font-size:.78rem">
                            <i class="bi bi-pencil-fill"></i>
                        </a>

                        {{-- Suspendre --}}
                        <form method="POST"
                              action="{{ route('admin.demandes.suspendre', $u->id) }}"
                              onsubmit="return confirm('Suspendre {{ addslashes($u->name) }} ? Il ne pourra plus accéder au panneau.')">
                            @csrf
                            <button type="submit" class="adm-btn adm-btn-warning"
                                    style="font-size:.78rem">
                                <i class="bi bi-pause-fill"></i>
                                <span class="hide-sm">Suspendre</span>
                            </button>
                        </form>

                        {{-- Supprimer --}}
                        <form method="POST"
                              action="{{ route('admin.utilisateurs.delete', $u->id) }}"
                              onsubmit="return confirm('Supprimer définitivement {{ addslashes($u->name) }} ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="adm-btn adm-btn-danger"
                                    style="font-size:.78rem">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- ════════════════════════════════════════════════════════════
     SECTION 3 : ADMINS REFUSÉS
════════════════════════════════════════════════════════════ --}}
@if($adminsRefuses->count())
<div class="adm-card" data-sp-animate>
    <div class="adm-card-header">
        <h6 class="adm-card-title">
            <i class="bi bi-x-circle-fill me-2" style="color:var(--a-red)"></i>
            Demandes refusées
        </h6>
    </div>
    <div class="table-responsive">
        <table class="adm-tbl">
            <thead>
                <tr>
                    <th style="padding-left:1.4rem">Utilisateur</th>
                    <th>Email</th>
                    <th class="hide-sm">Date</th>
                    <th style="text-align:right;padding-right:1.4rem">Réactiver</th>
                </tr>
            </thead>
            <tbody>
            @foreach($adminsRefuses as $u)
            <tr>
                <td style="padding-left:1.4rem">
                    <div style="display:flex;align-items:center;gap:.75rem">
                        <div class="adm-avatar"
                             style="background:linear-gradient(135deg,#ef4444,#f87171)">
                            {{ strtoupper(substr($u->name, 0, 2)) }}
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:.875rem;color:var(--a-text)">
                                {{ $u->name }}
                            </div>
                            <div class="adm-badge adm-badge-red" style="margin-top:2px">
                                <i class="bi bi-x-circle-fill"></i> Refusé
                            </div>
                        </div>
                    </div>
                </td>
                <td style="font-size:.82rem;color:var(--a-text-soft)">{{ $u->email }}</td>
                <td class="hide-sm" style="font-size:.78rem;color:var(--a-text-muted)">
                    {{ $u->updated_at->format('d/m/Y') }}
                </td>
                <td style="text-align:right;padding-right:1.4rem">
                    <form method="POST"
                          action="{{ route('admin.demandes.reactiver', $u->id) }}"
                          onsubmit="return confirm('Réactiver {{ addslashes($u->name) }} comme administrateur ?')">
                        @csrf
                        <button type="submit" class="adm-btn adm-btn-success"
                                style="font-size:.78rem">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            <span class="hide-sm">Réactiver</span>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection
