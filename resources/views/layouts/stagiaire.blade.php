<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="BamaStages – Espace Stagiaire">
    <title>@yield('title', 'Espace Stagiaire') — BamaStages</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <x-pwa-head />

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
    /* ════════════════════════════════════════
       DESIGN TOKENS — Espace Stagiaire
    ════════════════════════════════════════ */
    :root {
        --sp-primary:      #1447e6;
        --sp-primary-dk:   #0f35b3;
        --sp-primary-lt:   #eff6ff;
        --sp-green:        #16a34a;
        --sp-green-lt:     #dcfce7;
        --sp-amber:        #d97706;
        --sp-amber-lt:     #fef3c7;
        --sp-red:          #ef4444;
        --sp-red-lt:       #fee2e2;
        --sp-purple:       #9333ea;
        --sp-purple-lt:    #fdf4ff;
        --sp-bg:           #f4f7ff;
        --sp-surface:      #ffffff;
        --sp-border:       #e2e8f5;
        --sp-text:         #0f172a;
        --sp-text-mid:     #334155;
        --sp-text-soft:    #64748b;
        --sp-text-muted:   #94a3b8;
        --sp-radius:       14px;
        --sp-radius-lg:    20px;
        --sp-shadow:       0 4px 24px rgba(20,71,230,.07);
        --sp-shadow-hover: 0 12px 40px rgba(20,71,230,.13);
        --sp-transition:   all .25s cubic-bezier(.4,0,.2,1);
    }

    *, *::before, *::after { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
        font-family: 'Inter', sans-serif;
        color: var(--sp-text);
        background: var(--sp-bg);
        -webkit-font-smoothing: antialiased;
        overflow-x: hidden;
    }
    h1,h2,h3,h4,h5,h6 { font-family: 'Poppins', sans-serif; }
    a { text-decoration: none; }

    /* ── Layout principal ─────────────────── */
    .sp-wrapper {
        display: flex;
        min-height: 100vh;
    }
    .sp-main {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }
    .sp-content {
        flex: 1;
        padding: 2rem 1.75rem;
    }

    /* ── Cartes stat dashboard ────────────── */
    .sp-stat-card {
        background: #fff;
        border-radius: var(--sp-radius-lg);
        border: 1.5px solid var(--sp-border);
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1.25rem;
        transition: var(--sp-transition);
        position: relative;
        overflow: hidden;
    }
    .sp-stat-card:hover {
        box-shadow: var(--sp-shadow-hover);
        transform: translateY(-3px);
        border-color: var(--sp-primary);
    }
    .sp-stat-card .icon-wrap {
        width: 56px; height: 56px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }
    .sp-stat-card .stat-num {
        font-family: 'Poppins', sans-serif;
        font-size: 2rem;
        font-weight: 800;
        line-height: 1;
        color: var(--sp-text);
    }
    .sp-stat-card .stat-label {
        font-size: .82rem;
        color: var(--sp-text-soft);
        margin-top: .2rem;
    }
    .sp-stat-card::after {
        content: '';
        position: absolute;
        top: -30px; right: -20px;
        width: 90px; height: 90px;
        border-radius: 50%;
        opacity: .06;
        background: currentColor;
    }

    /* ── Carte générique ─────────────────── */
    .sp-card {
        background: #fff;
        border-radius: var(--sp-radius-lg);
        border: 1.5px solid var(--sp-border);
        box-shadow: var(--sp-shadow);
        transition: var(--sp-transition);
        overflow: hidden;
    }
    .sp-card:hover {
        box-shadow: var(--sp-shadow-hover);
        border-color: rgba(20,71,230,.3);
    }
    .sp-card-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--sp-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    .sp-card-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 1rem;
        color: var(--sp-text);
        margin: 0;
    }
    .sp-card-body { padding: 1.5rem; }

    /* ── Badges statut candidature ────────── */
    .badge-attente  { background: #fef3c7; color: #b45309; }
    .badge-acceptee { background: #dcfce7; color: #15803d; }
    .badge-rejetee  { background: #fee2e2; color: #dc2626; }
    .sp-status-badge {
        font-size: .72rem;
        font-weight: 700;
        padding: .28rem .8rem;
        border-radius: 99px;
        display: inline-flex;
        align-items: center;
        gap: .3rem;
    }

    /* ── Boutons ─────────────────────────── */
    .sp-btn {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        font-size: .875rem;
        font-weight: 600;
        border-radius: 10px;
        padding: .52rem 1.2rem;
        border: none;
        cursor: pointer;
        transition: var(--sp-transition);
        text-decoration: none;
    }
    .sp-btn-primary {
        background: var(--sp-primary);
        color: #fff;
        box-shadow: 0 4px 14px rgba(20,71,230,.25);
    }
    .sp-btn-primary:hover {
        background: var(--sp-primary-dk);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(20,71,230,.35);
    }
    .sp-btn-outline {
        background: transparent;
        color: var(--sp-primary);
        border: 1.5px solid var(--sp-primary);
    }
    .sp-btn-outline:hover {
        background: var(--sp-primary-lt);
        color: var(--sp-primary);
    }
    .sp-btn-ghost {
        background: var(--sp-bg);
        color: var(--sp-text-mid);
        border: 1.5px solid var(--sp-border);
    }
    .sp-btn-ghost:hover {
        background: #fff;
        border-color: var(--sp-primary);
        color: var(--sp-primary);
    }
    .sp-btn-danger {
        background: var(--sp-red-lt);
        color: var(--sp-red);
        border: 1.5px solid #fecaca;
    }
    .sp-btn-danger:hover {
        background: var(--sp-red);
        color: #fff;
    }
    .sp-btn-success {
        background: var(--sp-green);
        color: #fff;
    }
    .sp-btn-success:hover {
        background: #15803d;
        color: #fff;
    }
    .sp-btn-sm { padding: .35rem .85rem; font-size: .78rem; }

    /* ── Offre card (recherche) ───────────── */
    .offre-search-card {
        background: #fff;
        border: 1.5px solid var(--sp-border);
        border-radius: var(--sp-radius-lg);
        padding: 1.4rem;
        height: 100%;
        transition: var(--sp-transition);
        position: relative;
        display: flex;
        flex-direction: column;
    }
    .offre-search-card:hover {
        border-color: var(--sp-primary);
        box-shadow: var(--sp-shadow-hover);
        transform: translateY(-4px);
    }
    .offre-logo {
        width: 50px; height: 50px;
        border-radius: 13px;
        display: flex; align-items: center; justify-content: center;
        font-family: 'Poppins',sans-serif;
        font-weight: 800; font-size: 1.05rem;
        color: #fff;
        flex-shrink: 0;
    }
    .offre-tag {
        display: inline-flex; align-items: center; gap: .3rem;
        font-size: .7rem; font-weight: 600;
        padding: .22rem .7rem; border-radius: 99px;
    }

    /* ── Formulaire settings ─────────────── */
    .sp-form-control {
        border: 1.5px solid var(--sp-border);
        border-radius: 10px;
        padding: .6rem 1rem;
        font-size: .9rem;
        color: var(--sp-text);
        background: #fff;
        width: 100%;
        outline: none;
        transition: border-color .2s;
    }
    .sp-form-control:focus {
        border-color: var(--sp-primary);
        box-shadow: 0 0 0 3px rgba(20,71,230,.1);
    }
    .sp-form-label {
        font-size: .82rem;
        font-weight: 600;
        color: var(--sp-text-mid);
        margin-bottom: .4rem;
        display: block;
    }

    /* ── Toast flash ─────────────────────── */
    .sp-toast {
        position: fixed;
        bottom: 1.5rem; right: 1.5rem;
        z-index: 9999;
        background: #fff;
        border: 1.5px solid var(--sp-border);
        border-radius: 14px;
        padding: 1rem 1.25rem;
        box-shadow: 0 12px 40px rgba(0,0,0,.12);
        display: flex; align-items: center; gap: .85rem;
        min-width: 280px;
        animation: toastSlide .35s ease both;
    }
    @keyframes toastSlide {
        from { opacity:0; transform: translateY(16px); }
        to   { opacity:1; transform: translateY(0); }
    }
    .sp-toast-icon {
        width: 36px; height: 36px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem; flex-shrink: 0;
    }

    /* ── Animations d'entrée ─────────────── */
    [data-sp-animate] {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity .5s ease, transform .5s ease;
    }
    [data-sp-animate].visible {
        opacity: 1; transform: translateY(0);
    }
    [data-delay="100"] { transition-delay: .1s; }
    [data-delay="200"] { transition-delay: .2s; }
    [data-delay="300"] { transition-delay: .3s; }
    [data-delay="400"] { transition-delay: .4s; }

    /* ── Messages UI ─────────────────────── */
    .msg-conv-item {
        display: flex; align-items: center; gap: .85rem;
        padding: .85rem 1rem;
        border-radius: 12px;
        cursor: pointer;
        transition: background .2s;
        border-bottom: 1px solid #f1f5f9;
    }
    .msg-conv-item:hover, .msg-conv-item.active { background: var(--sp-primary-lt); }
    .msg-bubble {
        padding: .7rem 1rem;
        border-radius: 14px;
        font-size: .875rem;
        line-height: 1.55;
        max-width: 72%;
        word-break: break-word;
    }
    .msg-bubble-in  { background: #f1f5f9; color: var(--sp-text); border-bottom-left-radius: 4px; }
    .msg-bubble-out { background: var(--sp-primary); color: #fff; border-bottom-right-radius: 4px; }

    /* ── Responsive & Ultra-Responsive Smartphone Polish ── */
    @media (max-width: 991.98px) {
        .sp-content { padding: 1.05rem .85rem 5.5rem; }
        .sp-settings-tabs {
            display: flex !important;
            flex-direction: row !important;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            gap: .4rem;
            padding: .45rem !important;
            scrollbar-width: none;
        }
        .sp-settings-tabs::-webkit-scrollbar { display: none; }
        .sp-settings-tabs a {
            flex-shrink: 0;
            white-space: nowrap;
            margin-bottom: 0 !important;
            padding: .55rem .85rem !important;
            font-size: .82rem !important;
        }
        .sp-settings-tabs .bi-chevron-right { display: none; }
    }
    @media (max-width: 767.98px) {
        html, body { overflow-x: clip !important; -webkit-tap-highlight-color: transparent; }
        input:not([type="checkbox"]):not([type="radio"]), select, textarea { font-size: 16px !important; }
        .sp-content h4 { font-size: 1.2rem !important; }
        .sp-content .d-flex.align-items-center.justify-content-between { flex-wrap: wrap; row-gap: .75rem; }
        .sp-card { border-radius: 16px; }
        .sp-card-header { flex-wrap: wrap; padding: .9rem 1rem; gap: .6rem; }
        .sp-card-body { padding: 1rem; }
        .sp-stat-card {
            flex-direction: column;
            align-items: flex-start;
            padding: .95rem;
            gap: .55rem;
            border-radius: 16px;
            height: 100%;
        }
        .sp-stat-card .icon-wrap { width: 42px; height: 42px; font-size: 1.15rem; border-radius: 12px; }
        .sp-stat-card .stat-num { font-size: 1.55rem; }
        .sp-stat-card .stat-label { font-size: .76rem; line-height: 1.3; }
        .sp-btn { min-height: 42px; justify-content: center; }
        .sp-toast { left: .75rem; right: .75rem; bottom: 4.75rem; min-width: 0; }
        .msg-bubble { max-width: 86%; }
        .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .table-responsive th, .table-responsive td {
            padding-left: .8rem !important;
            padding-right: .8rem !important;
            font-size: .82rem;
        }
        .offre-search-card { padding: 1.1rem; border-radius: 16px; }
        .offre-grid-2 { --bs-gutter-x: .65rem; --bs-gutter-y: .65rem; }
        .offre-grid-2 .offre-search-card { padding: .75rem !important; border-radius: 14px !important; }
        .offre-grid-2 .offre-banner { height: 86px !important; margin-bottom: .65rem !important; border-radius: 10px !important; }
        .offre-grid-2 .offre-logo { width: 34px !important; height: 34px !important; border-radius: 9px !important; font-size: .78rem !important; }
        .offre-grid-2 .offre-title-clamp {
            font-size: .8rem !important;
            line-height: 1.25 !important;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .offre-grid-2 .offre-company-name { font-size: .7rem !important; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .offre-grid-2 .offre-desc-clamp {
            font-size: .72rem !important;
            line-height: 1.45 !important;
            margin-bottom: .55rem !important;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .offre-grid-2 .offre-new-badge { display: none !important; }
        .offre-grid-2 .offre-tags-row { display: none !important; }
        .offre-grid-2 .offre-footer-row { flex-direction: column !important; align-items: stretch !important; gap: .4rem !important; padding-top: .55rem !important; }
        .offre-grid-2 .offre-date-meta { display: none !important; }
        .offre-grid-2 .offre-actions-row {
            width: 100%;
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            gap: .35rem !important;
        }
        .offre-grid-2 .offre-actions-row .btn-sauvegarder {
            width: 34px !important;
            height: 34px !important;
            min-height: 34px !important;
            padding: 0 !important;
            flex: 0 0 34px !important;
        }
        .offre-grid-2 .offre-actions-row .btn-voir-offre {
            flex: 1 1 auto !important;
            height: 34px !important;
            min-height: 34px !important;
            padding: 0 .5rem !important;
            justify-content: center !important;
            font-size: .74rem !important;
        }
        .offre-grid-2 .offre-actions-row form {
            flex: 1 0 100% !important;
            width: 100% !important;
            display: flex !important;
            margin: 0 !important;
        }
        .offre-grid-2 .offre-actions-row form button {
            width: 100% !important;
            height: 36px !important;
            min-height: 36px !important;
            padding: 0 .6rem !important;
            justify-content: center !important;
            font-size: .76rem !important;
        }
        .sp-search-hero { padding: 1.35rem 1.1rem !important; border-radius: 16px !important; }
        .sp-search-form > div,
        .sp-search-form > button,
        .sp-search-form > a { width: 100% !important; min-width: 0 !important; justify-content: center; }
        .sp-cv-iframe { height: 360px !important; }
    }
    .bs-mobile-nav { display: none; }
    @media (max-width: 991.98px) {
        .bs-mobile-nav {
            display: grid; grid-template-columns: repeat(5, 1fr);
            position: fixed; bottom: 0; left: 0; right: 0; z-index: 1030;
            background: rgba(13, 27, 42, .96); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            border-top: 1px solid rgba(255,255,255,.08);
            padding: .35rem .25rem max(.35rem, env(safe-area-inset-bottom, 0px));
            box-shadow: 0 -8px 28px rgba(0,0,0,.22);
        }
        .bs-mobile-nav a, .bs-mobile-nav button {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 2px; padding: .35rem .2rem; border: none; background: none;
            color: #94a3b8; font-size: .64rem; font-weight: 700; text-decoration: none; cursor: pointer;
        }
        .bs-mobile-nav a i, .bs-mobile-nav button i { font-size: 1.15rem; line-height: 1; }
        .bs-mobile-nav a.active { color: #4ade80; }
    }

    /* ── Styles additionnels injectés par la vue ──────── */
    @yield('page-css')
    </style>
</head>
<body>

@if(session()->has('impersonator_id'))
<div style="background:#b91c1c;color:#fff;padding:.55rem 1rem;display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:.75rem;font-size:.82rem;font-weight:600;position:sticky;top:0;z-index:2000;box-shadow:0 4px 12px rgba(0,0,0,.2)">
    <span><i class="bi bi-person-bounding-box me-1"></i> Mode Impersonnation : connecté en tant que <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->role_user }})</span>
    <form method="POST" action="{{ route('impersonate.leave') }}" style="margin:0">
        @csrf
        <button type="submit" style="background:#fff;color:#b91c1c;border:none;border-radius:8px;padding:.3rem .85rem;font-size:.78rem;font-weight:700;cursor:pointer">
            <i class="bi bi-box-arrow-left me-1"></i> Revenir en Super Admin
        </button>
    </form>
</div>
@endif

<div class="sp-wrapper">

    {{-- ── Sidebar ──────────────────────────────────────── --}}
    <x-stagiaire.sidebar />

    {{-- ── Zone principale ─────────────────────────────── --}}
    <div class="sp-main">

        {{-- Topbar --}}
        <x-stagiaire.navbar :pageTitle="$pageTitle ?? 'Tableau de bord'" />

        {{-- Contenu --}}
        <main class="sp-content">
            @yield('content')
        </main>

    </div>
</div>

{{-- Mobile Bottom Nav (Stagiaire) --}}
@php $stagCur = Route::currentRouteName(); @endphp
<nav class="bs-mobile-nav" aria-label="Navigation stagiaire mobile">
    <a href="{{ route('stagiaire.dashboard') }}" class="{{ $stagCur === 'stagiaire.dashboard' ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i><span>Accueil</span>
    </a>
    <a href="{{ route('stagiaire.recherche') }}" class="{{ $stagCur === 'stagiaire.recherche' ? 'active' : '' }}">
        <i class="bi bi-search"></i><span>Stages</span>
    </a>
    <a href="{{ route('stagiaire.candidatures') }}" class="{{ $stagCur === 'stagiaire.candidatures' ? 'active' : '' }}">
        <i class="bi bi-send-fill"></i><span>Suivi</span>
    </a>
    <a href="{{ route('stagiaire.messages') }}" class="{{ $stagCur === 'stagiaire.messages' ? 'active' : '' }}">
        <i class="bi bi-chat-dots-fill"></i><span>Messages</span>
    </a>
    <button type="button" onclick="openSidebar()">
        <i class="bi bi-list"></i><span>Menu</span>
    </button>
</nav>

{{-- ── Toasts flash ──────────────────────────────────────── --}}
@if(session('success'))
<div class="sp-toast" id="flashToast">
    <div class="sp-toast-icon" style="background:#dcfce7;color:#16a34a">
        <i class="bi bi-check-circle-fill"></i>
    </div>
    <div>
        <div style="font-weight:700;font-size:.88rem;color:#0f172a">Succès</div>
        <div style="font-size:.82rem;color:#64748b">{{ session('success') }}</div>
    </div>
    <button onclick="document.getElementById('flashToast').remove()"
            style="margin-left:auto;background:none;border:none;color:#94a3b8;font-size:1rem;cursor:pointer">
        <i class="bi bi-x"></i>
    </button>
</div>
@endif

@if(session('error'))
<div class="sp-toast" id="flashToast">
    <div class="sp-toast-icon" style="background:#fee2e2;color:#ef4444">
        <i class="bi bi-exclamation-circle-fill"></i>
    </div>
    <div>
        <div style="font-weight:700;font-size:.88rem;color:#0f172a">Erreur</div>
        <div style="font-size:.82rem;color:#64748b">{{ session('error') }}</div>
    </div>
    <button onclick="document.getElementById('flashToast').remove()"
            style="margin-left:auto;background:none;border:none;color:#94a3b8;font-size:1rem;cursor:pointer">
        <i class="bi bi-x"></i>
    </button>
</div>
@endif

@if(session('info'))
<div class="sp-toast" id="flashToast">
    <div class="sp-toast-icon" style="background:#eff6ff;color:#1447e6">
        <i class="bi bi-info-circle-fill"></i>
    </div>
    <div>
        <div style="font-weight:700;font-size:.88rem;color:#0f172a">Information</div>
        <div style="font-size:.82rem;color:#64748b">{{ session('info') }}</div>
    </div>
    <button onclick="document.getElementById('flashToast').remove()"
            style="margin-left:auto;background:none;border:none;color:#94a3b8;font-size:1rem;cursor:pointer">
        <i class="bi bi-x"></i>
    </button>
</div>
@endif

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* ── Sidebar mobile ───────────────────────────────────────── */
function openSidebar() {
    const sb = document.getElementById('stagiaireSidebar');
    const ov = document.getElementById('sidebarOverlay');
    if (sb) sb.classList.add('show');
    if (ov) ov.classList.add('show');
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    const sb = document.getElementById('stagiaireSidebar');
    const ov = document.getElementById('sidebarOverlay');
    if (sb) sb.classList.remove('show');
    if (ov) ov.classList.remove('show');
    document.body.style.overflow = '';
}

/* ── Animations d'entrée ─────────────────────────────────── */
(function () {
    const els = document.querySelectorAll('[data-sp-animate]');
    if (!els.length) return;
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); }
        });
    }, { threshold: 0.1 });
    els.forEach(el => io.observe(el));
})();

/* ── Auto-dismiss toast après 5 s ────────────────────────── */
setTimeout(() => {
    const t = document.getElementById('flashToast');
    if (t) t.style.transition = 'opacity .4s';
    if (t) { t.style.opacity = '0'; setTimeout(() => t.remove(), 400); }
}, 5000);
</script>

@yield('page-scripts')
<x-pwa-install />
</body>
</html>
