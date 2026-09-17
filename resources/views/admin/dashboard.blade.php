@extends('layouts.admin')
@php $pageTitle = 'Tableau de bord'; @endphp
@section('title', 'Tableau de bord Admin')

@section('content')

{{-- En-tête --}}
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center
            justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;
                   color:#0f172a;margin-bottom:.2rem">
            Bonjour, {{ Auth::user()->name }} 👋
        </h4>
        <p style="color:#64748b;font-size:.875rem;margin:0">
            Bienvenue dans le panneau d'administration BamaStages.
            <span style="font-size:.75rem;color:#94a3b8;margin-left:.5rem">
                {{ now()->isoFormat('dddd D MMMM YYYY, HH:mm') }}
            </span>
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.utilisateurs.create') }}" class="sp-btn sp-btn-red sp-btn-sm">
            <i class="bi bi-person-plus-fill"></i> Nouvel utilisateur
        </a>
        <a href="{{ route('admin.statistiques') }}" class="sp-btn sp-btn-ghost sp-btn-sm">
            <i class="bi bi-bar-chart-line-fill"></i> Statistiques
        </a>
    </div>
</div>

{{-- 8 cartes KPI --}}
<div class="row g-3 mb-4">
    @php
    $kpis = [
        ['users',        'bi-people-fill',        '#1447e6','#eff6ff', 'Utilisateurs',       $stats['users'],        'Total inscrits'],
        ['stagiaires',   'bi-mortarboard-fill',   '#9333ea','#fdf4ff', 'Stagiaires',          $stats['stagiaires'],    'Cherchent un stage'],
        ['entreprises',  'bi-building-fill',      '#f97316','#fff7ed', 'Entreprises',         $stats['entreprises'],   'Recruteurs actifs'],
        ['offres',       'bi-briefcase-fill',      '#16a34a','#dcfce7', 'Offres publiées',     $stats['offres'],        'Toutes les offres'],
        ['candidatures', 'bi-send-fill',           '#0ea5e9','#e0f2fe', 'Candidatures',        $stats['candidatures'],  'Total reçues'],
        ['acceptees',    'bi-check-circle-fill',   '#16a34a','#dcfce7', 'Acceptées',           $stats['acceptees'],     'Recrutements réussis'],
        ['en_attente',   'bi-hourglass-split',     '#d97706','#fef3c7', 'En attente',          $stats['en_attente'],    'À traiter'],
        ['this_month_users','bi-calendar-plus-fill','#dc2626','#fee2e2','Nouveaux ce mois',    $stats['this_month_users'],'Inscriptions récentes'],
    ];
    @endphp

    @foreach($kpis as $i => [$key, $icon, $ic, $bg, $label, $val, $sub])
    <div class="col-6 col-xl-3" data-sp-animate data-delay="{{ ($i % 4 + 1) * 80 }}">
        <div class="sp-stat-card" style="color:{{ $ic }}">
            <div class="icon-wrap" style="background:{{ $bg }};color:{{ $ic }}">
                <i class="bi {{ $icon }}"></i>
            </div>
            <div>
                <div class="stat-num js-count" data-target="{{ $val }}">{{ $val }}</div>
                <div class="stat-label">{{ $label }}</div>
                <div style="font-size:.7rem;color:#94a3b8;margin-top:.1rem">{{ $sub }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Graphiques --}}
<div class="row g-4 mb-4">

    {{-- Ligne courbe — utilisateurs --}}
    <div class="col-lg-8" data-sp-animate>
        <div class="sp-card h-100">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-people-fill me-2" style="color:#1447e6"></i>
                    Inscriptions — 6 derniers mois
                </h6>
                <span style="font-size:.72rem;color:#94a3b8;background:#f1f5f9;
                             padding:.2rem .7rem;border-radius:99px">Utilisateurs</span>
            </div>
            <div class="sp-card-body"><canvas id="chartUsers" height="100"></canvas></div>
        </div>
    </div>

    {{-- Doughnut — répartition candidatures --}}
    <div class="col-lg-4" data-sp-animate data-delay="100">
        <div class="sp-card h-100">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-pie-chart-fill me-2" style="color:#9333ea"></i>
                    Candidatures
                </h6>
            </div>
            <div class="sp-card-body d-flex flex-column align-items-center">
                <canvas id="chartCands" width="200" height="200"></canvas>
                <div class="d-flex flex-wrap justify-content-center gap-3 mt-3">
                    @foreach([['#fef3c7','#b45309','En attente'],['#dcfce7','#15803d','Acceptées'],['#fee2e2','#dc2626','Refusées']] as [$cbg,$cc,$cl])
                    <div class="d-flex align-items-center gap-1" style="font-size:.72rem;font-weight:600;color:#334155">
                        <span style="width:9px;height:9px;border-radius:50%;background:{{ $cc }};display:inline-block"></span>
                        {{ $cl }}
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Offres + candidatures graphiques --}}
<div class="row g-4 mb-4">
    <div class="col-md-6" data-sp-animate>
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-briefcase-fill me-2" style="color:#16a34a"></i>
                    Offres publiées / mois
                </h6>
            </div>
            <div class="sp-card-body"><canvas id="chartOffres" height="130"></canvas></div>
        </div>
    </div>
    <div class="col-md-6" data-sp-animate data-delay="100">
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-send-fill me-2" style="color:#f97316"></i>
                    Candidatures / mois
                </h6>
            </div>
            <div class="sp-card-body"><canvas id="chartCandsMonth" height="130"></canvas></div>
        </div>
    </div>
</div>

{{-- Dernières activités --}}
<div class="row g-4">

    {{-- Derniers utilisateurs --}}
    <div class="col-lg-6" data-sp-animate>
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-person-plus-fill me-2" style="color:#1447e6"></i>
                    Derniers inscrits
                </h6>
                <a href="{{ route('admin.utilisateurs') }}" class="sp-btn sp-btn-ghost sp-btn-sm">
                    Voir tout <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th class="ps-4">Utilisateur</th>
                            <th>Rôle</th>
                            <th>Date</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($recentUsers as $u)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="u-avatar">{{ strtoupper(substr($u->name,0,2)) }}</div>
                                <div>
                                    <div style="font-weight:600;color:#0f172a;font-size:.85rem">{{ $u->name }}</div>
                                    <div style="font-size:.72rem;color:#94a3b8">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @php
                            $roleMap = [
                                'Stagiaire'  => ['#fdf4ff','#9333ea'],
                                'Entreprise' => ['#fff7ed','#f97316'],
                                'Admin'      => ['#fee2e2','#dc2626'],
                            ];
                            [$rb,$rc] = $roleMap[$u->role_user] ?? ['#f1f5f9','#64748b'];
                            @endphp
                            <span style="background:{{ $rb }};color:{{ $rc }};font-size:.7rem;
                                         font-weight:700;padding:.2rem .7rem;border-radius:99px">
                                {{ $u->role_user }}
                            </span>
                        </td>
                        <td style="color:#94a3b8;font-size:.78rem">{{ $u->created_at->format('d/m/Y') }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.utilisateurs.edit', $u->id) }}"
                               class="sp-btn sp-btn-ghost sp-btn-sm">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="ps-4 py-4 text-center" style="color:#94a3b8">Aucun utilisateur</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Dernières candidatures --}}
    <div class="col-lg-6" data-sp-animate data-delay="100">
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-clock-history me-2" style="color:#f97316"></i>
                    Candidatures récentes
                </h6>
                <a href="{{ route('admin.candidatures') }}" class="sp-btn sp-btn-ghost sp-btn-sm">
                    Voir tout <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th class="ps-4">Stagiaire</th>
                            <th>Offre</th>
                            <th class="text-end pe-4">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($recentCandidatures as $c)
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
                            <div style="font-weight:600;font-size:.85rem;color:#0f172a">
                                {{ $c->stagiaire->name ?? '—' }}
                            </div>
                        </td>
                        <td>
                            <div style="font-size:.82rem;color:#64748b;max-width:160px;
                                        white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                                {{ $c->offre->titre_offre ?? '—' }}
                            </div>
                        </td>
                        <td class="text-end pe-4">
                            <span class="sp-status-badge {{ $cls }}">
                                <i class="bi {{ $ico }}"></i> {{ $lbl }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="ps-4 py-4 text-center" style="color:#94a3b8">Aucune candidature</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection

@section('page-scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const uLabels = @json($chartUsers['labels']);
const uData   = @json($chartUsers['data']);
const oLabels = @json($chartOffres['labels']);
const oData   = @json($chartOffres['data']);
const cLabels = @json($chartCandidatures['labels']);
const cData   = @json($chartCandidatures['data']);

const gridColor = 'rgba(0,0,0,.05)';

/* Utilisateurs — ligne */
new Chart(document.getElementById('chartUsers'), {
    type: 'line',
    data: {
        labels: uLabels,
        datasets: [{
            label: 'Inscriptions',
            data: uData.length ? uData : [0,0,0,0,0,0],
            borderColor: '#1447e6',
            backgroundColor: 'rgba(20,71,230,.07)',
            borderWidth: 2.5,
            pointBackgroundColor: '#1447e6',
            pointRadius: 4,
            pointHoverRadius: 6,
            fill: true,
            tension: .4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: gridColor },
                 ticks: { color: '#94a3b8', font: { size: 11 }, stepSize: 1 } },
            x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 } } }
        }
    }
});

/* Candidatures — doughnut */
new Chart(document.getElementById('chartCands'), {
    type: 'doughnut',
    data: {
        labels: ['En attente','Acceptées','Refusées'],
        datasets: [{
            data: [{{ $stats['en_attente'] }}, {{ $stats['acceptees'] }}, {{ $stats['rejetees'] }}],
            backgroundColor: ['#fef3c7','#dcfce7','#fee2e2'],
            borderColor:     ['#b45309','#15803d','#dc2626'],
            borderWidth: 2, hoverOffset: 6,
        }]
    },
    options: {
        cutout: '70%',
        plugins: { legend: { display: false } },
        responsive: true,
        maintainAspectRatio: true,
    }
});

/* Offres — barres */
new Chart(document.getElementById('chartOffres'), {
    type: 'bar',
    data: {
        labels: oLabels,
        datasets: [{
            label: 'Offres',
            data: oData.length ? oData : [0,0,0,0,0,0],
            backgroundColor: 'rgba(22,163,74,.15)',
            borderColor: '#16a34a',
            borderWidth: 2,
            borderRadius: 7,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: gridColor },
                 ticks: { color: '#94a3b8', font: { size: 10 }, stepSize: 1 } },
            x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 10 } } }
        }
    }
});

/* Candidatures — barres */
new Chart(document.getElementById('chartCandsMonth'), {
    type: 'bar',
    data: {
        labels: cLabels,
        datasets: [{
            label: 'Candidatures',
            data: cData.length ? cData : [0,0,0,0,0,0],
            backgroundColor: 'rgba(249,115,22,.14)',
            borderColor: '#f97316',
            borderWidth: 2,
            borderRadius: 7,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: gridColor },
                 ticks: { color: '#94a3b8', font: { size: 10 }, stepSize: 1 } },
            x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 10 } } }
        }
    }
});

/* Compteurs animés */
document.querySelectorAll('.js-count').forEach(el => {
    const target = parseInt(el.dataset.target, 10) || 0;
    if (!target) return;
    let cur = 0;
    const step = Math.max(1, Math.ceil(target / 50));
    const t = setInterval(() => {
        cur = Math.min(cur + step, target);
        el.textContent = cur;
        if (cur >= target) clearInterval(t);
    }, 25);
});
</script>
@endsection
