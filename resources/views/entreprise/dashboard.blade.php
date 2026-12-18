@extends('layouts.entreprise')
@php $pageTitle = 'Tableau de bord'; @endphp
@section('title', 'Tableau de bord')

@section('content')

{{-- ── En-tête ──────────────────────────────────────────── --}}
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center
            justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.45rem;
                   color:#0f172a;margin-bottom:.25rem">
            Bonjour, {{ Auth::user()->name }} 👋
        </h4>
        <p style="color:#64748b;font-size:.9rem;margin:0">
            Bienvenue sur votre espace de recrutement BamaStages.
        </p>
    </div>
    <a href="{{ route('entreprise.offres.create') }}" class="sp-btn sp-btn-orange flex-shrink-0">
        <i class="bi bi-plus-circle-fill"></i> Publier une offre
    </a>
</div>

{{-- ── 6 Cartes statistiques ────────────────────────────── --}}
<div class="row g-3 mb-4">

    @php
    $statCards = [
        ['offres_total',   'bi-briefcase-fill',      '#1447e6','#eff6ff', 'Offres publiées',       '+2 ce mois'],
        ['candidatures',   'bi-people-fill',          '#16a34a','#dcfce7', 'Candidatures reçues',   'Total'],
        ['entretiens',     'bi-calendar-check-fill',  '#9333ea','#fdf4ff', 'Entretiens programmés', 'Ce mois'],
        ['recrutes',       'bi-patch-check-fill',     '#f97316','#fff7ed', 'Stagiaires recrutés',   'Total'],
        ['offres_actives', 'bi-toggle-on',            '#0ea5e9','#e0f2fe', 'Offres actives',        'En ligne'],
        ['offres_expirees','bi-clock-history',        '#ef4444','#fee2e2', 'Offres expirées',       'À renouveler'],
    ];
    @endphp

    @foreach($statCards as $i => [$key, $icon, $ic, $bg, $label, $sub])
    <div class="col-6 col-xl-4" data-sp-animate data-delay="{{ ($i % 3 + 1) * 100 }}">
        <div class="sp-stat-card" style="color:{{ $ic }}">
            <div class="icon-wrap" style="background:{{ $bg }};color:{{ $ic }}">
                <i class="bi {{ $icon }}"></i>
            </div>
            <div>
                <div class="stat-num js-counter" data-target="{{ $stats[$key] ?? 0 }}">
                    {{ $stats[$key] ?? 0 }}
                </div>
                <div class="stat-label">{{ $label }}</div>
                <div style="font-size:.72rem;color:#94a3b8;margin-top:.1rem">{{ $sub }}</div>
            </div>
        </div>
    </div>
    @endforeach

</div>

{{-- ── Graphiques + activité récente ───────────────────── --}}
<div class="row g-4 mb-4">

    {{-- Graphique : évolution candidatures --}}
    <div class="col-lg-8" data-sp-animate>
        <div class="sp-card h-100">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-graph-up-arrow me-2" style="color:#1447e6"></i>
                    Évolution des candidatures
                </h6>
                <span style="font-size:.75rem;font-weight:600;color:#94a3b8;
                             background:#f1f5f9;padding:.25rem .75rem;border-radius:99px">
                    6 derniers mois
                </span>
            </div>
            <div class="sp-card-body">
                <canvas id="chartCandidatures" height="110"></canvas>
            </div>
        </div>
    </div>

    {{-- Graphique : répartition statuts --}}
    <div class="col-lg-4" data-sp-animate data-delay="100">
        <div class="sp-card h-100">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-pie-chart-fill me-2" style="color:#9333ea"></i>
                    Statuts candidatures
                </h6>
            </div>
            <div class="sp-card-body d-flex flex-column align-items-center">
                <canvas id="chartStatuts" width="200" height="200"></canvas>
                <div class="d-flex flex-wrap justify-content-center gap-3 mt-3">
                    @foreach([['#fef3c7','#b45309','En attente'],['#dcfce7','#15803d','Acceptées'],['#fee2e2','#dc2626','Refusées']] as [$bg,$c,$lbl])
                    <div class="d-flex align-items-center gap-1" style="font-size:.75rem;font-weight:600;color:#334155">
                        <span style="width:10px;height:10px;border-radius:50%;background:{{ $c }};display:inline-block"></span>
                        {{ $lbl }}
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ── Ligne : activité récente + offres publiées/mois ── --}}
<div class="row g-4">

    {{-- Candidatures récentes --}}
    <div class="col-lg-7" data-sp-animate>
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-clock-history me-2" style="color:#f97316"></i>
                    Activité récente
                </h6>
                <a href="{{ route('entreprise.candidatures') }}"
                   class="sp-btn sp-btn-ghost sp-btn-sm">
                    Tout voir <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @if($recentCandidatures->isEmpty())
            <div class="sp-card-body text-center py-5">
                <div style="font-size:3rem;margin-bottom:1rem">📭</div>
                <p style="color:#94a3b8;font-size:.9rem;margin:0">
                    Aucune candidature pour l'instant.
                </p>
                <a href="{{ route('entreprise.offres.create') }}"
                   class="sp-btn sp-btn-orange mt-3">
                    <i class="bi bi-plus-circle-fill"></i> Publier votre première offre
                </a>
            </div>
            @else
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:.875rem">
                    <thead style="background:#f8fafc">
                        <tr>
                            <th class="px-4 py-3 fw-600"
                                style="font-size:.72rem;text-transform:uppercase;
                                       letter-spacing:.06em;color:#64748b;border:none;font-weight:700">
                                Candidat
                            </th>
                            <th class="py-3 fw-600 d-none d-md-table-cell"
                                style="font-size:.72rem;text-transform:uppercase;
                                       letter-spacing:.06em;color:#64748b;border:none;font-weight:700">
                                Poste
                            </th>
                            <th class="py-3 fw-600"
                                style="font-size:.72rem;text-transform:uppercase;
                                       letter-spacing:.06em;color:#64748b;border:none;font-weight:700">
                                Statut
                            </th>
                            <th class="py-3 fw-600 text-end pe-4"
                                style="font-size:.72rem;text-transform:uppercase;
                                       letter-spacing:.06em;color:#64748b;border:none;font-weight:700">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($recentCandidatures as $c)
                    @php
                        $sm = [
                            'en_attente' => ['badge-attente',  'bi-hourglass-split',   'En attente'],
                            'acceptee'   => ['badge-acceptee', 'bi-check-circle-fill', 'Acceptée'],
                            'rejetee'    => ['badge-rejetee',  'bi-x-circle-fill',     'Refusée'],
                        ];
                        [$cls, $ico, $lbl] = $sm[$c->statut_cand] ?? ['badge-attente','bi-circle','—'];
                    @endphp
                    <tr style="border-top:1px solid #f1f5f9;transition:background .15s"
                        onmouseover="this.style.background='#f8fafc'"
                        onmouseout="this.style.background='transparent'">
                        <td class="px-4 py-3 align-middle">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:34px;height:34px;border-radius:50%;
                                            background:linear-gradient(135deg,#1447e6,#60a5fa);
                                            color:#fff;font-weight:700;font-size:.78rem;
                                            display:flex;align-items:center;justify-content:center;
                                            flex-shrink:0">
                                    {{ strtoupper(substr($c->stagiaire->name ?? 'S', 0, 2)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:.85rem;color:#0f172a">
                                        {{ $c->stagiaire->name ?? '—' }}
                                    </div>
                                    <div style="font-size:.72rem;color:#94a3b8">
                                        {{ $c->created_at->diffForHumans() }}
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
                        <td class="py-3 align-middle">
                            <span class="sp-status-badge {{ $cls }}">
                                <i class="bi {{ $ico }}"></i> {{ $lbl }}
                            </span>
                        </td>
                        <td class="py-3 align-middle text-end pe-4">
                            <a href="{{ route('entreprise.candidatures') }}"
                               class="sp-btn sp-btn-ghost sp-btn-sm">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    {{-- Graphique : offres par mois + actions rapides --}}
    <div class="col-lg-5 d-flex flex-column gap-4" data-sp-animate data-delay="100">

        {{-- Graphique barres : offres par mois --}}
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-bar-chart-fill me-2" style="color:#16a34a"></i>
                    Offres publiées / mois
                </h6>
            </div>
            <div class="sp-card-body">
                <canvas id="chartOffres" height="140"></canvas>
            </div>
        </div>

        {{-- Actions rapides --}}
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-lightning-fill me-2" style="color:#d97706"></i>
                    Actions rapides
                </h6>
            </div>
            <div class="sp-card-body d-flex flex-column gap-2">
                @foreach([
                    [route('entreprise.offres.create'), 'bi-plus-circle-fill', '#fff7ed','#f97316', 'Publier une nouvelle offre'],
                    [route('entreprise.candidatures'),  'bi-people-fill',       '#dcfce7','#16a34a', 'Consulter les candidatures'],
                    [route('entreprise.stagiaires'),    'bi-search',            '#eff6ff','#1447e6', 'Rechercher un stagiaire'],
                    [route('entreprise.entretiens'),    'bi-calendar-plus-fill','#fdf4ff','#9333ea', 'Programmer un entretien'],
                ] as [$url, $icon, $bg, $ic, $label])
                <a href="{{ $url }}"
                   style="display:flex;align-items:center;gap:.85rem;padding:.7rem .9rem;
                          border-radius:12px;border:1.5px solid var(--sp-border);
                          background:#fff;transition:all .2s;text-decoration:none"
                   onmouseover="this.style.borderColor='{{ $ic }}';this.style.background='{{ $bg }}'"
                   onmouseout="this.style.borderColor='var(--sp-border)';this.style.background='#fff'">
                    <div style="width:36px;height:36px;border-radius:10px;background:{{ $bg }};
                                color:{{ $ic }};font-size:1rem;display:flex;align-items:center;
                                justify-content:center;flex-shrink:0">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                    <span style="font-size:.875rem;font-weight:600;color:#334155">{{ $label }}</span>
                    <i class="bi bi-chevron-right ms-auto" style="font-size:.7rem;color:#94a3b8"></i>
                </a>
                @endforeach
            </div>
        </div>

    </div>
</div>

@endsection

@section('page-scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const chartLabels = @json($chartData['labels']);
const chartData   = @json($chartData['data']);
const chartOffresData = @json($chartOffres['data']);

/* ── Palette commune ─────────────────── */
const blue   = '#1447e6';
const orange = '#f97316';
const green  = '#16a34a';

/* ── Graphique 1 : ligne candidatures ── */
new Chart(document.getElementById('chartCandidatures'), {
    type: 'line',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Candidatures',
            data: chartData.length ? chartData : [0,0,0,0,0,0],
            borderColor: blue,
            backgroundColor: 'rgba(20,71,230,.08)',
            borderWidth: 2.5,
            pointBackgroundColor: blue,
            pointRadius: 4,
            pointHoverRadius: 6,
            fill: true,
            tension: .4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false }, tooltip: { mode: 'index' } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' },
                 ticks: { color: '#94a3b8', font: { size: 11 } } },
            x: { grid: { display: false },
                 ticks: { color: '#94a3b8', font: { size: 11 } } }
        }
    }
});

/* ── Graphique 2 : doughnut statuts ─── */
new Chart(document.getElementById('chartStatuts'), {
    type: 'doughnut',
    data: {
        labels: ['En attente', 'Acceptées', 'Refusées'],
        datasets: [{
            data: [
                {{ ($stats['candidatures'] ?? 0) - ($stats['recrutes'] ?? 0) - ($stats['rejetees'] ?? 0) }},
                {{ $stats['recrutes'] ?? 0 }},
                {{ $stats['rejetees'] ?? 0 }}
            ],
            backgroundColor: ['#fef3c7','#dcfce7','#fee2e2'],
            borderColor:     ['#b45309','#15803d','#dc2626'],
            borderWidth: 2,
            hoverOffset: 6,
        }]
    },
    options: {
        cutout: '68%',
        plugins: { legend: { display: false }, tooltip: { mode: 'index' } },
        responsive: true,
        maintainAspectRatio: true,
    }
});

/* ── Graphique 3 : barres offres/mois ── */
new Chart(document.getElementById('chartOffres'), {
    type: 'bar',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Offres',
            data: chartOffresData,
            backgroundColor: 'rgba(249,115,22,.15)',
            borderColor: orange,
            borderWidth: 2,
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' },
                 ticks: { color: '#94a3b8', font: { size: 10 }, stepSize: 1 } },
            x: { grid: { display: false },
                 ticks: { color: '#94a3b8', font: { size: 10 } } }
        }
    }
});

/* ── Compteurs animés ───────────────── */
document.querySelectorAll('.js-counter').forEach(el => {
    const target = parseInt(el.dataset.target, 10) || 0;
    if (!target) return;
    let cur = 0;
    const step = Math.ceil(target / 40);
    const t = setInterval(() => {
        cur = Math.min(cur + step, target);
        el.textContent = cur;
        if (cur >= target) clearInterval(t);
    }, 30);
});
</script>
@endsection
