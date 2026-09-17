@extends('layouts.admin')
@php $pageTitle = 'Toutes les candidatures'; @endphp
@section('title', 'Candidatures')

@section('content')
<div class="d-flex align-items-center justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;color:#0f172a;margin-bottom:.2rem">
            Toutes les candidatures
        </h4>
        <p style="color:#64748b;font-size:.875rem;margin:0">{{ $candidatures->total() }} candidature(s) au total.</p>
    </div>
</div>

{{-- Filtre statut --}}
<div class="sp-card mb-4" data-sp-animate>
    <div class="sp-card-body">
        <form method="GET" action="{{ route('admin.candidatures') }}" class="d-flex flex-wrap gap-2 align-items-center">
            <span style="font-size:.82rem;font-weight:600;color:#64748b">Filtrer :</span>
            @foreach(['' => 'Toutes', 'en_attente' => 'En attente', 'acceptee' => 'Acceptées', 'rejetee' => 'Refusées'] as $v => $lbl)
            <button type="submit" name="statut" value="{{ $v }}"
                    style="font-size:.78rem;font-weight:600;padding:.3rem .9rem;border-radius:99px;
                           border:1.5px solid {{ request('statut') === $v || (!request('statut') && $v === '')
                               ? '#1447e6' : 'var(--sp-border)' }};
                           background:{{ request('statut') === $v || (!request('statut') && $v === '')
                               ? '#1447e6' : '#fff' }};
                           color:{{ request('statut') === $v || (!request('statut') && $v === '')
                               ? '#fff' : '#64748b' }};cursor:pointer">
                {{ $lbl }}
            </button>
            @endforeach
        </form>
    </div>
</div>

<div class="sp-card" data-sp-animate>
    <div class="table-responsive">
        <table class="adm-table">
            <thead>
                <tr>
                    <th class="ps-4">Stagiaire</th>
                    <th>Offre</th>
                    <th class="d-none d-md-table-cell">Entreprise</th>
                    <th class="d-none d-lg-table-cell">Date</th>
                    <th class="text-end pe-4">Statut</th>
                </tr>
            </thead>
            <tbody>
            @forelse($candidatures as $c)
            @php
            $sm = [
                'en_attente' => ['badge-attente',  'bi-hourglass-split',   'En attente'],
                'acceptee'   => ['badge-acceptee', 'bi-check-circle-fill', 'Acceptée'],
                'rejetee'    => ['badge-rejetee',  'bi-x-circle-fill',     'Refusée'],
            ];
            [$cls, $ico, $lbl] = $sm[$c->statut_cand] ?? ['badge-attente','bi-circle','—'];
            @endphp
            <tr>
                <td class="ps-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="u-avatar">{{ strtoupper(substr($c->stagiaire->name ?? 'S',0,2)) }}</div>
                        <div>
                            <div style="font-weight:600;color:#0f172a;font-size:.85rem">{{ $c->stagiaire->name ?? '—' }}</div>
                            <div style="font-size:.72rem;color:#94a3b8">{{ $c->stagiaire->email ?? '' }}</div>
                        </div>
                    </div>
                </td>
                <td style="font-size:.82rem;color:#334155;max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                    {{ $c->offre->titre_offre ?? '—' }}
                </td>
                <td class="d-none d-md-table-cell" style="font-size:.82rem;color:#64748b">
                    {{ $c->offre->entreprise->name ?? '—' }}
                </td>
                <td class="d-none d-lg-table-cell" style="color:#94a3b8;font-size:.78rem">
                    {{ $c->created_at->format('d/m/Y') }}
                </td>
                <td class="text-end pe-4">
                    <span class="sp-status-badge {{ $cls }}">
                        <i class="bi {{ $ico }}"></i> {{ $lbl }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="ps-4 py-5 text-center" style="color:#94a3b8">
                    <i class="bi bi-send" style="font-size:2rem;display:block;margin-bottom:.75rem"></i>
                    Aucune candidature trouvée.
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($candidatures->hasPages())
    <div class="d-flex justify-content-center py-4">{{ $candidatures->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
