<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BamaStages – La plateforme N°1 de mise en relation stagiaires et entreprises au Mali.">
    <title>@yield('title', 'BamaStages – Trouvez votre stage idéal au Mali')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- Google Fonts : Poppins (titres) + Inter (corps) --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
    /* ════════════════════════════════════════════════
       DESIGN TOKENS
    ════════════════════════════════════════════════ */
    :root {
        --primary:       #1447e6;   /* bleu LinkedIn-like */
        --primary-dark:  #0f35b3;
        --primary-light: #e8f0fe;
        --green:         #16a34a;
        --green-light:   #dcfce7;
        --amber:         #d97706;
        --surface:       #f6f8ff;
        --border:        #e2e8f5;
        --text-dark:     #0f172a;
        --text-mid:      #334155;
        --text-soft:     #64748b;
        --text-muted:    #94a3b8;
        --radius-card:   20px;
        --shadow-sm:     0 2px 12px rgba(20,71,230,.06);
        --shadow-md:     0 8px 32px rgba(20,71,230,.10);
        --shadow-lg:     0 20px 60px rgba(20,71,230,.14);
        --transition:    all .25s cubic-bezier(.4,0,.2,1);
    }

    /* ════════════════════════════════════════════════
       GLOBAL
    ════════════════════════════════════════════════ */
    *, *::before, *::after { box-sizing: border-box; }

    html { scroll-behavior: smooth; overflow-x: clip; }

    body {
        font-family: 'Inter', sans-serif;
        color: var(--text-dark);
        background: #fff;
        -webkit-font-smoothing: antialiased;
        overflow-x: clip;
    }

    h1,h2,h3,h4,h5,h6 { font-family: 'Poppins', sans-serif; }

    a { text-decoration: none; }

    /* ════════════════════════════════════════════════
       NAVBAR
    ════════════════════════════════════════════════ */
    #mainNav {
        position: fixed;
        top: 0; left: 0; right: 0;
        z-index: 1050;
        padding: 1.1rem 0;
        background: transparent;
        transition: var(--transition);
    }

    /* Dès que la page défile : fond blanc + ombre */
    #mainNav.nav-scrolled {
        background: rgba(255,255,255,.97);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        padding: .65rem 0;
        box-shadow: 0 4px 32px rgba(15,23,42,.08);
    }

    .navbar-brand {
        display: flex;
        align-items: center;
        gap: .6rem;
    }
    .brand-logo-box {
        width: 40px; height: 40px;
        background: var(--primary);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-weight: 900;
        font-family: 'Poppins', sans-serif;
        font-size: 1.1rem;
        color: #fff;
        letter-spacing: -1px;
        flex-shrink: 0;
    }
    .brand-name {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: 1.25rem;
        color: #ffffff;
        line-height: 1;
        transition: color .25s ease;
    }
    .brand-name span { color: #4ade80; }
    #mainNav.nav-scrolled .brand-name { color: var(--text-dark); }
    #mainNav.nav-scrolled .brand-name span { color: var(--green); }

    /* Nav links — blancs sur hero, sombres après scroll */
    .nav-link {
        font-weight: 500;
        font-size: .93rem;
        color: rgba(255,255,255,.9) !important;
        padding: .4rem .85rem !important;
        border-radius: 8px;
        transition: var(--transition);
        position: relative;
    }
    .nav-link::after {
        content: '';
        position: absolute;
        bottom: 2px; left: 50%; right: 50%;
        height: 2px;
        background: var(--primary);
        border-radius: 2px;
        transition: var(--transition);
    }
    .nav-link:hover::after,
    .nav-link.active-link::after { left: .85rem; right: .85rem; }

    #mainNav.nav-scrolled .nav-link {
        color: var(--text-mid) !important;
    }
    #mainNav.nav-scrolled .nav-link:hover {
        color: var(--primary) !important;
        background: var(--primary-light);
    }
    #mainNav.nav-scrolled .brand-name { color: var(--text-dark); }

    /* Boutons nav */
    .btn-nav-outline {
        font-weight: 600;
        font-size: .88rem;
        color: #fff !important;
        border: 1.5px solid rgba(255,255,255,.6);
        border-radius: 10px;
        padding: .45rem 1.2rem;
        transition: var(--transition);
        line-height: 1.4;
    }
    .btn-nav-outline:hover {
        background: rgba(255,255,255,.15);
        border-color: #fff;
    }
    #mainNav.nav-scrolled .btn-nav-outline {
        color: var(--primary) !important;
        border-color: var(--primary);
    }
    #mainNav.nav-scrolled .btn-nav-outline:hover {
        background: var(--primary-light);
    }

    .btn-nav-solid {
        font-weight: 600;
        font-size: .88rem;
        background: #fff;
        color: var(--primary) !important;
        border: none;
        border-radius: 10px;
        padding: .48rem 1.35rem;
        transition: var(--transition);
        box-shadow: 0 4px 14px rgba(255,255,255,.2);
        line-height: 1.4;
    }
    .btn-nav-solid:hover {
        background: var(--primary-light);
        transform: translateY(-1px);
    }
    #mainNav.nav-scrolled .btn-nav-solid {
        background: var(--primary);
        color: #fff !important;
        box-shadow: 0 4px 14px rgba(20,71,230,.3);
    }
    #mainNav.nav-scrolled .btn-nav-solid:hover {
        background: var(--primary-dark);
    }

    /* Mobile toggler & quick login */
    .navbar-toggler {
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 10px;
        padding: .38rem .52rem;
        background: rgba(255,255,255,.08);
    }
    .navbar-toggler:focus { box-shadow: none; }
    #mainNav.nav-scrolled .navbar-toggler {
        border-color: var(--border);
        background: #f8fafc;
    }
    .toggler-bar {
        display: block;
        width: 22px; height: 2px;
        background: #fff;
        border-radius: 2px;
        margin: 4px 0;
        transition: var(--transition);
    }
    #mainNav.nav-scrolled .toggler-bar { background: var(--text-dark); }

    .btn-nav-mobile-login {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        font-weight: 700;
        font-size: .8rem;
        padding: .45rem .85rem;
        border-radius: 10px;
        background: #ffffff;
        color: var(--primary) !important;
        box-shadow: 0 4px 12px rgba(0,0,0,.15);
        transition: var(--transition);
        white-space: nowrap;
    }
    #mainNav.nav-scrolled .btn-nav-mobile-login {
        background: var(--primary);
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(20,71,230,.25);
    }

    @media (max-width: 991.98px) {
        #mainNav { padding: .75rem 0; }
        #navMenu {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1rem 1.1rem;
            margin-top: .75rem;
            box-shadow: 0 20px 50px rgba(15,23,42,.22);
        }
        #navMenu .nav-link {
            color: var(--text-dark) !important;
            padding: .65rem .85rem !important;
            border-radius: 10px;
            font-weight: 600;
        }
        #navMenu .nav-link:hover,
        #navMenu .nav-link.active-link {
            background: var(--primary-light);
            color: var(--primary) !important;
        }
        #navMenu .nav-link::after { display: none; }
        #navMenu .nav-mobile-actions {
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            gap: .65rem;
            padding-top: .85rem;
            margin-top: .65rem !important;
            border-top: 1px solid var(--border);
        }
        #navMenu .btn-nav-outline {
            color: var(--primary) !important;
            border-color: var(--primary);
            text-align: center;
            padding: .6rem .75rem;
        }
        #navMenu .btn-nav-solid {
            background: var(--primary);
            color: #ffffff !important;
            text-align: center;
            padding: .62rem .75rem;
            box-shadow: 0 4px 12px rgba(20,71,230,.25);
        }
    }

    /* ════════════════════════════════════════════════
       HELPERS PARTAGÉS (accessibles depuis welcome)
    ════════════════════════════════════════════════ */
    .section-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        background: var(--primary-light);
        color: var(--primary);
        font-weight: 700;
        font-size: .75rem;
        letter-spacing: .1em;
        text-transform: uppercase;
        padding: .3rem 1rem;
        border-radius: 99px;
        margin-bottom: 1rem;
    }
    .section-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: clamp(1.75rem, 3vw, 2.25rem);
        color: var(--text-dark);
        line-height: 1.2;
    }
    .section-lead {
        color: var(--text-soft);
        font-size: 1rem;
        line-height: 1.75;
        max-width: 560px;
        margin: 0 auto;
    }
    .tag-pill {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        font-size: .72rem;
        font-weight: 600;
        padding: .25rem .75rem;
        border-radius: 99px;
    }

    /* Card universelle */
    .bs-card {
        border: 1.5px solid var(--border);
        border-radius: var(--radius-card);
        background: #fff;
        transition: var(--transition);
    }
    .bs-card:hover {
        border-color: var(--primary);
        box-shadow: var(--shadow-lg);
        transform: translateY(-5px);
    }

    /* ════════════════════════════════════════════════
       FOOTER
    ════════════════════════════════════════════════ */
    #site-footer {
        background: #060e24;
        color: #94a3b8;
        font-size: .9rem;
    }
    #site-footer .ft-logo-name {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: 1.3rem;
        color: #f1f5f9;
    }
    #site-footer .ft-logo-name span { color: #4ade80; }
    #site-footer .ft-desc {
        color: #64748b;
        font-size: .875rem;
        line-height: 1.75;
        margin-top: .75rem;
        max-width: 300px;
    }
    #site-footer .ft-heading {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: .8rem;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: #f1f5f9;
        margin-bottom: 1.2rem;
    }
    #site-footer a {
        color: #64748b;
        transition: color .2s;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
    }
    #site-footer a:hover { color: #fff; }
    #site-footer ul.ft-links { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: .65rem; }
    #site-footer .social-btn {
        width: 40px; height: 40px;
        border-radius: 10px;
        background: rgba(255,255,255,.07);
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 1.05rem;
        color: #94a3b8;
        transition: var(--transition);
    }
    #site-footer .social-btn:hover {
        background: var(--primary);
        color: #fff;
        transform: translateY(-2px);
    }
    #site-footer hr { border-color: rgba(255,255,255,.07); margin: 2.5rem 0 1.5rem; }
    #site-footer .ft-bottom { font-size: .8rem; color: #475569; }
    #site-footer .ft-bottom a { color: #475569; font-size: .8rem; }
    #site-footer .ft-bottom a:hover { color: #94a3b8; }

    /* Newsletter input */
    .ft-newsletter-input {
        background: rgba(255,255,255,.06);
        border: 1.5px solid rgba(255,255,255,.1);
        border-radius: 10px 0 0 10px;
        color: #f1f5f9;
        padding: .6rem 1rem;
        font-size: .875rem;
        width: 100%;
        outline: none;
        transition: border-color .2s;
    }
    .ft-newsletter-input::placeholder { color: #475569; }
    .ft-newsletter-input:focus { border-color: var(--primary); }
    .ft-newsletter-btn {
        background: var(--primary);
        border: none;
        border-radius: 0 10px 10px 0;
        color: #fff;
        padding: .6rem 1rem;
        font-weight: 600;
        font-size: .875rem;
        cursor: pointer;
        transition: background .2s;
        white-space: nowrap;
    }
    .ft-newsletter-btn:hover { background: var(--primary-dark); }

    /* Badge numéro section */
    .ft-badge-country {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        background: rgba(74,222,128,.1);
        color: #4ade80;
        font-size: .75rem;
        font-weight: 600;
        padding: .2rem .75rem;
        border-radius: 99px;
        margin-top: .75rem;
    }

    /* ════════════════════════════════════════════════
       ANIMATIONS D'ENTRÉE (AOS-like, CSS only)
    ════════════════════════════════════════════════ */
    [data-animate] {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity .6s ease, transform .6s ease;
    }
    [data-animate].visible {
        opacity: 1;
        transform: translateY(0);
    }
    [data-delay="100"] { transition-delay: .1s; }
    [data-delay="200"] { transition-delay: .2s; }
    [data-delay="300"] { transition-delay: .3s; }
    [data-delay="400"] { transition-delay: .4s; }
    [data-delay="500"] { transition-delay: .5s; }
    [data-delay="600"] { transition-delay: .6s; }

    @yield('page-css')
    </style>

    @yield('head')
</head>
<body>

{{-- ═══════════════════════ NAVBAR ═══════════════════════ --}}
<nav id="mainNav" class="navbar navbar-expand-lg" aria-label="Navigation principale">
    <div class="container">

        {{-- Logo --}}
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('favicon.png') }}" 
                 alt="BamaStages" 
                 style="width:40px;height:40px;border-radius:10px;object-fit:contain">
            <span class="brand-name">Bama<span>Stages</span></span>
        </a>

        {{-- Mobile quick login + toggler --}}
        <div class="d-flex align-items-center gap-2 d-lg-none">
            <a href="{{ route('login') }}" class="btn-nav-mobile-login">
                <i class="bi bi-box-arrow-in-right"></i> Connexion
            </a>
            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navMenu"
                    aria-controls="navMenu"
                    aria-expanded="false"
                    aria-label="Menu">
                <span class="toggler-bar"></span>
                <span class="toggler-bar"></span>
                <span class="toggler-bar"></span>
            </button>
        </div>

        {{-- Menu --}}
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item"><a class="nav-link active-link" href="{{ url('/') }}">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="#why">À propos</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#offres">Offres</a></li>
                <li class="nav-item"><a class="nav-link" href="#temoignages">Témoignages</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0 nav-mobile-actions">
                <a href="{{ route('login') }}" class="btn-nav-outline">Se connecter</a>
                <a href="{{ route('register') }}" class="btn-nav-solid">S'inscrire</a>
            </div>
        </div>

    </div>
</nav>

{{-- ═══════════════════════ CONTENU ═══════════════════════ --}}
@yield('content')

{{-- ═══════════════════════ FOOTER ═══════════════════════ --}}
<footer id="site-footer">
    <div class="container" style="padding-top:4rem;padding-bottom:1rem">
        <div class="row g-5">

            {{-- Colonne marque --}}
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <img src="{{ asset('favicon.png') }}" 
                         alt="BamaStages" 
                         style="width:40px;height:40px;border-radius:10px;object-fit:cover;display:block">
                    <span class="ft-logo-name">Bama<span>Stages</span></span>
                </div>
                <div class="ft-badge-country">
                    <i class="bi bi-geo-fill"></i> Made in Mali 🇲🇱
                </div>
                <p class="ft-desc">
                    La plateforme de référence pour connecter étudiants,
                    jeunes diplômés et entreprises autour des meilleures
                    opportunités de stage au Mali.
                </p>
                <div class="d-flex gap-2 mt-3">
                    <a href="#" class="social-btn" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-btn" aria-label="Twitter/X"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="social-btn" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="social-btn" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-btn" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            {{-- Liens rapides --}}
            <div class="col-sm-6 col-lg-2">
                <p class="ft-heading">Plateforme</p>
                <ul class="ft-links">
                    <li><a href="{{ url('/') }}"><i class="bi bi-chevron-right" style="font-size:.65rem"></i>Accueil</a></li>
                    <li><a href="#why"><i class="bi bi-chevron-right" style="font-size:.65rem"></i>À propos</a></li>
                    <li><a href="#services"><i class="bi bi-chevron-right" style="font-size:.65rem"></i>Nos services</a></li>
                    <li><a href="#offres"><i class="bi bi-chevron-right" style="font-size:.65rem"></i>Offres de stage</a></li>
                    <li><a href="#partenaires"><i class="bi bi-chevron-right" style="font-size:.65rem"></i>Partenaires</a></li>
                </ul>
            </div>

            {{-- Espace utilisateur --}}
            <div class="col-sm-6 col-lg-2">
                <p class="ft-heading">Espace</p>
                <ul class="ft-links">
                    <li><a href="{{ route('register') }}"><i class="bi bi-chevron-right" style="font-size:.65rem"></i>S'inscrire</a></li>
                    <li><a href="{{ route('login') }}"><i class="bi bi-chevron-right" style="font-size:.65rem"></i>Se connecter</a></li>
                    <li><a href="{{ route('login') }}"><i class="bi bi-chevron-right" style="font-size:.65rem"></i>Publier une offre</a></li>
                    <li><a href="{{ route('login') }}"><i class="bi bi-chevron-right" style="font-size:.65rem"></i>Mon espace</a></li>
                </ul>
            </div>

            {{-- Newsletter --}}
            <div class="col-lg-4" id="contact">
                <p class="ft-heading">Restez informé</p>
                <p style="color:#64748b;font-size:.875rem;line-height:1.7;margin-bottom:1.25rem">
                    Recevez les dernières offres de stage et actualités directement dans votre boîte mail.
                </p>
                <div class="d-flex mb-4">
                    <input type="email" class="ft-newsletter-input" placeholder="Votre adresse email">
                    <button class="ft-newsletter-btn"><i class="bi bi-send me-1"></i> S'abonner</button>
                </div>
                <ul class="ft-links" style="gap:.5rem">
                    <li>
                        <a href="mailto:bamastages2@gmail.com">

                            <i class="bi bi-envelope-fill" style="color:var(--primary);width:18px"></i>
                            bamastages2@gmail.com
                        </a>
                    </li>
                    <li>
                        <a href="tel:+22373505018">
                            <i class="bi bi-telephone-fill" style="color:var(--primary);width:18px"></i>
                            +223 73 50 50 18
                        </a>
                    </li>
                    <li>
                        <span style="color:#64748b;display:flex;align-items:flex-start;gap:.4rem">
                            <i class="bi bi-geo-alt-fill mt-1" style="color:var(--primary);width:18px;flex-shrink:0"></i>
                            Bamako, Mali — ACI 2000, Hamdallaye
                        </span>
                    </li>
                </ul>
            </div>

        </div>

        <hr>

        <div class="ft-bottom d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <p class="mb-0">&copy; {{ date('Y') }} <strong style="color:#94a3b8">BamaStages</strong>. Tous droits réservés.</p>
            <div class="d-flex gap-3">
                <a href="#">Politique de confidentialité</a>
                <a href="#">CGU</a>
                <a href="#">Accessibilité</a>
            </div>
        </div>
    </div>
</footer>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* ─── Navbar : transparent → blanche au scroll ─────────────── */
(function () {
    const nav = document.getElementById('mainNav');
    const onScroll = () => nav.classList.toggle('nav-scrolled', window.scrollY > 60);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll(); // état initial si la page est déjà scrollée
})();

/* ─── Smooth scroll ancres ──────────────────────────────────── */
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        const target = document.querySelector(a.getAttribute('href'));
        if (target) {
            e.preventDefault();
            const offset = document.getElementById('mainNav').offsetHeight + 8;
            const top = target.getBoundingClientRect().top + window.scrollY - offset;
            window.scrollTo({ top, behavior: 'smooth' });
        }
    });
});

/* ─── Animation d'entrée IntersectionObserver ───────────────── */
(function () {
    const els = document.querySelectorAll('[data-animate]');
    if (!els.length) return;
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); }
        });
    }, { threshold: 0.12 });
    els.forEach(el => io.observe(el));
})();
</script>

@yield('page-scripts')

</body>
</html>
