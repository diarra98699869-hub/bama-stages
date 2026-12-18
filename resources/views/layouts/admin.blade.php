<!DOCTYPE html>
<html lang="fr" id="adm-html" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration') — BamaStages</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <x-pwa-head />

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700;800;900&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- Bootstrap 5 CSS (requis par les vues existantes) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    /* ═══════════════════════════════════════════════════════════
       DESIGN SYSTEM — BamaStages Admin  (Light + Dark)
    ═══════════════════════════════════════════════════════════ */

    /* ── Tokens Light ── */
    :root {
        /* Couleurs primaires */
        --a-red:        #e11d48;   /* rose-600 — accent admin */
        --a-red-dk:     #be123c;
        --a-red-lt:     #fff1f2;
        --a-blue:       #2563eb;
        --a-blue-lt:    #eff6ff;
        --a-green:      #16a34a;
        --a-green-lt:   #f0fdf4;
        --a-amber:      #d97706;
        --a-amber-lt:   #fffbeb;
        --a-purple:     #7c3aed;
        --a-purple-lt:  #f5f3ff;
        --a-cyan:       #0891b2;
        --a-cyan-lt:    #ecfeff;
        /* Surfaces */
        --a-bg:         #f8fafc;
        --a-surface:    #ffffff;
        --a-surface2:   #f1f5f9;
        --a-sidebar-bg: #0f172a;
        --a-sidebar2:   #1e293b;
        /* Texte */
        --a-text:       #0f172a;
        --a-text-mid:   #334155;
        --a-text-soft:  #64748b;
        --a-text-muted: #94a3b8;
        /* Bords */
        --a-border:     #e2e8f0;
        --a-border2:    #cbd5e1;
        /* Radius */
        --a-r-sm:   8px;
        --a-r:      12px;
        --a-r-lg:   16px;
        --a-r-xl:   20px;
        /* Shadows */
        --a-shadow-sm: 0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
        --a-shadow:    0 4px 16px rgba(0,0,0,.07);
        --a-shadow-lg: 0 12px 40px rgba(0,0,0,.10);
        --a-shadow-xl: 0 24px 64px rgba(0,0,0,.13);
        /* Transition */
        --a-ease: cubic-bezier(.4,0,.2,1);
        --a-t: all .2s var(--a-ease);
    }

    /* ── Tokens Dark ── */
    [data-theme="dark"] {
        --a-bg:         #0a0f1e;
        --a-surface:    #111827;
        --a-surface2:   #1f2937;
        --a-sidebar-bg: #060d18;
        --a-sidebar2:   #0f1a2e;
        --a-text:       #f1f5f9;
        --a-text-mid:   #cbd5e1;
        --a-text-soft:  #94a3b8;
        --a-text-muted: #475569;
        --a-border:     #1e293b;
        --a-border2:    #334155;
        --a-red-lt:     rgba(225,29,72,.15);
        --a-blue-lt:    rgba(37,99,235,.15);
        --a-green-lt:   rgba(22,163,74,.12);
        --a-amber-lt:   rgba(217,119,6,.12);
        --a-purple-lt:  rgba(124,58,237,.12);
        --a-cyan-lt:    rgba(8,145,178,.12);
        --a-shadow-sm: 0 1px 3px rgba(0,0,0,.3);
        --a-shadow:    0 4px 16px rgba(0,0,0,.35);
        --a-shadow-lg: 0 12px 40px rgba(0,0,0,.45);
    }

    /* ── Reset & Base ── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0 }
    html { scroll-behavior: smooth; font-size: 16px }
    body {
        font-family: 'Geist', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        color: var(--a-text);
        background: var(--a-bg);
        -webkit-font-smoothing: antialiased;
        overflow-x: hidden;
        line-height: 1.5;
    }
    a { text-decoration: none; color: inherit }
    button { font-family: inherit }

    /* ── Layout Shell ── */
    .adm-shell { display: flex; min-height: 100vh }
    .adm-body  { flex: 1; min-width: 0; display: flex; flex-direction: column }
    .adm-page  { flex: 1; padding: 1.75rem 2rem }
    @media(max-width:768px) { .adm-page { padding: 1rem } }

    /* ── KPI Cards ── */
    .kpi-card {
        background: var(--a-surface);
        border: 1px solid var(--a-border);
        border-radius: var(--a-r-lg);
        padding: 1.25rem 1.4rem;
        display: flex;
        flex-direction: column;
        gap: .65rem;
        position: relative;
        overflow: hidden;
        transition: var(--a-t);
        cursor: default;
    }
    .kpi-card::before {
        content: '';
        position: absolute;
        inset: 0;
        opacity: 0;
        transition: opacity .2s;
        pointer-events: none;
    }
    .kpi-card:hover {
        box-shadow: var(--a-shadow-lg);
        transform: translateY(-2px);
        border-color: transparent;
    }
    .kpi-card:hover::before { opacity: 1 }
    .kpi-icon {
        width: 42px; height: 42px;
        border-radius: var(--a-r);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .kpi-num {
        font-size: 1.85rem;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -.04em;
        color: var(--a-text);
    }
    .kpi-label {
        font-size: .78rem;
        font-weight: 500;
        color: var(--a-text-soft);
    }
    .kpi-trend {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        font-size: .72rem;
        font-weight: 600;
        padding: .15rem .5rem;
        border-radius: 99px;
    }
    .kpi-trend.up   { background: var(--a-green-lt); color: var(--a-green) }
    .kpi-trend.down { background: var(--a-red-lt);   color: var(--a-red)   }
    .kpi-trend.flat { background: var(--a-surface2);  color: var(--a-text-muted) }

    /* ── Glass Card ── */
    .adm-card {
        background: var(--a-surface);
        border: 1px solid var(--a-border);
        border-radius: var(--a-r-lg);
        box-shadow: var(--a-shadow-sm);
        overflow: hidden;
        transition: var(--a-t);
    }
    .adm-card:hover { box-shadow: var(--a-shadow) }
    .adm-card-header {
        padding: 1rem 1.4rem;
        border-bottom: 1px solid var(--a-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    .adm-card-title {
        font-weight: 700;
        font-size: .9rem;
        color: var(--a-text);
        display: flex;
        align-items: center;
        gap: .5rem;
    }
    .adm-card-body { padding: 1.25rem 1.4rem }

    /* ── Table ── */
    .adm-tbl { width: 100%; border-collapse: collapse }
    .adm-tbl th {
        font-size: .68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: var(--a-text-muted);
        padding: .65rem 1rem;
        background: var(--a-surface2);
        border-bottom: 1px solid var(--a-border);
        white-space: nowrap;
        text-align: left;
    }
    .adm-tbl td {
        padding: .8rem 1rem;
        font-size: .85rem;
        color: var(--a-text-mid);
        border-bottom: 1px solid var(--a-border);
        vertical-align: middle;
        transition: background .15s;
    }
    .adm-tbl tbody tr:last-child td { border-bottom: none }
    .adm-tbl tbody tr:hover td { background: var(--a-surface2) }

    /* ── Buttons ── */
    .adm-btn {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        font-family: inherit;
        font-size: .82rem;
        font-weight: 600;
        border-radius: var(--a-r);
        padding: .48rem 1rem;
        border: 1px solid transparent;
        cursor: pointer;
        transition: var(--a-t);
        white-space: nowrap;
        text-decoration: none;
        line-height: 1.4;
    }
    .adm-btn:focus-visible { outline: 2px solid var(--a-red); outline-offset: 2px }

    .adm-btn-primary {
        background: var(--a-red);
        color: #fff;
        border-color: var(--a-red);
        box-shadow: 0 2px 8px rgba(225,29,72,.3);
    }
    .adm-btn-primary:hover {
        background: var(--a-red-dk);
        box-shadow: 0 4px 16px rgba(225,29,72,.35);
        transform: translateY(-1px);
    }
    .adm-btn-secondary {
        background: var(--a-surface);
        color: var(--a-text-mid);
        border-color: var(--a-border2);
    }
    .adm-btn-secondary:hover {
        background: var(--a-surface2);
        border-color: var(--a-border2);
        color: var(--a-text);
    }
    .adm-btn-ghost {
        background: transparent;
        color: var(--a-text-soft);
        border-color: transparent;
    }
    .adm-btn-ghost:hover {
        background: var(--a-surface2);
        color: var(--a-text);
    }
    .adm-btn-icon {
        width: 32px; height: 32px; padding: 0;
        justify-content: center;
        border-radius: var(--a-r-sm);
    }
    .adm-btn-danger {
        background: var(--a-red-lt);
        color: var(--a-red);
        border-color: transparent;
    }
    .adm-btn-danger:hover { background: var(--a-red); color: #fff }
    .adm-btn-warning {
        background: var(--a-amber-lt);
        color: var(--a-amber);
        border-color: transparent;
    }
    .adm-btn-warning:hover { background: var(--a-amber); color: #fff }
    .adm-btn-success {
        background: var(--a-green-lt);
        color: var(--a-green);
        border-color: transparent;
    }
    .adm-btn-success:hover { background: var(--a-green); color: #fff }

    /* ── Badge ── */
    .adm-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: .68rem;
        font-weight: 700;
        padding: .18rem .6rem;
        border-radius: 99px;
    }
    .adm-badge-blue   { background: var(--a-blue-lt);   color: var(--a-blue) }
    .adm-badge-green  { background: var(--a-green-lt);  color: var(--a-green) }
    .adm-badge-amber  { background: var(--a-amber-lt);  color: var(--a-amber) }
    .adm-badge-red    { background: var(--a-red-lt);    color: var(--a-red) }
    .adm-badge-purple { background: var(--a-purple-lt); color: var(--a-purple) }
    .adm-badge-cyan   { background: var(--a-cyan-lt);   color: var(--a-cyan) }
    .adm-badge-muted  { background: var(--a-surface2);  color: var(--a-text-muted) }

    /* ── Input ── */
    .adm-input {
        width: 100%;
        background: var(--a-surface);
        border: 1px solid var(--a-border);
        border-radius: var(--a-r);
        padding: .55rem .9rem;
        font-family: inherit;
        font-size: .875rem;
        color: var(--a-text);
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }
    .adm-input:focus {
        border-color: var(--a-red);
        box-shadow: 0 0 0 3px rgba(225,29,72,.12);
    }
    .adm-input::placeholder { color: var(--a-text-muted) }
    .adm-label {
        font-size: .75rem;
        font-weight: 600;
        color: var(--a-text-soft);
        display: block;
        margin-bottom: .35rem;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    /* ── Avatar ── */
    .adm-avatar {
        width: 32px; height: 32px;
        border-radius: 50%;
        font-size: .72rem;
        font-weight: 700;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        color: #fff;
    }

    /* ── Toast ── */
    .adm-toast {
        position: fixed;
        bottom: 1.5rem; right: 1.5rem;
        z-index: 9999;
        background: var(--a-surface);
        border: 1px solid var(--a-border);
        border-radius: var(--a-r-lg);
        padding: .85rem 1.1rem;
        box-shadow: var(--a-shadow-xl);
        display: flex; align-items: center; gap: .75rem;
        min-width: 280px; max-width: 380px;
        animation: toastIn .3s var(--a-ease) both;
    }
    @keyframes toastIn {
        from { opacity: 0; transform: translateY(12px) scale(.97) }
        to   { opacity: 1; transform: translateY(0)    scale(1)   }
    }
    .adm-toast-icon {
        width: 32px; height: 32px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: .9rem; flex-shrink: 0;
    }

    /* ── Progress ── */
    .adm-progress {
        height: 5px;
        background: var(--a-surface2);
        border-radius: 99px;
        overflow: hidden;
    }
    .adm-progress-bar {
        height: 100%;
        border-radius: 99px;
        transition: width .8s var(--a-ease);
    }

    /* ── Skeleton ── */
    .skeleton {
        background: linear-gradient(90deg, var(--a-surface2) 25%, var(--a-border) 50%, var(--a-surface2) 75%);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
        border-radius: var(--a-r-sm);
    }
    @keyframes shimmer { from { background-position: 200% } to { background-position: -200% } }

    /* ── Timeline ── */
    .adm-timeline { display: flex; flex-direction: column; gap: 0 }
    .adm-tl-item {
        display: flex;
        gap: .85rem;
        padding: .85rem 1.4rem;
        border-bottom: 1px solid var(--a-border);
        transition: background .15s;
        position: relative;
    }
    .adm-tl-item:last-child { border-bottom: none }
    .adm-tl-item:hover { background: var(--a-surface2) }
    .adm-tl-dot {
        width: 32px; height: 32px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: .8rem; flex-shrink: 0;
    }

    /* ── Animations ── */
    [data-anim] {
        opacity: 0;
        transform: translateY(16px);
        transition: opacity .5s var(--a-ease), transform .5s var(--a-ease);
    }
    [data-anim].in { opacity: 1; transform: translateY(0) }
    [data-d1] { transition-delay: .05s }
    [data-d2] { transition-delay: .1s  }
    [data-d3] { transition-delay: .15s }
    [data-d4] { transition-delay: .2s  }
    [data-d5] { transition-delay: .25s }
    [data-d6] { transition-delay: .3s  }
    [data-d7] { transition-delay: .35s }
    [data-d8] { transition-delay: .4s  }

    /* ── Search input ── */
    .adm-search {
        position: relative;
    }
    .adm-search .adm-search-ico {
        position: absolute;
        left: .75rem; top: 50%;
        transform: translateY(-50%);
        color: var(--a-text-muted);
        font-size: .85rem;
        pointer-events: none;
    }
    .adm-search input {
        padding-left: 2.2rem !important;
    }

    /* ── Responsive helpers & Ultra-Responsive Smartphone Polish ── */
    @media(max-width:1023px) {
        .hide-md { display: none !important }
        .adm-page { padding: 1rem .85rem 5.5rem !important }
    }
    @media(max-width:767px) {
        .hide-sm { display: none !important }
        html, body { overflow-x: clip !important; -webkit-tap-highlight-color: transparent }
        input:not([type="checkbox"]):not([type="radio"]), select, textarea { font-size: 16px !important }
        .adm-card-header, .sp-card-header { flex-wrap: wrap; padding: .85rem 1rem; gap: .6rem }
        .adm-card-body, .sp-card-body { padding: 1rem }
        .kpi-card, .sp-stat-card { padding: 1rem; gap: .85rem }
        .kpi-num, .sp-stat-card .stat-num { font-size: 1.45rem }
        .adm-tbl, .adm-table { display: block; width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch }
        .adm-toast { left: .75rem; right: .75rem; bottom: 4.75rem; min-width: 0; max-width: none }
        .adm-btn, .sp-btn { min-height: 40px }
    }
    .bs-mobile-nav {
        display: none;
    }
    @media(max-width:1023px) {
        .bs-mobile-nav {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            position: fixed;
            bottom: 0; left: 0; right: 0;
            z-index: 1030;
            background: rgba(15, 23, 42, .96);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-top: 1px solid rgba(255,255,255,.08);
            padding: .35rem .25rem max(.35rem, env(safe-area-inset-bottom, 0px));
            box-shadow: 0 -8px 28px rgba(0,0,0,.22);
        }
        .bs-mobile-nav a, .bs-mobile-nav button {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 2px; padding: .35rem .2rem; border: none; background: none;
            color: #94a3b8; font-size: .64rem; font-weight: 700; text-decoration: none;
            cursor: pointer; border-radius: 10px; transition: color .15s;
        }
        .bs-mobile-nav a i, .bs-mobile-nav button i { font-size: 1.15rem; line-height: 1 }
        .bs-mobile-nav a.active { color: #f43f5e }
    }

    /* ── Dark mode scrollbar & Comprehensive Dark Mode Contrast Fixes ── */
    [data-theme="dark"] ::-webkit-scrollbar { width: 6px; height: 6px }
    [data-theme="dark"] ::-webkit-scrollbar-track { background: var(--a-sidebar-bg) }
    [data-theme="dark"] ::-webkit-scrollbar-thumb { background: #334155; border-radius: 99px }

    /* Fix hardcoded light-mode inline colors across ALL admin views in dark mode */
    [data-theme="dark"] .adm-page h1,
    [data-theme="dark"] .adm-page h2,
    [data-theme="dark"] .adm-page h3,
    [data-theme="dark"] .adm-page h4,
    [data-theme="dark"] .adm-page h5,
    [data-theme="dark"] .adm-page h6 {
        color: #f1f5f9 !important;
    }
    [data-theme="dark"] .adm-page [style*="color:#0f172a"],
    [data-theme="dark"] .adm-page [style*="color: #0f172a"],
    [data-theme="dark"] .adm-page [style*="color:#1e293b"],
    [data-theme="dark"] .adm-page [style*="color: #1e293b"],
    [data-theme="dark"] .adm-page [style*="color:#334155"],
    [data-theme="dark"] .adm-page [style*="color: #334155"] {
        color: #f1f5f9 !important;
    }
    [data-theme="dark"] .adm-page [style*="color:#475569"],
    [data-theme="dark"] .adm-page [style*="color: #475569"],
    [data-theme="dark"] .adm-page [style*="color:#64748b"],
    [data-theme="dark"] .adm-page [style*="color: #64748b"] {
        color: #94a3b8 !important;
    }
    [data-theme="dark"] .adm-page [style*="background:#fff"],
    [data-theme="dark"] .adm-page [style*="background: #fff"],
    [data-theme="dark"] .adm-page [style*="background:#ffffff"],
    [data-theme="dark"] .adm-page [style*="background: #ffffff"],
    [data-theme="dark"] .adm-page [style*="background:#f8fafc"],
    [data-theme="dark"] .adm-page [style*="background: #f8fafc"],
    [data-theme="dark"] .adm-page [style*="background:#f1f5f9"],
    [data-theme="dark"] .adm-page [style*="background: #f1f5f9"] {
        background: var(--a-surface2) !important;
        color: #e2e8f0 !important;
        border-color: var(--a-border2) !important;
    }
    [data-theme="dark"] .adm-page [style*="border-bottom:1px solid #f1f5f9"],
    [data-theme="dark"] .adm-page [style*="border-bottom: 1px solid #f1f5f9"],
    [data-theme="dark"] .adm-page [style*="border-top:1px solid #f1f5f9"],
    [data-theme="dark"] .adm-page [style*="border:1px solid #e2e8f5"],
    [data-theme="dark"] .adm-page [style*="border: 1px solid #e2e8f5"],
    [data-theme="dark"] .adm-page [style*="border:1px solid #e2e8f0"],
    [data-theme="dark"] .adm-page [style*="border-color:#e2e8f5"] {
        border-color: var(--a-border) !important;
    }
    [data-theme="dark"] .adm-page .table {
        --bs-table-bg: transparent;
        --bs-table-color: #cbd5e1;
        --bs-table-border-color: #1e293b;
        --bs-table-hover-bg: rgba(255,255,255,.03);
        color: #cbd5e1 !important;
    }
    [data-theme="dark"] .adm-page .page-link {
        background: var(--a-surface2);
        border-color: var(--a-border2);
        color: #e2e8f0;
    }
    [data-theme="dark"] .adm-page .page-item.active .page-link {
        background: var(--a-red);
        border-color: var(--a-red);
        color: #fff;
    }
    [data-theme="dark"] .adm-page .page-item.disabled .page-link {
        background: var(--a-surface);
        color: #475569;
    }
    [data-theme="dark"] .adm-page .form-control,
    [data-theme="dark"] .adm-page .form-select,
    [data-theme="dark"] .adm-page select option {
        background-color: var(--a-surface2) !important;
        border-color: var(--a-border2) !important;
        color: #f1f5f9 !important;
    }
    [data-theme="dark"] .modal-content,
    [data-theme="dark"] .dropdown-menu {
        background: var(--a-surface) !important;
        border-color: var(--a-border2) !important;
        color: #f1f5f9 !important;
    }
    [data-theme="dark"] .dropdown-item {
        color: #cbd5e1 !important;
    }
    [data-theme="dark"] .dropdown-item:hover {
        background: var(--a-surface2) !important;
        color: #fff !important;
    }

    /* ════════════════════════════════════════════════════════════
       COUCHE DE COMPATIBILITÉ — Alias des anciennes classes SP
       vers le nouveau système de design tokens --a-*
       Permet aux vues existantes de fonctionner sans modification
    ════════════════════════════════════════════════════════════ */

    /* Variables SP rétrocompatibles */
    :root {
        --sp-primary:       var(--a-blue);
        --sp-primary-dk:    #1d4ed8;
        --sp-primary-lt:    var(--a-blue-lt);
        --sp-green:         var(--a-green);
        --sp-green-lt:      var(--a-green-lt);
        --sp-amber:         var(--a-amber);
        --sp-amber-lt:      var(--a-amber-lt);
        --sp-red:           var(--a-red);
        --sp-red-lt:        var(--a-red-lt);
        --sp-purple:        var(--a-purple);
        --sp-purple-lt:     var(--a-purple-lt);
        --sp-bg:            var(--a-bg);
        --sp-surface:       var(--a-surface);
        --sp-border:        var(--a-border);
        --sp-text:          var(--a-text);
        --sp-text-mid:      var(--a-text-mid);
        --sp-text-soft:     var(--a-text-soft);
        --sp-text-muted:    var(--a-text-muted);
        --sp-radius:        var(--a-r);
        --sp-radius-lg:     var(--a-r-lg);
        --sp-shadow:        var(--a-shadow);
        --sp-shadow-hover:  var(--a-shadow-lg);
        --sp-transition:    var(--a-t);
        --admin-accent:     var(--a-red);
        --admin-accent-lt:  var(--a-red-lt);
    }

    /* ── Cartes sp-card ── */
    .sp-card {
        background: var(--a-surface);
        border: 1px solid var(--a-border);
        border-radius: var(--a-r-lg);
        box-shadow: var(--a-shadow-sm);
        overflow: hidden;
        transition: var(--a-t);
    }
    .sp-card:hover { box-shadow: var(--a-shadow) }
    .sp-card-header {
        padding: 1rem 1.4rem;
        border-bottom: 1px solid var(--a-border);
        display: flex; align-items: center;
        justify-content: space-between; gap: 1rem;
    }
    .sp-card-title {
        font-weight: 700; font-size: .9rem;
        color: var(--a-text); margin: 0;
        display: flex; align-items: center; gap: .5rem;
    }
    .sp-card-body { padding: 1.25rem 1.4rem }

    /* ── Stat cards ── */
    .sp-stat-card {
        background: var(--a-surface);
        border: 1px solid var(--a-border);
        border-radius: var(--a-r-lg);
        padding: 1.25rem 1.4rem;
        display: flex; align-items: center; gap: 1.1rem;
        transition: var(--a-t); position: relative; overflow: hidden;
    }
    .sp-stat-card:hover {
        box-shadow: var(--a-shadow-lg);
        transform: translateY(-2px);
        border-color: transparent;
    }
    .sp-stat-card .icon-wrap {
        width: 48px; height: 48px;
        border-radius: var(--a-r);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem; flex-shrink: 0;
    }
    .sp-stat-card .stat-num {
        font-size: 1.75rem; font-weight: 800; line-height: 1;
        letter-spacing: -.03em; color: var(--a-text);
    }
    .sp-stat-card .stat-label {
        font-size: .78rem; color: var(--a-text-soft); margin-top: .2rem;
    }
    .sp-stat-card::after {
        content: ''; position: absolute;
        top: -25px; right: -15px;
        width: 75px; height: 75px;
        border-radius: 50%; opacity: .06;
        background: currentColor; pointer-events: none;
    }

    /* ── Boutons sp-btn ── */
    .sp-btn,
    a.sp-btn,
    button.sp-btn {
        display: inline-flex !important;
        align-items: center !important;
        gap: .4rem !important;
        font-family: inherit !important;
        font-size: .82rem !important;
        font-weight: 600 !important;
        border-radius: var(--a-r) !important;
        padding: .48rem 1rem !important;
        border: 1px solid transparent !important;
        cursor: pointer !important;
        transition: var(--a-t) !important;
        white-space: nowrap !important;
        text-decoration: none !important;
        line-height: 1.4 !important;
        box-shadow: none;
        vertical-align: middle;
    }
    .sp-btn:focus-visible { outline: 2px solid var(--a-red); outline-offset: 2px }
    .sp-btn-primary,
    a.sp-btn-primary,
    button.sp-btn-primary {
        background: var(--a-blue) !important;
        color: #fff !important;
        border-color: var(--a-blue) !important;
        box-shadow: 0 2px 8px rgba(37,99,235,.25) !important;
    }
    .sp-btn-primary:hover,
    a.sp-btn-primary:hover,
    button.sp-btn-primary:hover {
        background: #1d4ed8 !important;
        color: #fff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(37,99,235,.35) !important;
    }
    .sp-btn-red,
    a.sp-btn-red,
    button.sp-btn-red {
        background: var(--a-red) !important;
        color: #fff !important;
        border-color: var(--a-red) !important;
        box-shadow: 0 2px 8px rgba(225,29,72,.25) !important;
    }
    .sp-btn-red:hover,
    a.sp-btn-red:hover,
    button.sp-btn-red:hover {
        background: var(--a-red-dk) !important;
        color: #fff !important;
        transform: translateY(-1px);
    }
    .sp-btn-ghost,
    a.sp-btn-ghost,
    button.sp-btn-ghost {
        background: var(--a-surface2) !important;
        color: var(--a-text-mid) !important;
        border-color: var(--a-border) !important;
    }
    .sp-btn-ghost:hover,
    a.sp-btn-ghost:hover,
    button.sp-btn-ghost:hover {
        background: var(--a-surface) !important;
        border-color: var(--a-blue) !important;
        color: var(--a-blue) !important;
    }
    .sp-btn-danger,
    button.sp-btn-danger {
        background: var(--a-red-lt) !important;
        color: var(--a-red) !important;
        border-color: transparent !important;
    }
    .sp-btn-danger:hover,
    button.sp-btn-danger:hover { background: var(--a-red) !important; color: #fff !important }
    .sp-btn-success,
    button.sp-btn-success {
        background: var(--a-green) !important;
        color: #fff !important;
    }
    .sp-btn-success:hover { background: #15803d !important; color: #fff !important }
    .sp-btn-amber,
    button.sp-btn-amber {
        background: var(--a-amber-lt) !important;
        color: var(--a-amber) !important;
    }
    .sp-btn-amber:hover { background: var(--a-amber) !important; color: #fff !important }
    .sp-btn-sm { padding: .32rem .8rem !important; font-size: .75rem !important }

    /* ── Badges statut ── */
    .badge-attente  { background: var(--a-amber-lt); color: var(--a-amber) }
    .badge-acceptee { background: var(--a-green-lt); color: var(--a-green) }
    .badge-rejetee  { background: var(--a-red-lt);   color: var(--a-red)   }
    .sp-status-badge {
        font-size: .68rem; font-weight: 700;
        padding: .22rem .7rem; border-radius: 99px;
        display: inline-flex; align-items: center; gap: .3rem;
    }

    /* ── Formulaires sp- ── */
    .sp-form-control,
    input.sp-form-control,
    select.sp-form-control,
    textarea.sp-form-control {
        width: 100% !important;
        background: var(--a-surface) !important;
        border: 1px solid var(--a-border) !important;
        border-radius: var(--a-r) !important;
        padding: .55rem .9rem !important;
        font-family: inherit !important;
        font-size: .875rem !important;
        color: var(--a-text) !important;
        outline: none !important;
        transition: border-color .2s, box-shadow .2s !important;
        box-shadow: none !important;
        appearance: auto;
    }
    .sp-form-control:focus,
    input.sp-form-control:focus,
    select.sp-form-control:focus,
    textarea.sp-form-control:focus {
        border-color: var(--a-red) !important;
        box-shadow: 0 0 0 3px rgba(225,29,72,.1) !important;
        outline: none !important;
        background: var(--a-surface) !important;
    }
    .sp-form-control::placeholder { color: var(--a-text-muted) !important }
    .sp-form-label {
        font-size: .72rem; font-weight: 700;
        color: var(--a-text-soft); display: block;
        margin-bottom: .35rem; text-transform: uppercase; letter-spacing: .05em;
    }

    /* ── Table adm-table (ancienne classe) ── */
    .adm-table { width: 100%; border-collapse: collapse }
    .adm-table th {
        font-size: .68rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: .08em;
        color: var(--a-text-muted); padding: .65rem 1rem;
        background: var(--a-surface2);
        border-bottom: 1px solid var(--a-border);
        white-space: nowrap; text-align: left;
    }
    .adm-table td {
        padding: .8rem 1rem; font-size: .85rem;
        color: var(--a-text-mid);
        border-bottom: 1px solid var(--a-border);
        vertical-align: middle; transition: background .15s;
    }
    .adm-table tr:last-child td { border-bottom: none }
    .adm-table tbody tr:hover td { background: var(--a-surface2) }

    /* ── Avatar ── */
    .u-avatar {
        width: 32px; height: 32px; border-radius: 50%;
        background: linear-gradient(135deg, var(--a-blue), #60a5fa);
        color: #fff; font-weight: 700; font-size: .72rem;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    /* ── Ancien système d'animation ── */
    [data-sp-animate] {
        opacity: 0; transform: translateY(16px);
        transition: opacity .5s var(--a-ease), transform .5s var(--a-ease);
    }
    [data-sp-animate].visible { opacity: 1; transform: translateY(0) }
    [data-delay="100"] { transition-delay: .1s }
    [data-delay="200"] { transition-delay: .2s }
    [data-delay="300"] { transition-delay: .3s }
    [data-delay="400"] { transition-delay: .4s }

    /* ── Surcharges Bootstrap spécifiques aux formulaires admin ── */
    /* Empêcher Bootstrap de styler nos inputs/selects/textareas */
    .adm-page input:not([class*="form-"]),
    .adm-page select:not([class*="form-"]),
    .adm-page textarea:not([class*="form-"]),
    .sp-form-control {
        -webkit-appearance: auto;
        appearance: auto;
    }
    /* select custom : garder la flèche native du navigateur */
    select.sp-form-control {
        background-image: none !important;
        padding-right: .9rem !important;
    }
    /* Reset des marges Bootstrap sur les formulaires imbriqués dans nos cartes */
    .sp-card-body .row > * { padding-top: 0 }
    /* Assurer que les labels Poppins s'appliquent */
    .adm-page h4, .adm-page h5, .adm-page h6 {
        font-family: 'Geist', 'Poppins', sans-serif;
    }

    /* ── adm-search-wrap (ancienne classe) ── */
    .adm-search-wrap { position: relative }
    .adm-search-wrap .adm-search-icon {
        position: absolute; left: .85rem; top: 50%;
        transform: translateY(-50%);
        color: var(--a-text-muted); font-size: .85rem;
        pointer-events: none;
    }

    @yield('page-css')
    </style>

    @yield('head')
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
<div class="adm-shell">

    {{-- ═══ SIDEBAR ═════════════════════════════════════════ --}}
    <x-admin.sidebar />

    {{-- ═══ MAIN ═════════════════════════════════════════════ --}}
    <div class="adm-body">
        <x-admin.navbar :pageTitle="$pageTitle ?? 'Administration'" />
        <main class="adm-page">
            @yield('content')
        </main>
    </div>

</div>

{{-- ═══ MOBILE BOTTOM NAV (ADMIN) ════════════════════════════ --}}
@php $admCur = Route::currentRouteName(); @endphp
<nav class="bs-mobile-nav" aria-label="Navigation admin mobile">
    <a href="{{ route('admin.dashboard') }}" class="{{ $admCur === 'admin.dashboard' ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i><span>Accueil</span>
    </a>
    <a href="{{ route('admin.utilisateurs') }}" class="{{ str_starts_with($admCur ?? '', 'admin.utilisateurs') ? 'active' : '' }}">
        <i class="bi bi-people-fill"></i><span>Comptes</span>
    </a>
    <a href="{{ route('admin.offres') }}" class="{{ $admCur === 'admin.offres' ? 'active' : '' }}">
        <i class="bi bi-briefcase-fill"></i><span>Offres</span>
    </a>
    <a href="{{ route('admin.candidatures') }}" class="{{ $admCur === 'admin.candidatures' ? 'active' : '' }}">
        <i class="bi bi-send-fill"></i><span>Suivi</span>
    </a>
    <button type="button" onclick="openAdminSidebar()">
        <i class="bi bi-list"></i><span>Menu</span>
    </button>
</nav>

{{-- ═══ TOASTS ════════════════════════════════════════════════ --}}
@php
$toasts = [
    'success' => ['var(--a-green-lt)','var(--a-green)','bi-check-circle-fill','Succès'],
    'error'   => ['var(--a-red-lt)',  'var(--a-red)',  'bi-exclamation-circle-fill','Erreur'],
    'info'    => ['var(--a-blue-lt)', 'var(--a-blue)', 'bi-info-circle-fill','Info'],
];
@endphp

@foreach($toasts as $type => [$bg,$ic,$icon,$title])
@if(session($type))
<div class="adm-toast" id="adm-toast" role="alert" aria-live="polite">
    <div class="adm-toast-icon" style="background:{{ $bg }};color:{{ $ic }}">
        <i class="bi {{ $icon }}"></i>
    </div>
    <div style="flex:1;min-width:0">
        <div style="font-weight:700;font-size:.82rem;color:var(--a-text)">{{ $title }}</div>
        <div style="font-size:.78rem;color:var(--a-text-soft);margin-top:2px">{{ session($type) }}</div>
    </div>
    <button onclick="document.getElementById('adm-toast')?.remove()"
            style="background:none;border:none;color:var(--a-text-muted);
                   cursor:pointer;font-size:.9rem;flex-shrink:0;padding:2px">
        <i class="bi bi-x"></i>
    </button>
</div>
@endif
@endforeach

{{-- ═══ SCRIPTS ════════════════════════════════════════════════ --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* ── Sidebar mobile ───────────────────── */
function openAdminSidebar() {
    document.getElementById('adm-sidebar')?.classList.add('open');
    document.getElementById('adm-overlay')?.classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeAdminSidebar() {
    document.getElementById('adm-sidebar')?.classList.remove('open');
    document.getElementById('adm-overlay')?.classList.remove('open');
    document.body.style.overflow = '';
}

/* ── Dark mode toggle ─────────────────── */
function toggleDark() {
    const html  = document.getElementById('adm-html');
    const isDark = html.dataset.theme === 'dark';
    html.dataset.theme = isDark ? 'light' : 'dark';
    localStorage.setItem('adm-theme', html.dataset.theme);
}
(function(){
    const saved = localStorage.getItem('adm-theme');
    if (saved) document.getElementById('adm-html').dataset.theme = saved;
})();

/* ── IntersectionObserver animations ─── */
(function () {
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target) }
        });
    }, { threshold: 0.08 });
    // Nouveau système data-anim
    document.querySelectorAll('[data-anim]').forEach(el => io.observe(el));
    // Ancien système data-sp-animate (rétrocompatibilité)
    const io2 = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) { e.target.classList.add('visible'); io2.unobserve(e.target) }
        });
    }, { threshold: 0.08 });
    document.querySelectorAll('[data-sp-animate]').forEach(el => io2.observe(el));
})();

/* ── Auto-dismiss toast ───────────────── */
setTimeout(() => {
    const t = document.getElementById('adm-toast');
    if (t) {
        t.style.transition = 'opacity .4s, transform .4s';
        t.style.opacity = '0';
        t.style.transform = 'translateY(8px)';
        setTimeout(() => t.remove(), 400);
    }
}, 5000);
</script>

@yield('page-scripts')
<x-pwa-install />
</body>
</html>
