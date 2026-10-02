@extends('layouts.entreprise')
@php $pageTitle = 'Candidatures reçues'; @endphp
@section('title', 'Candidatures')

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
            Candidatures reçues
        </h4>
        <p style="color:#64748b;font-size:.88rem;margin:0">
            Gérez et analysez les candidatures pour vos offres.
        </p>
    </div>
</div>

@if($candidatures->count() > 0)

    {{-- Tableau des candidatures --}}
    <div class="sp-card" data-sp-animate>
        <div class="sp-card-header">
            <h6 class="sp-card-title">
                <i class="bi bi-send-fill me-2"></i> {{ $candidatures->count() }} candidature(s)
            </h6>
        </div>
        <div class="table-responsive">
            <table class="table mb-0" style="font-size:.875rem">
                <thead style="background:var(--sp-bg)">
                    <tr>
                        <th class="px-4 py-3" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;
                                                      color:#64748b;border:none;font-weight:700">
                            Candidat
                        </th>
                        <th class="py-3 d-none d-md-table-cell" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;
                                                      color:#64748b;border:none;font-weight:700">
                            Offre
                        </th>
                        <th class="py-3" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;
                                                      color:#64748b;border:none;font-weight:700">
                            Date
                        </th>
                        <th class="py-3" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;
                                                      color:#64748b;border:none;font-weight:700">
                            Statut
                        </th>
                        <th class="py-3 text-end pe-4" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;
                                                      color:#64748b;border:none;font-weight:700">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                @foreach($candidatures as $c)
                @php
                    $sm = [
                        'en_attente' => ['badge-attente',  'bi-hourglass-split',   'En attente'],
                        'acceptee'   => ['badge-acceptee', 'bi-check-circle-fill', 'Acceptée'],
                        'rejetee'    => ['badge-rejetee',  'bi-x-circle-fill',     'Rejetée'],
                    ];
                    [$cls, $ico, $lbl] = $sm[$c->statut_cand] ?? ['badge-attente','bi-circle','—'];
                @endphp
                <tr style="border-top:1px solid var(--sp-border);transition:background .15s"
                    onmouseover="this.style.background='var(--sp-bg)'"
                    onmouseout="this.style.background='transparent'">
                    <td class="px-4 py-3 align-middle">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:34px;height:34px;border-radius:50%;
                                        background:linear-gradient(135deg,var(--sp-primary),#60a5fa);
                                        color:#fff;font-weight:700;font-size:.78rem;
                                        display:flex;align-items:center;justify-content:center;
                                        flex-shrink:0">
                                {{ strtoupper(substr($c->stagiaire->name ?? 'S', 0, 2)) }}
                            </div>
                            <div style="min-width:0">
                                <div style="font-weight:600;font-size:.85rem;color:#0f172a">
                                    {{ $c->stagiaire->name ?? '—' }}
                                </div>
                                <div style="font-size:.72rem;color:#94a3b8">
                                    {{ $c->stagiaire->email ?? '—' }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="py-3 align-middle d-none d-md-table-cell">
                        <div style="font-size:.82rem;color:#334155;max-width:180px;
                                    white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            {{ $c->offre->titre_offre ?? '—' }}
                        </div>
                    </td>
                    <td class="py-3 align-middle" style="color:#64748b;white-space:nowrap;font-size:.85rem">
                        {{ $c->created_at->format('d/m/Y') }}
                    </td>
                    <td class="py-3 align-middle">
                        <span class="sp-status-badge {{ $cls }}">
                            <i class="bi {{ $ico }}"></i> {{ $lbl }}
                        </span>
                    </td>
                    <td class="py-3 align-middle text-end pe-4">
                        <div class="d-flex gap-2 justify-content-end">
                            @if($c->statut_cand === 'en_attente')
                            <form action="{{ route('entreprise.candidatures.accepter', $c->id) }}" method="POST" style="display:inline">
                                @csrf
                                <button type="submit" class="sp-btn sp-btn-success sp-btn-sm" title="Accepter">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                            <form action="{{ route('entreprise.candidatures.rejeter', $c->id) }}" method="POST" style="display:inline">
                                @csrf
                                <button type="submit" class="sp-btn sp-btn-danger sp-btn-sm" title="Rejeter">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

@else

    {{-- État vide --}}
    <div class="sp-card" data-sp-animate>
        <div class="sp-card-body text-center py-5">
            <div style="font-size:3rem;margin-bottom:1rem">📭</div>
            <h5 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:1.1rem;
                       color:var(--sp-text);margin-bottom:.5rem">
                Aucune candidature
            </h5>
            <p style="color:var(--sp-text-soft);font-size:.9rem">
                Vous n'avez pas encore reçu de candidatures.
            </p>
        </div>
    </div>

@endif

@endsection
