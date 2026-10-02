@extends('layouts.admin')
@php $pageTitle = 'Statistiques'; @endphp
@section('title', 'Statistiques')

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
            Statistiques de la plateforme
        </h4>
        <p style="color:#64748b;font-size:.875rem;margin:0">Vue globale de l'activité BamaStages.</p>
    </div>
</div>

{{-- KPIs --}}
<div class="row g-3 mb-4">
    @foreach([
        ['Utilisateurs inscrits',   $kpis['users'],        '#1447e6','#eff6ff','bi-people-fill'],
        ['Offres de stage',         $kpis['offres'],       '#16a34a','#dcfce7','bi-briefcase-fill'],
        ['Candidatures reçues',     $kpis['candidatures'], '#f97316','#fff7ed','bi-send-fill'],
        ['Taux de recrutement',     $kpis['taux'].'%',     '#9333ea','#fdf4ff','bi-percent'],
    ] as $i => [$lbl,$val,$ic,$bg,$icon])
    <div class="col-6 col-xl-3" data-sp-animate data-delay="{{ ($i+1)*100 }}">
        <div class="sp-stat-card" style="color:{{ $ic }}">
            <div class="icon-wrap" style="background:{{ $bg }};color:{{ $ic }}">
                <i class="bi {{ $icon }}"></i>
            </div>
            <div>
                <div class="stat-num">{{ $val }}</div>
                <div class="stat-label">{{ $lbl }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Graphiques --}}
<div class="row g-4">
    <div class="col-lg-8" data-sp-animate>
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title"><i class="bi bi-people-fill me-2" style="color:#1447e6"></i>Inscriptions / mois</h6>
            </div>
            <div class="sp-card-body"><canvas id="chartU" height="120"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4" data-sp-animate data-delay="100">
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title"><i class="bi bi-briefcase-fill me-2" style="color:#16a34a"></i>Offres / mois</h6>
            </div>
            <div class="sp-card-body"><canvas id="chartO" height="220"></canvas></div>
        </div>
    </div>
    <div class="col-12" data-sp-animate>
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title"><i class="bi bi-send-fill me-2" style="color:#f97316"></i>Candidatures / mois</h6>
            </div>
            <div class="sp-card-body"><canvas id="chartC" height="80"></canvas></div>
        </div>
    </div>
</div>
@endsection

@section('page-scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const uL=@json($chartUsers['labels']),uD=@json($chartUsers['data']);
const oL=@json($chartOffres['labels']),oD=@json($chartOffres['data']);
const cL=@json($chartCandidatures['labels']),cD=@json($chartCandidatures['data']);
const gridC='rgba(0,0,0,.05)';
const ticks={color:'#94a3b8',font:{size:11}};

new Chart(document.getElementById('chartU'),{type:'line',data:{labels:uL,datasets:[{label:'Inscriptions',data:uD.length?uD:[0,0,0,0,0,0],borderColor:'#1447e6',backgroundColor:'rgba(20,71,230,.07)',borderWidth:2.5,pointRadius:4,fill:true,tension:.4}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:gridC},ticks},x:{grid:{display:false},ticks}}}});

new Chart(document.getElementById('chartO'),{type:'bar',data:{labels:oL,datasets:[{data:oD.length?oD:[0,0,0,0,0,0],backgroundColor:'rgba(22,163,74,.15)',borderColor:'#16a34a',borderWidth:2,borderRadius:7}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:gridC},ticks:{...ticks,stepSize:1}},x:{grid:{display:false},ticks}}}});

new Chart(document.getElementById('chartC'),{type:'bar',data:{labels:cL,datasets:[{data:cD.length?cD:[0,0,0,0,0,0],backgroundColor:'rgba(249,115,22,.14)',borderColor:'#f97316',borderWidth:2,borderRadius:7}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:gridC},ticks:{...ticks,stepSize:1}},x:{grid:{display:false},ticks}}}});
</script>
@endsection
