@extends('layouts.bootstrap')

@section('title', 'BamaStages – Trouvez votre stage idéal au Mali')

{{-- ════════════════════════════════════════════════════════════
     CSS SPÉCIFIQUE À LA PAGE D'ACCUEIL
════════════════════════════════════════════════════════════ --}}
@section('page-css')

/* ── HERO ──────────────────────────────────────────────────── */
#hero {
    min-height: 100vh;
    position: relative;
    display: flex;
    align-items: center;
    overflow: hidden;
    background: #060e24;
}

/* Image de fond avec parallax CSS */
#hero .hero-bg {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(160deg, rgba(6,14,36,.92) 0%, rgba(20,71,230,.55) 55%, rgba(6,14,36,.75) 100%),
        url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=1600&q=80&auto=format&fit=crop')
        center / cover no-repeat;
    transform: scale(1.06);
    animation: heroZoom 18s ease-in-out infinite alternate;
}
@keyframes heroZoom {
    from { transform: scale(1.06); }
    to   { transform: scale(1.0);  }
}

/* Grain texture overlay */
#hero .hero-grain {
    position: absolute;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.035'/%3E%3C/svg%3E");
    opacity: .4;
    pointer-events: none;
}

/* Orbes décoratifs */
#hero .orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: .18;
    pointer-events: none;
}
#hero .orb-1 { width: 500px; height: 500px; background: var(--primary); top: -100px; right: -80px; }
#hero .orb-2 { width: 350px; height: 350px; background: #16a34a;        bottom: -60px; left: -60px; }

/* Hero contenu */
#hero .hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.2);
    backdrop-filter: blur(8px);
    color: #fff;
    font-size: .78rem;
    font-weight: 700;
    letter-spacing: .09em;
    text-transform: uppercase;
    padding: .38rem 1rem;
    border-radius: 99px;
    margin-bottom: 1.4rem;
    animation: fadeDown .7s .2s both;
}
#hero .hero-title {
    font-family: 'Poppins', sans-serif;
    font-weight: 900;
    font-size: clamp(1.85rem, 6vw, 4rem);
    line-height: 1.12;
    color: #fff;
    margin-bottom: 1.25rem;
    animation: fadeDown .7s .35s both;
}
.hero-container {
    padding-top: 7rem;
    padding-bottom: 6rem;
}
.sb-input-row {
    display: flex;
    align-items: center;
    gap: .6rem;
    flex: 1;
    min-width: 0;
}
.hero-mobile-cta {
    display: none;
    gap: .65rem;
    margin-top: 1.25rem;
    animation: fadeDown .7s .85s both;
}
.hero-cta-primary {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: .4rem;
    height: 46px;
    border-radius: 12px;
    background: #ffffff;
    color: var(--primary);
    font-weight: 700;
    font-size: .88rem;
    box-shadow: 0 8px 20px rgba(0,0,0,.18);
    transition: transform .18s;
}
.hero-cta-secondary {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: .4rem;
    height: 46px;
    border-radius: 12px;
    background: rgba(255,255,255,.12);
    border: 1.5px solid rgba(255,255,255,.45);
    color: #ffffff;
    font-weight: 700;
    font-size: .88rem;
    backdrop-filter: blur(8px);
    transition: background .18s;
}
.hero-cta-secondary:hover { background: rgba(255,255,255,.22); color: #ffffff; }
.hero-cta-primary:hover { color: var(--primary-dark); transform: translateY(-1px); }

@media (max-width: 991.98px) {
    .hero-mobile-cta { display: flex; }
}
@media (max-width: 575.98px) {
    #hero { min-height: auto; }
    .hero-container { padding-top: 5.5rem; padding-bottom: 3rem; }
    #hero .hero-eyebrow { font-size: .7rem; padding: .32rem .85rem; margin-bottom: 1rem; }
    #hero .hero-title { font-size: 2.05rem; margin-bottom: .9rem; }
    #hero .hero-desc { font-size: .94rem; line-height: 1.65; margin-bottom: 1.35rem; }
    .search-bar-wrap {
        flex-direction: column;
        align-items: stretch;
        padding: .65rem;
        gap: .6rem;
        border-radius: 14px;
    }
    .search-bar-wrap .sb-input-row {
        background: #f8fafc;
        border: 1px solid #e2e8f5;
        border-radius: 10px;
        padding: .15rem .8rem;
        height: 46px;
    }
    .search-bar-wrap .sb-input {
        padding: .4rem 0;
        font-size: 16px;
        text-align: left;
    }
    .search-bar-wrap .sb-btn {
        width: 100%;
        justify-content: center;
        min-height: 46px;
        border-radius: 10px;
        font-size: .92rem;
    }
    .scroll-cue { display: none; }
}
#hero .hero-title .highlight {
    background: linear-gradient(90deg, #60a5fa, #34d399);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
#hero .hero-desc {
    color: rgba(255,255,255,.72);
    font-size: 1.08rem;
    line-height: 1.75;
    max-width: 520px;
    margin-bottom: 2rem;
    animation: fadeDown .7s .5s both;
}

/* Barre de recherche */
.search-bar-wrap {
    background: #fff;
    border-radius: 16px;
    padding: .5rem .5rem .5rem 1rem;
    display: flex;
    align-items: center;
    gap: .5rem;
    box-shadow: 0 20px 60px rgba(0,0,0,.25);
    animation: fadeDown .7s .65s both;
    max-width: 640px;
}
.search-bar-wrap .sb-input {
    border: none;
    outline: none;
    flex: 1;
    font-size: .95rem;
    font-weight: 500;
    color: var(--text-dark);
    background: transparent;
    min-width: 0;
}
.search-bar-wrap .sb-input::placeholder { color: #94a3b8; }
.search-bar-wrap .sb-divider {
    width: 1px;
    height: 24px;
    background: #e2e8f0;
    flex-shrink: 0;
}
.search-bar-wrap .sb-select {
    border: none;
    outline: none;
    font-size: .88rem;
    font-weight: 500;
    color: var(--text-soft);
    background: transparent;
    cursor: pointer;
    padding: 0 .5rem;
    min-width: 0;
    max-width: 130px;
}
.search-bar-wrap .sb-btn {
    background: var(--primary);
    color: #fff;
    border: none;
    border-radius: 12px;
    padding: .72rem 1.5rem;
    font-weight: 700;
    font-size: .9rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: .5rem;
    transition: background .2s, transform .2s;
    white-space: nowrap;
    flex-shrink: 0;
}
.search-bar-wrap .sb-btn:hover { background: var(--primary-dark); transform: scale(1.02); }

/* Tags populaires */
.hero-tags {
    display: flex;
    flex-wrap: wrap;
    gap: .5rem;
    margin-top: 1rem;
    animation: fadeDown .7s .8s both;
}
.hero-tag {
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.2);
    color: rgba(255,255,255,.85);
    font-size: .76rem;
    font-weight: 600;
    padding: .28rem .85rem;
    border-radius: 99px;
    cursor: pointer;
    transition: background .2s;
}
.hero-tag:hover { background: rgba(255,255,255,.22); }

/* Carte flottante droite (hero illustration) */
.hero-card-wrap {
    position: relative;
    animation: fadeLeft .8s .4s both;
}
@keyframes fadeLeft {
    from { opacity:0; transform: translateX(40px); }
    to   { opacity:1; transform: translateX(0); }
}
.hero-float-card {
    background: rgba(255,255,255,.1);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1.5px solid rgba(255,255,255,.2);
    border-radius: 24px;
    padding: 1.75rem;
    color: #fff;
}
.hero-float-card .job-logo {
    width: 56px; height: 56px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Poppins',sans-serif;
    font-weight: 800; font-size: 1.2rem;
    flex-shrink: 0;
}
.hero-micro-badge {
    position: absolute;
    border-radius: 14px;
    padding: .6rem 1.1rem;
    font-size: .82rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: .4rem;
    box-shadow: 0 8px 32px rgba(0,0,0,.2);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}
.badge-new { background: rgba(22,163,74,.9); color: #fff; top: -16px; right: 0; }
.badge-cand { background: rgba(255,255,255,.95); color: var(--text-dark); bottom: -16px; left: 0; }

/* Hero scroll cue */
.scroll-cue {
    position: absolute;
    bottom: 2rem;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: .4rem;
    color: rgba(255,255,255,.5);
    font-size: .72rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    animation: scrollBounce 2s 2s ease-in-out infinite;
}
@keyframes scrollBounce {
    0%,100% { transform: translateX(-50%) translateY(0); }
    50%      { transform: translateX(-50%) translateY(6px); }
}

/* ── SECTION : LOGOS CONFIANCE ──────────────────────────── */
#trust {
    background: var(--surface);
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    padding: 2rem 0;
}
.trust-label {
    font-size: .75rem;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--text-muted);
    white-space: nowrap;
}
.trust-logo {
    display: flex;
    align-items: center;
    gap: .5rem;
    color: var(--text-soft);
    font-weight: 700;
    font-size: .9rem;
    opacity: .65;
    transition: opacity .2s;
    white-space: nowrap;
}
.trust-logo:hover { opacity: 1; }

/* ── SECTION : STATS ─────────────────────────────────────── */
#stats { background: #fff; }
.stat-card {
    border-radius: 20px;
    padding: 2rem 1.5rem;
    text-align: center;
    border: 1.5px solid var(--border);
    transition: var(--transition);
    background: #fff;
}
.stat-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-4px); border-color: var(--primary); }
.stat-card .stat-icon {
    width: 60px; height: 60px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem;
    margin: 0 auto 1rem;
}
.stat-card .stat-num {
    font-family: 'Poppins', sans-serif;
    font-size: 2.6rem;
    font-weight: 900;
    line-height: 1;
    margin-bottom: .35rem;
    color: var(--text-dark);
}
.stat-card .stat-label { font-weight: 700; font-size: .95rem; color: var(--text-mid); }
.stat-card .stat-sub   { font-size: .78rem; color: var(--text-muted); margin-top: .2rem; }

/* ── SECTION : SERVICES ──────────────────────────────────── */
#services { background: var(--surface); }
.svc-card {
    background: #fff;
    border-radius: var(--radius-card);
    padding: 2rem;
    height: 100%;
    border: 1.5px solid var(--border);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}
.svc-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--primary), #60a5fa);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform .35s ease;
}
.svc-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-6px); border-color: transparent; }
.svc-card:hover::before { transform: scaleX(1); }
.svc-icon {
    width: 64px; height: 64px;
    border-radius: 18px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.75rem;
    margin-bottom: 1.25rem;
}

/* ── SECTION : COMMENT ÇA MARCHE ─────────────────────────── */
#how { background: #fff; }
.step-card {
    background: #fff;
    border: 1.5px solid var(--border);
    border-radius: 20px;
    padding: 1.85rem 1.5rem;
    height: 100%;
    position: relative;
    transition: var(--transition);
    box-shadow: var(--shadow-sm);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}
.step-card:hover {
    border-color: var(--primary);
    box-shadow: var(--shadow-lg);
    transform: translateY(-5px);
}
.step-icon-wrap {
    position: relative;
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.45rem;
    margin-bottom: 1.15rem;
    flex-shrink: 0;
}
.step-badge-num {
    position: absolute;
    top: -8px;
    right: -8px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    color: #fff;
    font-family: 'Poppins', sans-serif;
    font-weight: 800;
    font-size: .72rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #fff;
    box-shadow: 0 3px 8px rgba(15,23,42,.15);
}
.step-eyebrow {
    font-size: .68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    margin-bottom: .35rem;
}
.step-body h5 {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 1.08rem;
    color: var(--text-dark);
    margin-bottom: .5rem;
}
.step-body p {
    font-size: .88rem;
    color: var(--text-soft);
    line-height: 1.65;
    margin: 0;
}
@media (max-width: 767.98px) {
    .step-card {
        flex-direction: row;
        align-items: flex-start;
        text-align: left;
        gap: 1rem;
        padding: 1.15rem 1.1rem;
        border-radius: 16px;
    }
    .step-icon-wrap {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        font-size: 1.25rem;
        margin-bottom: 0;
        margin-top: 2px;
    }
    .step-body {
        flex: 1;
        min-width: 0;
    }
    .step-body h5 {
        font-size: .98rem;
        margin-bottom: .3rem;
    }
    .step-body p {
        font-size: .84rem;
        line-height: 1.55;
    }
}

/* ── SECTION : OFFRES ────────────────────────────────────── */
#offres { background: var(--surface); }
.offre-card {
    background: #fff;
    border-radius: var(--radius-card);
    border: 1.5px solid var(--border);
    padding: 1.5rem;
    height: 100%;
    transition: var(--transition);
    display: flex;
    flex-direction: column;
    position: relative;
    overflow: hidden;
}
.offre-card::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: var(--radius-card);
    border: 2px solid var(--primary);
    opacity: 0;
    transition: opacity .25s;
    pointer-events: none;
}
.offre-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-5px); }
.offre-card:hover::after { opacity: 1; }
.co-logo {
    width: 52px; height: 52px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Poppins',sans-serif;
    font-weight: 800; font-size: 1.1rem;
    color: #fff;
    flex-shrink: 0;
}
.offre-tag {
    display: inline-flex;
    align-items: center;
    gap: .3rem;
    font-size: .72rem;
    font-weight: 600;
    padding: .25rem .75rem;
    border-radius: 99px;
}
.btn-voir {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    font-size: .82rem;
    font-weight: 700;
    color: var(--primary);
    background: var(--primary-light);
    border: none;
    border-radius: 10px;
    padding: .45rem 1rem;
    transition: var(--transition);
    text-decoration: none;
}
.btn-voir:hover { background: var(--primary); color: #fff; }

/* ── SECTION : POURQUOI BAMASTAGES ───────────────────────── */
#why { background: #fff; }
.why-item {
    display: flex;
    align-items: flex-start;
    gap: 1.25rem;
    padding: 1.5rem;
    border-radius: 18px;
    border: 1.5px solid var(--border);
    transition: var(--transition);
    background: #fff;
}
.why-item:hover { border-color: var(--primary); box-shadow: var(--shadow-md); transform: translateX(4px); }
.why-icon {
    width: 52px; height: 52px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
}

/* ── SECTION : PARTENAIRES ───────────────────────────────── */
#partenaires { background: var(--surface); }
.partner-tile {
    background: #fff;
    border: 1.5px solid var(--border);
    border-radius: 18px;
    height: 88px;
    display: flex; align-items: center; justify-content: center;
    gap: .6rem;
    padding: 1rem 1.5rem;
    font-weight: 700;
    font-size: .9rem;
    color: var(--text-soft);
    transition: var(--transition);
    cursor: default;
}
.partner-tile:hover { border-color: var(--primary); box-shadow: var(--shadow-md); color: var(--text-dark); }

/* ── SECTION : TÉMOIGNAGES ───────────────────────────────── */
#temoignages { background: #fff; }
.testi-card {
    background: #fff;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-card);
    padding: 2rem;
    height: 100%;
    transition: var(--transition);
    position: relative;
}
.testi-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-4px); border-color: var(--primary); }
.testi-quote {
    font-size: 4rem;
    line-height: .8;
    color: var(--primary);
    opacity: .12;
    font-family: Georgia, serif;
    margin-bottom: -.5rem;
}
.testi-stars { color: #f59e0b; font-size: .9rem; }
.testi-avatar {
    width: 50px; height: 50px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Poppins',sans-serif;
    font-weight: 700; font-size: 1rem;
    color: #fff;
    flex-shrink: 0;
}
.verified-badge {
    display: inline-flex;
    align-items: center;
    gap: .3rem;
    background: #dcfce7;
    color: #16a34a;
    font-size: .7rem;
    font-weight: 700;
    padding: .2rem .6rem;
    border-radius: 99px;
}

/* ── SECTION : CTA FINAL ─────────────────────────────────── */
#cta {
    background: linear-gradient(135deg, #060e24 0%, #0f2c8a 45%, #1447e6 100%);
    position: relative;
    overflow: hidden;
}
#cta .cta-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(90px);
    pointer-events: none;
    opacity: .15;
}
#cta .cta-orb-1 { width: 400px; height: 400px; background: #60a5fa; top: -100px; right: -50px; }
#cta .cta-orb-2 { width: 300px; height: 300px; background: #34d399; bottom: -80px; left: 20px; }
#cta .cta-grid {
    position: absolute;
    inset: 0;
    background-image: linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
                      linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
    background-size: 40px 40px;
}

/* Animations globales */
@keyframes fadeDown {
    from { opacity:0; transform: translateY(-20px); }
    to   { opacity:1; transform: translateY(0); }
}
@keyframes countUp {
    from { opacity:0; transform: translateY(12px); }
    to   { opacity:1; transform: translateY(0); }
}

@endsection

@section('content')

{{-- ═══════════════════════════════════════════════════════════
  §1 — HERO : plein écran, image de fond, barre de recherche
════════════════════════════════════════════════════════════ --}}
<section id="hero">
    <div class="hero-bg"></div>
    <div class="hero-grain"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <div class="container position-relative hero-container">
        <div class="row align-items-center g-5">

            {{-- ── Texte + recherche ── --}}
            <div class="col-lg-6">
                <span class="hero-eyebrow">
                    <i class="bi bi-stars"></i>
                    Plateforme N°1 des stages au Mali
                </span>

                <h1 class="hero-title">
                    Trouve ton stage,<br>
                    <span class="highlight">construis ton avenir</span><br>
                    au Mali.
                </h1>

                <p class="hero-desc">
                    BamaStages met en relation étudiants talentueux et
                    entreprises de référence. Des milliers d'opportunités
                    t'attendent — gratuitement.
                </p>

                {{-- Barre de recherche --}}
                <div class="search-bar-wrap">
                    <div class="sb-input-row">
                        <i class="bi bi-search" style="color:#94a3b8;flex-shrink:0;font-size:1.05rem"></i>
                        <input class="sb-input" type="text" placeholder="Titre, compétence, secteur…">
                    </div>
                    <div class="sb-divider d-none d-sm-block"></div>
                    <select class="sb-select d-none d-sm-block" aria-label="Ville">
                        <option>Toutes les villes</option>
                        <option>Bamako</option>
                        <option>Sikasso</option>
                        <option>Mopti</option>
                        <option>Ségou</option>
                        <option>Kayes</option>
                    </select>
                    <button class="sb-btn" onclick="window.location='{{ route('login') }}'">
                        <i class="bi bi-search"></i>
                        <span>Rechercher</span>
                    </button>
                </div>

                {{-- Actions rapides Connexion / Inscription sur mobile --}}
                <div class="hero-mobile-cta">
                    <a href="{{ route('register') }}" class="hero-cta-primary">
                        <i class="bi bi-person-plus-fill"></i> S'inscrire
                    </a>
                    <a href="{{ route('login') }}" class="hero-cta-secondary">
                        <i class="bi bi-box-arrow-in-right"></i> Se connecter
                    </a>
                </div>

                {{-- Tags populaires --}}
                <div class="hero-tags">
                    <span style="color:rgba(255,255,255,.5);font-size:.76rem;font-weight:600;align-self:center">Populaire :</span>
                    @foreach(['Informatique','Finance','Marketing','RH','Génie civil','Santé'] as $tag)
                    <span class="hero-tag" onclick="window.location='{{ route('login') }}'">{{ $tag }}</span>
                    @endforeach
                </div>
            </div>

            {{-- ── Carte flottante ── --}}
            <div class="col-lg-6 d-none d-lg-flex justify-content-center">
                <div class="hero-card-wrap" style="width:100%;max-width:420px">

                    {{-- Carte principale --}}
                    <div class="hero-float-card">
                        {{-- Header offre --}}
                        <div class="d-flex align-items-center gap-3 mb-1">
                            <div class="job-logo" style="background:#f97316">OM</div>
                            <div>
                                <div style="font-weight:700;font-size:1rem;line-height:1.3">Développeur Web Full Stack</div>
                                <div style="color:rgba(255,255,255,.6);font-size:.82rem">Orange Mali &mdash; Bamako</div>
                            </div>
                            <span style="margin-left:auto;background:rgba(22,163,74,.25);color:#4ade80;font-size:.72rem;font-weight:700;padding:.22rem .7rem;border-radius:99px;white-space:nowrap">
                                Nouveau
                            </span>
                        </div>

                        <div style="height:1px;background:rgba(255,255,255,.1);margin:1rem 0"></div>

                        {{-- Tags --}}
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span style="background:rgba(255,255,255,.14);color:rgba(255,255,255,.85);font-size:.73rem;font-weight:600;padding:.25rem .8rem;border-radius:99px">6 mois</span>
                            <span style="background:rgba(96,165,250,.2);color:#93c5fd;font-size:.73rem;font-weight:600;padding:.25rem .8rem;border-radius:99px">Gratifié</span>
                            <span style="background:rgba(52,211,153,.15);color:#6ee7b7;font-size:.73rem;font-weight:600;padding:.25rem .8rem;border-radius:99px">Présentiel</span>
                            <span style="background:rgba(255,255,255,.08);color:rgba(255,255,255,.65);font-size:.73rem;font-weight:600;padding:.25rem .8rem;border-radius:99px">Bac+3</span>
                        </div>

                        {{-- Description courte --}}
                        <p style="color:rgba(255,255,255,.6);font-size:.82rem;line-height:1.65;margin-bottom:1.25rem">
                            Rejoignez notre équipe tech dynamique pour développer des
                            applications web modernes en React &amp; Laravel…
                        </p>

                        {{-- Footer carte --}}
                        <div class="d-flex align-items-center justify-content-between">
                            <div style="display:flex;align-items:center;gap:.4rem">
                                <div style="display:flex;margin-right:.2rem">
                                    @foreach(['#1447e6','#16a34a','#d97706'] as $c)
                                    <div style="width:24px;height:24px;border-radius:50%;background:{{ $c }};border:2px solid rgba(255,255,255,.2);margin-left:-6px;first:margin-left:0"></div>
                                    @endforeach
                                </div>
                                <span style="color:rgba(255,255,255,.55);font-size:.75rem">12 candidats</span>
                            </div>
                            <a href="{{ route('login') }}" style="background:#fff;color:var(--primary);font-weight:700;font-size:.82rem;padding:.4rem 1.1rem;border-radius:10px;text-decoration:none;transition:transform .2s"
                               onmouseover="this.style.transform='scale(1.04)'" onmouseout="this.style.transform='scale(1)'">
                                Postuler →
                            </a>
                        </div>
                    </div>

                    {{-- Mini badges flottants --}}
                    <div class="hero-micro-badge badge-new">
                        <i class="bi bi-lightning-fill"></i> Offre publiée il y a 2h
                    </div>
                    <div class="hero-micro-badge badge-cand">
                        <i class="bi bi-check2-circle" style="color:var(--green)"></i>
                        <span style="font-size:.78rem">47 stages pourvus ce mois</span>
                    </div>

                    {{-- 2e mini-carte : match score --}}
                    <div style="background:rgba(255,255,255,.08);backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,.15);border-radius:16px;padding:1rem 1.25rem;margin-top:2rem;display:flex;align-items:center;gap:1rem">
                        <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,#1447e6,#60a5fa);display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#fff;flex-shrink:0">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <div>
                            <div style="color:#fff;font-weight:700;font-size:.88rem">Profil complété à 85 %</div>
                            <div style="color:rgba(255,255,255,.5);font-size:.75rem">Ajoutez votre CV pour booster votre visibilité</div>
                        </div>
                        <div style="margin-left:auto;color:#4ade80;font-size:1.2rem"><i class="bi bi-arrow-right-circle-fill"></i></div>
                    </div>

                </div>
            </div>

        </div>{{-- /row --}}
    </div>

    {{-- Scroll cue --}}
    <div class="scroll-cue">
        <span>Découvrir</span>
        <i class="bi bi-chevron-down"></i>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════
  §2 — BANDEAU DE CONFIANCE (logos entreprises partenaires)
════════════════════════════════════════════════════════════ --}}
<div id="trust">
    <div class="container">
        <div class="d-flex align-items-center gap-4 flex-wrap justify-content-center justify-content-md-start">
            <span class="trust-label">Ils nous font confiance</span>
            <div style="width:1px;height:20px;background:var(--border)" class="d-none d-md-block"></div>
            @php
            $trustLogos = [
                ['images/partners/orange.jpg',   'Orange Mali'],
                ['images/partners/bramali.jpg',  'BRAMALI'],
                ['images/partners/sotelma.jpg',  'Sotelma'],
                ['images/partners/bms.png',      'BMS-SA'],
                ['images/partners/edm.jpg',      'EDM SA'],
                ['images/partners/afribone.png', 'Afribone'],
            ];
            @endphp
            @foreach($trustLogos as [$logoPath, $name])
            <div class="trust-logo" style="display:inline-flex;align-items:center;gap:.55rem">
                <div style="width:36px;height:36px;border-radius:9px;background:#fff;border:1px solid var(--border);padding:3px;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 2px 6px rgba(0,0,0,.04);overflow:hidden">
                    <img src="{{ asset($logoPath) }}" alt="{{ $name }}" loading="lazy" decoding="async" style="max-width:100%;max-height:100%;object-fit:contain">
                </div>
                <span>{{ $name }}</span>
            </div>
            @endforeach
            <span style="font-size:.8rem;color:var(--text-muted);margin-left:.5rem">+ 340 autres</span>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════
  §3 — STATISTIQUES (compteurs animés)
════════════════════════════════════════════════════════════ --}}
<section id="stats" class="py-5 py-lg-6">
    <div class="container">
        <div class="text-center mb-5" data-animate>
            <span class="section-eyebrow"><i class="bi bi-bar-chart-fill"></i> BamaStages en chiffres</span>
            <h2 class="section-title mb-2">L'impact de notre plateforme</h2>
            <p class="section-lead">Des connexions réelles qui transforment des carrières à travers tout le Mali.</p>
        </div>

        <div class="row g-4">
            @php
            $stats = [
                ['icon'=>'bi-people-fill',     'bg'=>'#eff6ff', 'ic'=>'#1447e6', 'num'=>1200, 'suf'=>'+', 'label'=>'Stagiaires inscrits',     'sub'=>'Étudiants & jeunes diplômés'],
                ['icon'=>'bi-building-fill',   'bg'=>'#dcfce7', 'ic'=>'#16a34a', 'num'=>350,  'suf'=>'+', 'label'=>'Entreprises partenaires', 'sub'=>'Actives sur la plateforme'],
                ['icon'=>'bi-briefcase-fill',  'bg'=>'#fef3c7', 'ic'=>'#d97706', 'num'=>580,  'suf'=>'+', 'label'=>'Offres actives',          'sub'=>'Mises à jour chaque semaine'],
                ['icon'=>'bi-trophy-fill',     'bg'=>'#fdf4ff', 'ic'=>'#9333ea', 'num'=>920,  'suf'=>'+', 'label'=>'Stages pourvus',          'sub'=>'Depuis notre lancement'],
            ];
            @endphp
            @foreach($stats as $i => $s)
            <div class="col-6 col-lg-3" data-animate data-delay="{{ ($i+1)*100 }}">
                <div class="stat-card">
                    <div class="stat-icon" style="background:{{ $s['bg'] }};color:{{ $s['ic'] }}">
                        <i class="bi {{ $s['icon'] }}"></i>
                    </div>
                    <div class="stat-num js-counter" data-target="{{ $s['num'] }}" data-suffix="{{ $s['suf'] }}">0</div>
                    <div class="stat-label">{{ $s['label'] }}</div>
                    <div class="stat-sub">{{ $s['sub'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
  §4 — SERVICES (4 cartes avec bordure animée)
════════════════════════════════════════════════════════════ --}}
<section id="services" class="py-5 py-lg-6">
    <div class="container">
        <div class="text-center mb-5" data-animate>
            <span class="section-eyebrow"><i class="bi bi-grid-fill"></i> Ce que nous offrons</span>
            <h2 class="section-title mb-2">Nos services</h2>
            <p class="section-lead">Tout ce dont vous avez besoin pour réussir votre stage ou votre recrutement, au même endroit.</p>
        </div>
        <div class="row g-4">
            @php
            $svcs = [
                ['icon'=>'bi-search',            'bg'=>'#eff6ff', 'ic'=>'#1447e6',
                 'title'=>'Recherche de stages',
                 'desc'=>"Explorez des centaines d'offres filtrées par secteur, ville et durée. Notre moteur intelligent trouve les opportunités faites pour vous.",
                 'tags'=>['Filtres avancés','Alertes email','Temps réel']],

                ['icon'=>'bi-building',          'bg'=>'#dcfce7', 'ic'=>'#16a34a',
                 'title'=>"Publication d'offres",
                 'desc'=>"Publiez vos offres en 3 minutes. Gérez les candidatures depuis un tableau de bord clair et communiquez directement avec les candidats.",
                 'tags'=>['Dashboard dédié','Multi-postes','Statistiques']],

                ['icon'=>'bi-people-fill',       'bg'=>'#fef3c7', 'ic'=>'#d97706',
                 'title'=>'Mise en relation',
                 'desc'=>"Notre algorithme de matching connecte les bons profils aux bonnes entreprises selon les compétences, le secteur et la localisation.",
                 'tags'=>['Matching IA','Messagerie','Profils vérifiés']],

                ['icon'=>'bi-mortarboard-fill',  'bg'=>'#fdf4ff', 'ic'=>'#9333ea',
                 'title'=>'Accompagnement',
                 'desc'=>"CV, lettre de motivation, préparation aux entretiens : accédez à nos guides gratuits et boostez vos chances de décrocher le stage idéal.",
                 'tags'=>['Guide CV','Conseils entretien','Ressources gratuites']],
            ];
            @endphp
            @foreach($svcs as $i => $s)
            <div class="col-sm-6 col-xl-3" data-animate data-delay="{{ ($i+1)*100 }}">
                <div class="svc-card">
                    <div class="svc-icon" style="background:{{ $s['bg'] }};color:{{ $s['ic'] }}">
                        <i class="bi {{ $s['icon'] }}"></i>
                    </div>
                    <h5 style="font-family:'Poppins',sans-serif;font-weight:700;margin-bottom:.65rem">{{ $s['title'] }}</h5>
                    <p style="font-size:.88rem;color:var(--text-soft);line-height:1.75;margin-bottom:1rem;flex:1">{{ $s['desc'] }}</p>
                    <div class="d-flex flex-wrap gap-1 mt-auto">
                        @foreach($s['tags'] as $tag)
                        <span class="tag-pill" style="background:{{ $s['bg'] }};color:{{ $s['ic'] }}">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════
  §5 — COMMENT ÇA MARCHE (3 étapes connectées)
════════════════════════════════════════════════════════════ --}}
<section id="how" class="py-5 py-lg-6">
    <div class="container">
        <div class="text-center mb-5" data-animate>
            <span class="section-eyebrow"><i class="bi bi-lightning-fill"></i> Simple &amp; rapide</span>
            <h2 class="section-title mb-2">Comment ça marche ?</h2>
            <p class="section-lead">Trois étapes simples pour décrocher votre stage ou recruter le bon talent.</p>
        </div>
        <div class="row g-4 justify-content-center">
            @php
            $steps = [
                ['num'=>'1','icon'=>'bi-person-plus-fill','c'=>'#1447e6','bg'=>'#eff6ff',
                 'title'=>'Créez votre profil',
                 'desc'=>"Inscrivez-vous gratuitement. Remplissez votre profil avec vos compétences, votre formation et vos disponibilités en moins de 2 minutes."],
                ['num'=>'2','icon'=>'bi-search','c'=>'#16a34a','bg'=>'#dcfce7',
                 'title'=>'Explorez &amp; postulez',
                 'desc'=>"Parcourez les offres avec nos filtres intelligents. Postulez en un clic et suivez l'avancement de vos candidatures en temps réel."],
                ['num'=>'3','icon'=>'bi-patch-check-fill','c'=>'#d97706','bg'=>'#fef3c7',
                 'title'=>'Démarrez votre stage',
                 'desc'=>"L'entreprise vous contacte directement. Finalisez votre convention et commencez votre stage. Félicitations !"],
            ];
            @endphp
            @foreach($steps as $i => $step)
            <div class="col-md-4" data-animate data-delay="{{ ($i+1)*120 }}">
                <div class="step-card">
                    <div class="step-icon-wrap" style="background:{{ $step['bg'] }};color:{{ $step['c'] }}">
                        <i class="bi {{ $step['icon'] }}"></i>
                        <span class="step-badge-num" style="background:{{ $step['c'] }}">{{ $step['num'] }}</span>
                    </div>
                    <div class="step-body">
                        <div class="step-eyebrow" style="color:{{ $step['c'] }}">Étape 0{{ $step['num'] }}</div>
                        <h5>{!! $step['title'] !!}</h5>
                        <p>{{ $step['desc'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
  §6 — OFFRES DE STAGE RÉCENTES
════════════════════════════════════════════════════════════ --}}
<section id="offres" class="py-5 py-lg-6">
    <div class="container">
        {{-- Header section --}}
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-end justify-content-between gap-3 mb-5" data-animate>
            <div>
                <span class="section-eyebrow"><i class="bi bi-briefcase-fill"></i> Opportunités récentes</span>
                <h2 class="section-title mb-1">Offres de stage récentes</h2>
                <p style="color:var(--text-soft);font-size:.92rem;margin:0">
                    Mises à jour quotidiennement — ne ratez aucune opportunité.
                </p>
            </div>
            <a href="{{ route('login') }}"
               style="display:inline-flex;align-items:center;gap:.5rem;font-weight:700;font-size:.88rem;color:var(--primary);border:2px solid var(--primary);padding:.55rem 1.4rem;border-radius:12px;text-decoration:none;white-space:nowrap;transition:all .2s"
               onmouseover="this.style.background='var(--primary)';this.style.color='#fff'"
               onmouseout="this.style.background='transparent';this.style.color='var(--primary)'">
                Voir toutes les offres <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        @php
        $palettes = [
            ['#1447e6','#eff6ff'],['#16a34a','#dcfce7'],['#d97706','#fef3c7'],
            ['#9333ea','#fdf4ff'],['#0ea5e9','#e0f2fe'],['#ef4444','#fee2e2'],
        ];
        $partnerLogoMap = [
            'orange'   => 'images/partners/orange.jpg',
            'malitel'  => 'images/partners/sotelma.jpg',
            'sotelma'  => 'images/partners/sotelma.jpg',
            'moov'     => 'images/partners/sotelma.jpg',
            'bms'      => 'images/partners/bms.png',
            'bdm'      => 'images/partners/bms.png',
            'edm'      => 'images/partners/edm.jpg',
            'bramali'  => 'images/partners/bramali.jpg',
            'afribone' => 'images/partners/afribone.png',
            'unicef'   => 'images/partners/unicef.png',
        ];
        $displayOffres = isset($offres) && $offres->count() ? $offres : collect([]);
        @endphp

        <div class="row g-4">
        @if($displayOffres->count())
            @foreach($displayOffres as $idx => $offre)
            @php
                [$ic, $bg] = $palettes[$idx % count($palettes)];
                $nom = $offre->entreprise?->name ?? 'Entreprise';
                $init = strtoupper(substr($nom, 0, 2));
                $nomLower = strtolower($nom);
                $matchedLogo = null;
                foreach ($partnerLogoMap as $kw => $path) {
                    if (str_contains($nomLower, $kw)) { $matchedLogo = $path; break; }
                }
            @endphp
            <div class="col-md-6 col-xl-4" data-animate data-delay="{{ (($idx % 3)+1)*100 }}">
                <div class="offre-card">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        @if($matchedLogo)
                        <div class="co-logo" style="background:#fff;border:1px solid var(--border);padding:4px;overflow:hidden">
                            <img src="{{ asset($matchedLogo) }}" alt="{{ $nom }}" loading="lazy" decoding="async" style="max-width:100%;max-height:100%;object-fit:contain">
                        </div>
                        @else
                        <div class="co-logo" style="background:{{ $ic }}">{{ $init }}</div>
                        @endif
                        <div style="min-width:0">
                            <h6 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:.95rem;margin-bottom:.2rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $offre->titre_offre }}</h6>
                            <div style="font-size:.82rem;color:var(--text-soft)"><i class="bi bi-building me-1"></i>{{ $nom }}</div>
                        </div>
                        <span style="margin-left:auto;background:{{ $bg }};color:{{ $ic }};font-size:.7rem;font-weight:700;padding:.18rem .65rem;border-radius:99px;white-space:nowrap;flex-shrink:0">Nouveau</span>
                    </div>
                    <p style="font-size:.84rem;color:var(--text-soft);line-height:1.7;margin-bottom:1rem;flex:1">
                        {{ Str::limit($offre->desc_offre, 105) }}
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="offre-tag" style="background:#eff6ff;color:#1447e6"><i class="bi bi-geo-alt"></i>Bamako, Mali</span>
                        @if($offre->affiche_path)
                        <span class="offre-tag" style="background:#dcfce7;color:#16a34a"><i class="bi bi-image"></i>Affiche</span>
                        @endif
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-3" style="border-top:1px solid var(--border);margin-top:auto">
                        <span style="font-size:.75rem;color:var(--text-muted)"><i class="bi bi-clock me-1"></i>{{ $offre->created_at->diffForHumans() }}</span>
                        <a href="{{ route('login') }}" class="btn-voir">Voir détails <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-12 text-center py-5">
                <p style="font-size:1.1rem;color:var(--text-soft)">
                    <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:1rem;color:#94a3b8"></i>
                    Aucune offre disponible pour le moment. Inscrivez-vous pour en être notifié dès qu'une nouvelle offre paraît.
                </p>
                <a href="{{ route('register') }}" class="btn btn-primary mt-3">S'inscrire maintenant</a>
            </div>
        @endif
        </div>

        {{-- CTA voir plus --}}
        @if($displayOffres->count())
        <div class="text-center mt-5" data-animate>
            <a href="{{ route('login') }}"
               style="display:inline-flex;align-items:center;gap:.6rem;font-weight:700;background:var(--primary);color:#fff;padding:.85rem 2.2rem;border-radius:14px;text-decoration:none;box-shadow:0 8px 24px rgba(20,71,230,.25);transition:all .2s"
               onmouseover="this.style.background='var(--primary-dark)';this.style.transform='translateY(-2px)'"
               onmouseout="this.style.background='var(--primary)';this.style.transform='translateY(0)'">
                <i class="bi bi-grid"></i> Explorer toutes les offres
            </a>
        </div>
        @endif
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════
  §7 — POURQUOI CHOISIR BAMASTAGES (split layout)
════════════════════════════════════════════════════════════ --}}
<section id="why" class="py-5 py-lg-6">
    <div class="container">
        <div class="row align-items-center g-5">

            {{-- Colonne visuelle gauche --}}
            <div class="col-lg-5" data-animate>
                <div style="position:relative">
                    {{-- Bloc principal --}}
                    <div style="background:linear-gradient(135deg,#eff6ff 0%,#dbeafe 100%);border-radius:28px;padding:2.5rem;position:relative;overflow:hidden">
                        <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:rgba(20,71,230,.08);border-radius:50%"></div>
                        <div style="position:absolute;bottom:-50px;left:-30px;width:160px;height:160px;background:rgba(22,163,74,.07);border-radius:50%"></div>
                        <div class="row g-3 position-relative">
                            @foreach([
                                ['2023','#1447e6','Année de création'],
                                ['100%','#16a34a','Gratuit étudiants'],
                                ['8','#0ea5e9','Régions couvertes'],
                                ['95%','#d97706','Satisfaction'],
                            ] as [$val,$c,$lbl])
                            <div class="col-6">
                                <div style="background:#fff;border-radius:18px;padding:1.25rem;box-shadow:0 4px 20px rgba(0,0,0,.06);text-align:center">
                                    <div style="font-family:'Poppins',sans-serif;font-size:1.8rem;font-weight:900;color:{{ $c }};line-height:1">{{ $val }}</div>
                                    <div style="font-size:.75rem;color:var(--text-soft);margin-top:.3rem;font-weight:500">{{ $lbl }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Badge flottant --}}
                    <div style="position:absolute;bottom:-20px;right:-10px;background:#fff;border:1.5px solid var(--border);border-radius:16px;padding:.8rem 1.2rem;box-shadow:0 8px 32px rgba(0,0,0,.1);display:flex;align-items:center;gap:.7rem">
                        <div style="width:40px;height:40px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem"><i class="bi bi-award-fill"></i></div>
                        <div>
                            <div style="font-family:'Poppins',sans-serif;font-weight:700;font-size:.88rem;color:var(--text-dark)">Plateforme certifiée</div>
                            <div style="font-size:.72rem;color:var(--text-muted)">Vérifiée par le MESRS Mali</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Colonne texte droite --}}
            <div class="col-lg-7">
                <div data-animate data-delay="100">
                    <span class="section-eyebrow"><i class="bi bi-shield-check-fill"></i> Pourquoi nous choisir</span>
                    <h2 class="section-title mb-3">La plateforme conçue<br>pour les talents maliens</h2>
                    <p style="color:var(--text-soft);font-size:1rem;line-height:1.8;margin-bottom:2rem">
                        BamaStages est née d'une réalité : les étudiants maliens peinent à trouver
                        des stages de qualité, et les entreprises ont du mal à identifier des profils
                        locaux. Notre mission est de combler ce fossé avec la technologie.
                    </p>
                </div>

                <div class="d-flex flex-column gap-3">
                    @php
                    $whys = [
                        ['bi-shield-check-fill','#eff6ff','#1447e6','Offres vérifiées',         'Toutes les entreprises et leurs offres sont validées manuellement par notre équipe avant publication.'],
                        ['bi-lightning-fill',   '#dcfce7','#16a34a','Mise en relation express', 'Postulez en un clic et recevez une réponse sous 48h. Notre système de notification vous garde informé en temps réel.'],
                        ['bi-people-fill',      '#fef3c7','#d97706','Communauté active',        'Rejoignez 1 200+ stagiaires et 350+ entreprises qui font confiance à BamaStages chaque semaine.'],
                        ['bi-globe',            '#fdf4ff','#9333ea','Couverture nationale',      "8 régions du Mali couvertes, avec une expansion progressive vers l'Afrique de l'Ouest."],
                    ];
                    @endphp
                    @foreach($whys as $i => $w)
                    <div class="why-item" data-animate data-delay="{{ ($i+1)*100 }}">
                        <div class="why-icon" style="background:{{ $w[1] }};color:{{ $w[2] }}">
                            <i class="bi {{ $w[0] }}"></i>
                        </div>
                        <div>
                            <div style="font-family:'Poppins',sans-serif;font-weight:700;font-size:.95rem;margin-bottom:.3rem">{{ $w[3] }}</div>
                            <div style="font-size:.86rem;color:var(--text-soft);line-height:1.7">{{ $w[4] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
  §8 — ENTREPRISES PARTENAIRES (grille avec hover)
════════════════════════════════════════════════════════════ --}}
<section id="partenaires" class="py-5 py-lg-6">
    <div class="container">
        <div class="text-center mb-5" data-animate>
            <span class="section-eyebrow"><i class="bi bi-building-fill"></i> Ils recrutent sur BamaStages</span>
            <h2 class="section-title mb-2">Entreprises partenaires</h2>
            <p class="section-lead">Des acteurs de référence au Mali qui font confiance à BamaStages pour trouver leurs futurs talents.</p>
        </div>
        <div class="row g-3 justify-content-center">
            @php
            $partners = [
                ['images/partners/orange.jpg',   '#f97316', 'Orange Mali',     null],
                ['images/partners/bramali.jpg',  '#1447e6', 'BRAMALI',          null],
                ['images/partners/sotelma.jpg',  '#16a34a', 'Sotelma Malitel',  null],
                ['images/partners/bms.png',      '#0ea5e9', 'BMS-SA',           null],
                ['images/partners/edm.jpg',      '#f59e0b', 'EDM SA',           null],
                ['images/partners/afribone.png', '#9333ea', 'Afribone Mali',    null],
                [null,                           '#ef4444', 'Groupe Modibo',    'bi-shop-window'],
                ['images/partners/unicef.png',   '#06b6d4', 'Unicef Mali',      null],
            ];
            @endphp
            @foreach($partners as $i => [$logoPath,$color,$name,$icon])
            <div class="col-6 col-sm-4 col-md-3 col-lg-3" data-animate data-delay="{{ ($i % 4 + 1)*80 }}">
                <div class="partner-tile">
                    @if($logoPath)
                    <div style="width:44px;height:44px;border-radius:11px;background:#fff;border:1px solid var(--border);padding:4px;display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden">
                        <img src="{{ asset($logoPath) }}" alt="{{ $name }}" loading="lazy" decoding="async" style="max-width:100%;max-height:100%;object-fit:contain">
                    </div>
                    @else
                    <div style="width:44px;height:44px;border-radius:11px;background:{{ $color }};display:flex;align-items:center;justify-content:center;font-size:1.15rem;color:#fff;flex-shrink:0">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                    @endif
                    <span>{{ $name }}</span>
                </div>
            </div>
            @endforeach
        </div>
        <p class="text-center mt-4" style="font-size:.85rem;color:var(--text-muted)">
            + 340 entreprises membres &nbsp;&middot;&nbsp;
            <a href="{{ route('login') }}" style="color:var(--primary);font-weight:700">Rejoindre en tant qu'entreprise →</a>
        </p>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════
  §9 — TÉMOIGNAGES (cartes premium avec fond alterné)
════════════════════════════════════════════════════════════ --}}
<section id="temoignages" class="py-5 py-lg-6" style="background:var(--surface)">
    <div class="container">
        <div class="text-center mb-5" data-animate>
            <span class="section-eyebrow"><i class="bi bi-chat-quote-fill"></i> Ils témoignent</span>
            <h2 class="section-title mb-2">Ce que disent nos utilisateurs</h2>
            <p class="section-lead">Des histoires réelles de stagiaires et d'entreprises qui ont trouvé ce qu'ils cherchaient.</p>
        </div>
        <div class="row g-4">
            @php
            $testis = [
                [
                    'nom'   => 'Fatoumata Coulibaly',
                    'poste' => 'Étudiante en Informatique · USTTB',
                    'init'  => 'FC',
                    'color' => '#1447e6',
                    'note'  => 5,
                    'date'  => 'Mars 2025',
                    'badge' => 'Stagiaire',
                    'texte' => "Grâce à BamaStages, j'ai décroché un stage de 6 mois chez Orange Mali en moins d'une semaine. La plateforme est intuitive, les offres sont nombreuses et l'équipe support répond très rapidement. Je recommande à 100% !",
                ],
                [
                    'nom'   => 'Ibrahim Traoré',
                    'poste' => 'Responsable RH · BRAMALI SA',
                    'init'  => 'IT',
                    'color' => '#16a34a',
                    'note'  => 5,
                    'date'  => 'Janvier 2025',
                    'badge' => 'Recruteur',
                    'texte' => "En tant que DRH, BamaStages nous fait gagner un temps précieux. Les profils sont sérieux, les CVs sont complets et le dashboard candidatures est bien pensé. Nous avons recruté 8 stagiaires cette année via la plateforme.",
                ],
                [
                    'nom'   => 'Aminata Diallo',
                    'poste' => 'Stagiaire Marketing · Sotelma Malitel',
                    'init'  => 'AD',
                    'color' => '#d97706',
                    'note'  => 4,
                    'date'  => 'Avril 2025',
                    'badge' => 'Stagiaire',
                    'texte' => "J'avais du mal à trouver un stage dans mon domaine. BamaStages m'a mise en relation avec Sotelma Malitel en 10 jours. Les alertes email pour les nouvelles offres sont vraiment pratiques, je ne rate rien.",
                ],
            ];
            @endphp
            @foreach($testis as $i => $t)
            <div class="col-md-4" data-animate data-delay="{{ ($i+1)*120 }}">
                <div class="testi-card">
                    {{-- Stars --}}
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <div class="testi-stars">
                            @for($s=1;$s<=5;$s++)
                            <i class="bi {{ $s<=$t['note'] ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </div>
                        <span class="verified-badge">
                            <i class="bi bi-patch-check-fill"></i> {{ $t['badge'] }} vérifié
                        </span>
                    </div>
                    {{-- Guillemet --}}
                    <div class="testi-quote">&ldquo;</div>
                    {{-- Texte --}}
                    <p style="font-size:.9rem;color:var(--text-mid);line-height:1.8;margin-bottom:1.5rem">{{ $t['texte'] }}</p>
                    {{-- Auteur --}}
                    <div class="d-flex align-items-center gap-3 pt-3" style="border-top:1px solid var(--border);margin-top:auto">
                        <div class="testi-avatar" style="background:{{ $t['color'] }}">{{ $t['init'] }}</div>
                        <div style="flex:1;min-width:0">
                            <div style="font-family:'Poppins',sans-serif;font-weight:700;font-size:.9rem;color:var(--text-dark)">{{ $t['nom'] }}</div>
                            <div style="font-size:.75rem;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $t['poste'] }}</div>
                        </div>
                        <span style="font-size:.72rem;color:var(--text-muted);flex-shrink:0">{{ $t['date'] }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
  §10 — CTA FINAL (plein écran dégradé avec grille)
════════════════════════════════════════════════════════════ --}}
<section id="cta" class="py-5 py-lg-6">
    <div class="cta-orb cta-orb-1"></div>
    <div class="cta-orb cta-orb-2"></div>
    <div class="cta-grid"></div>
    <div class="container text-center position-relative" style="z-index:1">
        <div style="max-width:680px;margin:0 auto" data-animate>
            <span style="display:inline-flex;align-items:center;gap:.4rem;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:.75rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;padding:.35rem 1rem;border-radius:99px;margin-bottom:1.5rem">
                <i class="bi bi-rocket-takeoff-fill"></i> Démarrez gratuitement
            </span>
            <h2 style="font-family:'Poppins',sans-serif;font-weight:900;font-size:clamp(2rem,5vw,3.2rem);color:#fff;line-height:1.15;margin-bottom:1.25rem">
                Prêt à démarrer votre<br>
                <span style="background:linear-gradient(90deg,#60a5fa,#34d399);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">
                    aventure professionnelle ?
                </span>
            </h2>
            <p style="color:rgba(255,255,255,.7);font-size:1.05rem;line-height:1.75;margin-bottom:2.5rem;max-width:520px;margin-left:auto;margin-right:auto">
                Que vous cherchiez un stage ou que vous souhaitiez recruter
                les meilleurs talents maliens, BamaStages est fait pour vous.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3 mb-4">
                <a href="{{ route('register') }}"
                   style="display:inline-flex;align-items:center;gap:.6rem;background:#fff;color:var(--primary);font-family:'Poppins',sans-serif;font-weight:700;font-size:1rem;padding:.9rem 2.4rem;border-radius:14px;text-decoration:none;box-shadow:0 12px 40px rgba(0,0,0,.25);transition:all .25s"
                   onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 18px 50px rgba(0,0,0,.35)'"
                   onmouseout="this.style.transform='none';this.style.boxShadow='0 12px 40px rgba(0,0,0,.25)'">
                    <i class="bi bi-person-plus-fill"></i> S'inscrire gratuitement
                </a>
                <a href="#offres"
                   style="display:inline-flex;align-items:center;gap:.6rem;background:rgba(255,255,255,.12);color:#fff;font-family:'Poppins',sans-serif;font-weight:700;font-size:1rem;padding:.9rem 2.4rem;border-radius:14px;border:1.5px solid rgba(255,255,255,.3);text-decoration:none;transition:background .2s"
                   onmouseover="this.style.background='rgba(255,255,255,.2)'"
                   onmouseout="this.style.background='rgba(255,255,255,.12)'">
                    <i class="bi bi-search"></i> Explorer les offres
                </a>
            </div>
            {{-- Petits indicateurs de confiance --}}
            <div class="d-flex flex-wrap justify-content-center gap-4" style="color:rgba(255,255,255,.5);font-size:.78rem;font-weight:600">
                <span><i class="bi bi-check2-circle me-1" style="color:#4ade80"></i>Inscription gratuite</span>
                <span><i class="bi bi-check2-circle me-1" style="color:#4ade80"></i>Aucune carte bancaire requise</span>
                <span><i class="bi bi-check2-circle me-1" style="color:#4ade80"></i>Accès immédiat aux offres</span>
            </div>
        </div>
    </div>
</section>

@endsection

{{-- ════════════════════════════════════════════════════════════
     SCRIPTS PAGE
════════════════════════════════════════════════════════════ --}}
@section('page-scripts')
<script>
/* ── Compteurs animés (triggered par IntersectionObserver) ── */
(function () {
    const counters = document.querySelectorAll('.js-counter');
    if (!counters.length) return;

    const ease = (t) => t < .5 ? 2*t*t : -1+(4-2*t)*t; // easeInOut

    const animate = (el) => {
        const target  = parseInt(el.dataset.target, 10);
        const suffix  = el.dataset.suffix || '';
        const dur     = 1800;
        const start   = performance.now();

        const tick = (now) => {
            const p = Math.min((now - start) / dur, 1);
            const v = Math.round(ease(p) * target);
            el.textContent = v.toLocaleString('fr-FR') + suffix;
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };

    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) { animate(e.target); io.unobserve(e.target); }
        });
    }, { threshold: 0.5 });

    counters.forEach(c => io.observe(c));
})();
</script>
@endsection
