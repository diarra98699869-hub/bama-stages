@extends('layouts.stagiaire')

@php $pageTitle = 'Mes candidatures'; @endphp
@section('title', 'Mes candidatures')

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

{{-- ── En-tête ──────────────────────────────────────────────── --}}
<div class="d-flex align-items-center justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;
                   color:#0f172a;margin-bottom:.2rem">Mes candidatures</h4>
        <p style="color:#64748b;font-size:.88rem;margin:0">
            Suivez l'état de toutes vos candidatures en temps réel.
        </p>
    </div>
    <a href="{{ route('stagiaire.recherche') }}" class="sp-btn sp-btn-primary">
        <i class="bi bi-plus-circle-fill"></i> Nouvelle candidature
    </a>
</div>

{{-- ── Mini-stats statuts ───────────────────────────────────── --}}
@php
$total   = $candidatures->total();
$accept  = $candidatures->getCollection()->where('statut_cand','acceptee')->count();
$attente = $candidatures->getCollection()->where('statut_cand','en_attente')->count();
$rejete  = $candidatures->getCollection()->where('statut_cand','rejetee')->count();

$statusMap = [
    'en_attente' => ['badge-attente',  'bi-hourglass-split',  'En attente',  '#b45309'],
    'acceptee'   => ['badge-acceptee', 'bi-check-circle-fill','Acceptée',    '#15803d'],
    'rejetee'    => ['badge-rejetee',  'bi-x-circle-fill',    'Rejetée',     '#dc2626'],
];
@endphp

<div class="row g-3 mb-4">
    @foreach([
        ['total', 'Total envoyées',   'bi-send-fill',      '#1447e6','#eff6ff', $total],
        ['acc',   'Acceptées',        'bi-check-circle-fill','#16a34a','#dcfce7', $accept],
        ['att',   'En attente',       'bi-hourglass-split','#d97706','#fef3c7', $attente],
        ['rej',   'Refusées',         'bi-x-circle-fill',  '#ef4444','#fee2e2', $rejete],
    ] as [$k, $lbl, $icon, $ic, $bg, $statVal])
    <div class="col-6 col-xl-3" data-sp-animate data-delay="{{ $loop->index * 80 }}">
        <div class="sp-stat-card" style="color:{{ $ic }}">
            <div class="icon-wrap" style="background:{{ $bg }};color:{{ $ic }}">
                <i class="bi {{ $icon }}"></i>
            </div>
            <div>
                <div class="stat-num">{{ $statVal }}</div>
                <div class="stat-label">{{ $lbl }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- ── Tableau des candidatures ─────────────────────────────── --}}
<div class="sp-card" data-sp-animate>
    <div class="sp-card-header">
        <h6 class="sp-card-title">
            <i class="bi bi-list-check me-2" style="color:#1447e6"></i>
            Historique des candidatures
        </h6>
        {{-- Filtre statut --}}
        <div class="d-flex gap-2 flex-wrap">
            @foreach([['','Toutes'],['en_attente','En attente'],['acceptee','Acceptées'],['rejetee','Refusées']] as [$fVal,$fLbl])
            <a href="{{ route('stagiaire.candidatures', $fVal ? ['statut'=>$fVal] : []) }}"
               style="font-size:.75rem;font-weight:600;padding:.28rem .85rem;
                      border-radius:99px;text-decoration:none;transition:all .2s;
                      {{ request('statut') === $fVal || (!request('statut') && $fVal === '')
                         ? 'background:#1447e6;color:#fff'
                         : 'background:#f1f5f9;color:#64748b' }}">
                {{ $fLbl }}
            </a>
            @endforeach
        </div>
    </div>

    @if($candidatures->isEmpty())
    {{-- Aucune candidature --}}
    <div class="text-center py-5">
        <p style="font-size:1.1rem;color:var(--text-soft)">
            <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:1rem;color:#94a3b8"></i>
            Vous n'avez encore candidaté à aucune offre. Commencez à explorer les offres de stage disponibles!
        </p>
        <a href="{{ route('stagiaire.recherche') }}" class="sp-btn sp-btn-primary mt-3">
            <i class="bi bi-search"></i> Consulter les offres
        </a>
    </div>
    @else
    <div class="table-responsive">
        <table class="table mb-0">
            <thead style="background:#f8fafc">
                <tr>
                    <th class="px-4 py-3" style="font-size:.72rem;text-transform:uppercase;
                                                   letter-spacing:.06em;color:#94a3b8;
                                                   border:none;font-weight:700">Entreprise</th>
                    <th class="py-3" style="font-size:.72rem;text-transform:uppercase;
                                            letter-spacing:.06em;color:#94a3b8;
                                            border:none;font-weight:700">Poste</th>
                    <th class="py-3 d-none d-md-table-cell"
                        style="font-size:.72rem;text-transform:uppercase;
                               letter-spacing:.06em;color:#94a3b8;border:none;font-weight:700">
                        Date
                    </th>
                    <th class="py-3" style="font-size:.72rem;text-transform:uppercase;
                                            letter-spacing:.06em;color:#94a3b8;
                                            border:none;font-weight:700">Statut</th>
                    <th class="py-3 text-end pe-4"
                        style="font-size:.72rem;text-transform:uppercase;
                               letter-spacing:.06em;color:#94a3b8;border:none;font-weight:700">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
            @foreach($candidatures as $c)
            @php
                [$cls, $ico, $lbl] = $statusMap[$c->statut_cand] ?? ['badge-attente','bi-circle','Inconnu'];
                $cTitre   = addslashes($c->offre->titre_offre ?? '');
                $cEntreprise = addslashes($c->offre->entreprise->name ?? '');
                $cDate    = $c->created_at->format('d/m/Y');
            @endphp
            <tr style="border-top:1px solid #f1f5f9;transition:background .15s"
                onmouseover="this.style.background='#f8fafc'"
                onmouseout="this.style.background='transparent'">
                <td class="px-4 py-3 align-middle">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:36px;height:36px;border-radius:10px;
                                    background:#1447e6;color:#fff;font-weight:700;
                                    font-size:.75rem;font-family:'Poppins',sans-serif;
                                    display:flex;align-items:center;justify-content:center">
                            {{ strtoupper(substr($c->offre->entreprise->name ?? 'E', 0, 2)) }}
                        </div>
                        <span style="font-weight:600;font-size:.875rem;color:#0f172a">
                            {{ $c->offre->entreprise->name ?? '—' }}
                        </span>
                    </div>
                </td>
                <td class="py-3 align-middle">
                    <div style="font-size:.875rem;color:#334155;font-weight:500;
                                max-width:220px;white-space:nowrap;overflow:hidden;
                                text-overflow:ellipsis">
                        {{ $c->offre->titre_offre ?? '—' }}
                    </div>
                </td>
                <td class="py-3 align-middle d-none d-md-table-cell"
                    style="color:#94a3b8;font-size:.8rem;white-space:nowrap">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ $cDate }}
                </td>
                <td class="py-3 align-middle">
                    <span class="sp-status-badge {{ $cls }}">
                        <i class="bi {{ $ico }}"></i> {{ $lbl }}
                    </span>
                </td>
                <td class="py-3 align-middle text-end pe-4">
                    <button class="sp-btn sp-btn-ghost sp-btn-sm"
                            onclick="showDetailModal('{{ $cTitre }}','{{ $cEntreprise }}','{{ $lbl }}','{{ $cDate }}')">
                        <i class="bi bi-eye-fill"></i> Détails
                    </button>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($candidatures->hasPages())
    <div class="d-flex justify-content-center py-4">
        {{ $candidatures->links('pagination::bootstrap-5') }}
    </div>
    @endif
    @endif
</div>

{{-- ── Modal détail candidature ─────────────────────────────── --}}
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius:20px;border:none;
                                          box-shadow:0 20px 60px rgba(0,0,0,.15)">
            <div class="modal-header border-0 pb-0">
                <h6 style="font-family:'Poppins',sans-serif;font-weight:700;
                           font-size:1rem;margin:0">Détail de la candidature</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-3">
                <div class="d-flex flex-column gap-3">
                    <div>
                        <div style="font-size:.72rem;font-weight:600;
                                    text-transform:uppercase;letter-spacing:.08em;
                                    color:#94a3b8;margin-bottom:.25rem">Poste</div>
                        <div style="font-weight:600;color:#0f172a;font-size:.9rem"
                             id="modal-titre">—</div>
                    </div>
                    <div>
                        <div style="font-size:.72rem;font-weight:600;
                                    text-transform:uppercase;letter-spacing:.08em;
                                    color:#94a3b8;margin-bottom:.25rem">Entreprise</div>
                        <div style="font-weight:600;color:#0f172a;font-size:.9rem"
                             id="modal-co">—</div>
                    </div>
                    <div>
                        <div style="font-size:.72rem;font-weight:600;
                                    text-transform:uppercase;letter-spacing:.08em;
                                    color:#94a3b8;margin-bottom:.25rem">Date de candidature</div>
                        <div style="color:#334155;font-size:.875rem" id="modal-date">—</div>
                    </div>
                    <div>
                        <div style="font-size:.72rem;font-weight:600;
                                    text-transform:uppercase;letter-spacing:.08em;
                                    color:#94a3b8;margin-bottom:.25rem">Statut</div>
                        <span class="sp-status-badge" id="modal-statut"
                              style="font-size:.78rem">—</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="sp-btn sp-btn-ghost w-100 justify-content-center"
                        data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('page-scripts')
<script>
function showDetailModal(titre, co, statut, date) {
    document.getElementById('modal-titre').textContent  = titre;
    document.getElementById('modal-co').textContent     = co;
    document.getElementById('modal-date').textContent   = date;
    const badge = document.getElementById('modal-statut');
    badge.textContent = statut;
    badge.className   = 'sp-status-badge ';
    if (statut === 'Acceptée')   badge.classList.add('badge-acceptee');
    else if (statut === 'Rejetée') badge.classList.add('badge-rejetee');
    else badge.classList.add('badge-attente');
    new bootstrap.Modal(document.getElementById('detailModal')).show();
}
</script>
@endsection
