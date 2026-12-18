<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inscription — BamaStages</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --c-bg:#05070f;--c-card:rgba(255,255,255,.045);--c-border:rgba(255,255,255,.09);
            --c-border-f:rgba(99,102,241,.7);--c-text:#f1f5f9;--c-muted:#64748b;
            --c-primary:#6366f1;--c-pdk:#4f46e5;
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth;overflow-x:clip}
        body{min-height:100dvh;background:var(--c-bg);font-family:'Inter',system-ui,sans-serif;color:var(--c-text);overflow-x:clip}
        @media(max-width:767px){input,select,textarea{font-size:16px!important}}
        #bs-bg{position:fixed;inset:0;z-index:0;background:radial-gradient(ellipse 80% 60% at 50% -10%,#1e1b4b 0%,#05070f 55%)}
        .orb{position:absolute;border-radius:50%;filter:blur(80px);opacity:.55;animation:drift linear infinite}
        .orb-1{width:520px;height:520px;background:#312e81;top:-160px;left:-140px;animation-duration:26s}
        .orb-2{width:380px;height:380px;background:#1e3a5f;bottom:-120px;right:-80px;animation-duration:22s;animation-delay:-9s}
        .orb-3{width:280px;height:280px;background:#4c1d95;top:35%;left:55%;animation-duration:18s;animation-delay:-14s}
        @keyframes drift{0%,100%{transform:translateY(0) rotate(0deg)}33%{transform:translateY(-28px) rotate(3deg)}66%{transform:translateY(18px) rotate(-2deg)}}
        #bs-grid{position:fixed;inset:0;z-index:1;pointer-events:none;background-image:linear-gradient(rgba(255,255,255,.02) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.02) 1px,transparent 1px);background-size:48px 48px}
        #bs-particles{position:fixed;inset:0;z-index:2;pointer-events:none;overflow:hidden}
        .particle{position:absolute;width:2px;height:2px;border-radius:50%;background:rgba(165,180,252,.7);animation:particleRise linear infinite}
        @keyframes particleRise{from{transform:translateY(110vh);opacity:0}10%{opacity:1}90%{opacity:.4}to{transform:translateY(-5vh);opacity:0}}
        #bs-main{position:relative;z-index:10;width:100%;max-width:1100px;margin:0 auto;padding:40px 20px;display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;min-height:100vh}
        @media(max-width:860px){#bs-main{grid-template-columns:1fr;gap:32px;padding:32px 16px;align-items:flex-start}}
        @media(max-width:860px){#bs-left{display:none}}
        #bs-card-wrap{animation:cardIn .7s cubic-bezier(.22,.68,0,1.2) both}
        @keyframes cardIn{from{opacity:0;transform:translateY(32px) scale(.96)}to{opacity:1;transform:translateY(0) scale(1)}}
        .bs-card{background:var(--c-card);backdrop-filter:blur(28px) saturate(180%);-webkit-backdrop-filter:blur(28px) saturate(180%);border:1px solid var(--c-border);border-radius:24px;padding:40px 38px;box-shadow:0 0 0 1px rgba(255,255,255,.035) inset,0 32px 64px rgba(0,0,0,.45),0 4px 24px rgba(0,0,0,.3)}
        @media(max-width:479px){.bs-card{padding:28px 20px;border-radius:20px}}
        .bs-logo-box{width:44px;height:44px;border-radius:13px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:1.05rem;color:#fff;letter-spacing:-1px;box-shadow:0 8px 24px rgba(99,102,241,.4);flex-shrink:0}
        .bs-label{display:block;font-size:.75rem;font-weight:600;color:#94a3b8;margin-bottom:5px;letter-spacing:.05em;text-transform:uppercase}
        .bs-field{position:relative}
        .bs-fi{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#4b5563;font-size:14px;pointer-events:none;transition:color .2s}
        .bs-input{width:100%;background:rgba(255,255,255,.055);border:1px solid rgba(255,255,255,.1);border-radius:11px;padding:12px 13px 12px 40px;font-size:.875rem;color:var(--c-text);outline:none;transition:border-color .25s,box-shadow .25s,background .25s;caret-color:#818cf8}
        .bs-input::placeholder{color:#4b5563}
        .bs-input:hover{border-color:rgba(255,255,255,.18);background:rgba(255,255,255,.07)}
        .bs-input:focus{border-color:var(--c-border-f);background:rgba(99,102,241,.06);box-shadow:0 0 0 3px rgba(99,102,241,.18)}
        .bs-input:focus~.bs-fi{color:#818cf8}
        .bs-input.bs-error{border-color:#f87171;box-shadow:0 0 0 3px rgba(248,113,113,.18)}
        .bs-select{width:100%;background:rgba(255,255,255,.055);border:1px solid rgba(255,255,255,.1);border-radius:11px;padding:12px 13px;font-size:.875rem;color:var(--c-text);outline:none;cursor:pointer;appearance:none;transition:border-color .25s,box-shadow .25s}
        .bs-select:focus{border-color:var(--c-border-f);background:rgba(99,102,241,.06);box-shadow:0 0 0 3px rgba(99,102,241,.18)}
        .bs-select option{background:#0f0f1a;color:var(--c-text)}
        .bs-eye-btn{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#4b5563;padding:4px;border-radius:6px;transition:color .2s;line-height:1}
        .bs-eye-btn:hover{color:#a5b4fc}
        .bs-eye-btn:focus-visible{outline:2px solid #6366f1;outline-offset:2px}
        .bs-btn{position:relative;overflow:hidden;width:100%;padding:13px;border:none;border-radius:12px;cursor:pointer;background:linear-gradient(135deg,#6366f1 0%,#8b5cf6 100%);color:#fff;font-weight:700;font-size:.925rem;letter-spacing:.01em;box-shadow:0 4px 24px rgba(99,102,241,.45);transition:transform .2s,box-shadow .2s}
        .bs-btn::before{content:'';position:absolute;top:0;left:-100%;width:60%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.18),transparent);transition:left .5s ease}
        .bs-btn:hover{transform:translateY(-1px);box-shadow:0 8px 32px rgba(99,102,241,.55)}
        .bs-btn:hover::before{left:160%}
        .bs-btn:active{transform:translateY(0)}
        .bs-btn:disabled{opacity:.65;cursor:not-allowed;transform:none}
        .bs-btn:focus-visible{outline:2px solid #a5b4fc;outline-offset:3px}
        .bs-err{display:flex;align-items:center;gap:5px;margin-top:5px;font-size:.73rem;color:#f87171;animation:errIn .2s ease both}
        @keyframes errIn{from{opacity:0;transform:translateY(-4px)}to{opacity:1;transform:translateY(0)}}
        .bs-spinner{width:16px;height:16px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:spin .6s linear infinite;display:inline-block}
        @keyframes spin{to{transform:rotate(360deg)}}
        .bs-link{color:#818cf8;font-size:.8rem;transition:color .2s;text-decoration:none}
        .bs-link:hover{color:#a5b4fc}
        .bs-link:focus-visible{outline:2px solid #6366f1;outline-offset:2px;border-radius:4px}
        .bs-badge{display:inline-flex;align-items:center;gap:5px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:99px;padding:3px 10px;font-size:.7rem;color:#94a3b8}
        .bs-str-bar{height:3px;border-radius:99px;transition:width .35s ease,background .35s ease}
        .role-card{border:1.5px solid rgba(255,255,255,.1);border-radius:13px;padding:14px 16px;cursor:pointer;transition:all .2s;background:rgba(255,255,255,.04);display:flex;align-items:center;gap:12px}
        .role-card:hover{border-color:rgba(99,102,241,.4);background:rgba(99,102,241,.07)}
        .role-card.selected{border-color:#6366f1;background:rgba(99,102,241,.12);box-shadow:0 0 0 3px rgba(99,102,241,.18)}
        .role-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .stat-num{font-size:1.65rem;font-weight:800;line-height:1;background:linear-gradient(135deg,#a5b4fc,#c4b5fd);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
        [data-fade]{opacity:0;transform:translateY(10px);transition:opacity .45s ease,transform .45s ease}
        [data-fade].visible{opacity:1;transform:translateY(0)}
        [x-cloak]{display:none!important}
    </style>
</head>
<body>

    <div id="bs-bg" aria-hidden="true">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>
    <div id="bs-grid"    aria-hidden="true"></div>
    <div id="bs-particles" aria-hidden="true"></div>

    <div id="bs-main">

        {{-- ══ COLONNE GAUCHE — Présentation ══════════════════════════════ --}}
        <div id="bs-left" style="animation:cardIn .8s cubic-bezier(.22,.68,0,1.2) .1s both">

            <div class="flex items-center gap-3 mb-10">
                <div class="bs-logo-box" style="width:52px;height:52px;border-radius:15px;font-size:1.2rem">BS</div>
                <div>
                    <div style="font-weight:800;font-size:1.4rem;color:#f1f5f9;letter-spacing:-.4px">
                        Bama<span style="color:#818cf8">Stages</span>
                    </div>
                    <div class="bs-badge">🇲🇱 &nbsp;Plateforme intelligente de stages</div>
                </div>
            </div>

            <h2 style="font-weight:800;font-size:2.2rem;line-height:1.18;color:#f1f5f9;margin-bottom:1rem">
                Votre passerelle<br>
                <span style="background:linear-gradient(90deg,#818cf8,#c4b5fd);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">
                    vers les meilleures<br>opportunités de stage
                </span><br>
                au Mali.
            </h2>

            <p style="color:#64748b;font-size:.95rem;line-height:1.75;margin-bottom:2.5rem;max-width:400px">
                BamaStages connecte étudiants talentueux et entreprises de référence.
                Rejoignez des milliers d'utilisateurs qui font confiance à notre plateforme.
            </p>

            {{-- Statistiques animées --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:2.5rem">
                @foreach([
                    ['1 200+','Offres actives','📋'],
                    ['300+',  'Entreprises',   '🏢'],
                    ['2 500+','Étudiants',      '🎓'],
                    ['85%',   'Satisfaction',  '⭐'],
                ] as [$n,$l,$e])
                <div style="background:rgba(255,255,255,.045);border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:16px 18px">
                    <div style="font-size:1.1rem;margin-bottom:6px">{{ $e }}</div>
                    <div class="stat-num">{{ $n }}</div>
                    <div style="font-size:.75rem;color:#64748b;margin-top:3px">{{ $l }}</div>
                </div>
                @endforeach
            </div>

            {{-- Témoignage --}}
            <div style="background:rgba(99,102,241,.08);border:1px solid rgba(99,102,241,.2);border-radius:16px;padding:20px 22px">
                <div style="font-size:.875rem;color:#a5b4fc;line-height:1.7;margin-bottom:12px;font-style:italic">
                    «&nbsp;BamaStages m'a permis de décrocher un stage chez Orange Mali en moins d'une semaine.
                    La plateforme est simple, rapide et vraiment efficace.&nbsp;»
                </div>
                <div class="flex items-center gap-3">
                    <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700;color:#fff;flex-shrink:0">FC</div>
                    <div>
                        <div style="font-size:.82rem;font-weight:700;color:#e2e8f0">Fatoumata Coulibaly</div>
                        <div style="font-size:.72rem;color:#64748b">Étudiante en Informatique · USTTB Bamako</div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ══ COLONNE DROITE — Formulaire ═════════════════════════════════ --}}
        <div id="bs-card-wrap">
            <div class="bs-card"
                 x-data="{
                     showPwd     : false,
                     showPwdConf : false,
                     loading     : false,
                     role        : '{{ old('role_user', 'Stagiaire') }}',
                     pwd         : '',
                     strength    : 0,
                     calcStrength(v) {
                         let s = 0;
                         if (v.length >= 8) s++;
                         if (/[A-Z]/.test(v)) s++;
                         if (/[0-9]/.test(v)) s++;
                         if (/[^A-Za-z0-9]/.test(v)) s++;
                         this.strength = s;
                     },
                     get strengthLabel()  { return ['','Faible','Moyen','Bon','Fort'][this.strength] ?? '' },
                     get strengthColor()  { return ['','#f87171','#fb923c','#facc15','#4ade80'][this.strength] ?? '' },
                     get strengthWidth()  { return ['0%','25%','50%','75%','100%'][this.strength] ?? '0%' },
                 }">

                {{-- En-tête --}}
                <div class="flex items-center gap-3 mb-6" data-fade>
                    <div class="bs-logo-box">BS</div>
                    <div>
                        <h1 style="font-weight:700;font-size:1.25rem;color:#f1f5f9;line-height:1.2">Créer un compte</h1>
                        <p style="font-size:.78rem;color:#64748b">Gratuit · Rapide · Sécurisé</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('register') }}"
                      @submit="loading = true"
                      novalidate>
                    @csrf

                    {{-- Choix du rôle --}}
                    <div class="mb-5" data-fade>
                        <label class="bs-label">Je suis</label>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px">
                            @foreach([
                                ['Stagiaire',     'Cherche un stage',    'rgba(99,102,241,.15)', '#6366f1'],
                                ['Entreprise',    'Publie des offres',   'rgba(249,115,22,.12)', '#f97316'],
                            ] as [$val, $desc, $bg, $ic])
                            <label class="role-card" :class="{'selected': role === '{{ $val }}'}"
                                   style="cursor:pointer"
                                   @click="role = '{{ $val }}'">
                                <div class="role-icon" style="background:{{ $bg }}">
                                    @if($val === 'Stagiaire')
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="{{ $ic }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                                    @else
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="{{ $ic }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                                    @endif
                                </div>
                                <div>
                                    <div style="font-size:.85rem;font-weight:700;color:#e2e8f0">{{ $val }}</div>
                                    <div style="font-size:.72rem;color:#64748b">{{ $desc }}</div>
                                </div>
                            </label>
                            @endforeach
                        </div>

                        {{-- Carte Administrateur (pleine largeur + avertissement) --}}
                        <label class="role-card"
                               :class="{'selected': role === 'Administrateur'}"
                               style="cursor:pointer;width:100%;border-color:rgba(225,29,72,.2)"
                               :style="role === 'Administrateur'
                                   ? 'border-color:#e11d48;background:rgba(225,29,72,.1);box-shadow:0 0 0 3px rgba(225,29,72,.18)'
                                   : ''"
                               @click="role = 'Administrateur'">
                            <div class="role-icon"
                                 style="background:rgba(225,29,72,.15);width:36px;height:36px;border-radius:10px">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none"
                                     stroke="#e11d48" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                </svg>
                            </div>
                            <div style="flex:1;min-width:0">
                                <div style="font-size:.85rem;font-weight:700;color:#e2e8f0">
                                    Administrateur
                                </div>
                                <div style="font-size:.72rem;color:#94a3b8">
                                    Gère la plateforme
                                </div>
                            </div>
                            {{-- Badge avertissement --}}
                            <div style="display:flex;align-items:center;gap:.35rem;
                                        background:rgba(245,158,11,.15);
                                        border:1px solid rgba(245,158,11,.3);
                                        border-radius:99px;padding:.18rem .65rem;
                                        font-size:.65rem;font-weight:700;color:#fbbf24;
                                        white-space:nowrap;flex-shrink:0">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2.5">
                                    <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                                    <line x1="12" y1="9" x2="12" y2="13"/>
                                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                                </svg>
                                Validation requise
                            </div>
                        </label>

                        {{-- Message d'avertissement conditionnel (visible si Administrateur sélectionné) --}}
                        <div x-show="role === 'Administrateur'"
                             x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform -translate-y-2"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             style="margin-top:10px;padding:12px 14px;
                                    background:rgba(245,158,11,.08);
                                    border:1px solid rgba(245,158,11,.25);
                                    border-radius:10px">
                            <div style="display:flex;align-items:flex-start;gap:8px">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                     stroke="#f59e0b" stroke-width="2.5"
                                     style="flex-shrink:0;margin-top:1px">
                                    <circle cx="12" cy="12" r="10"/>
                                    <line x1="12" y1="8" x2="12" y2="12"/>
                                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                                </svg>
                                <div style="font-size:.78rem;color:#fcd34d;line-height:1.6">
                                    <strong style="display:block;margin-bottom:2px">
                                        Demande en attente de validation
                                    </strong>
                                    Votre compte sera créé mais vous ne pourrez pas accéder
                                    au panneau d'administration tant que le Super Administrateur
                                    n'aura pas approuvé votre demande (délai : 24–48h).
                                </div>
                            </div>
                        </div>

                        {{-- Input caché synchronisé avec Alpine --}}
                        <input type="hidden" name="role_user" :value="role">
                        @error('role_user')
                        <div class="bs-err" role="alert">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    {{-- Nom complet --}}
                    <div class="mb-4" data-fade>
                        <label class="bs-label" for="name">Nom complet</label>
                        <div class="bs-field">
                            <svg class="bs-fi" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
                            <input id="name" type="text" name="name"
                                   value="{{ old('name') }}"
                                   class="bs-input @error('name') bs-error @enderror"
                                   placeholder="Mamadou Coulibaly"
                                   required autofocus autocomplete="name"
                                   aria-describedby="name-error"
                                   aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}">
                        </div>
                        @error('name')
                        <div id="name-error" class="bs-err" role="alert">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-4" data-fade>
                        <label class="bs-label" for="email">Adresse email</label>
                        <div class="bs-field">
                            <svg class="bs-fi" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            <input id="email" type="email" name="email"
                                   value="{{ old('email') }}"
                                   class="bs-input @error('email') bs-error @enderror"
                                   placeholder="vous@exemple.com"
                                   required autocomplete="email"
                                   aria-describedby="email-error"
                                   aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                        </div>
                        @error('email')
                        <div id="email-error" class="bs-err" role="alert">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    {{-- Mot de passe --}}
                    <div class="mb-1" data-fade>
                        <label class="bs-label" for="password">Mot de passe</label>
                        <div class="bs-field" style="position:relative">
                            <svg class="bs-fi" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <input id="password"
                                   :type="showPwd ? 'text' : 'password'"
                                   name="password"
                                   class="bs-input @error('password') bs-error @enderror"
                                   placeholder="Min. 8 caractères"
                                   required autocomplete="off"
                                   aria-describedby="pwd-error pwd-strength"
                                   aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                                   x-model="pwd"
                                   @input="calcStrength($event.target.value)">
                            <button type="button" class="bs-eye-btn" @click="showPwd=!showPwd"
                                    :aria-label="showPwd ? 'Masquer' : 'Afficher'">
                                <template x-if="!showPwd">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                </template>
                                <template x-if="showPwd">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                                </template>
                            </button>
                        </div>
                        {{-- Barre de force --}}
                        <div x-show="pwd.length > 0" x-cloak id="pwd-strength">
                            <div style="background:rgba(255,255,255,.08);border-radius:99px;height:3px;margin-top:7px;overflow:hidden">
                                <div class="bs-str-bar" :style="`width:${strengthWidth};background:${strengthColor}`"></div>
                            </div>
                            <div style="display:flex;justify-content:flex-end;margin-top:3px">
                                <span style="font-size:.7rem;font-weight:600" :style="`color:${strengthColor}`" x-text="strengthLabel"></span>
                            </div>
                        </div>
                        @error('password')
                        <div id="pwd-error" class="bs-err" role="alert">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    {{-- Confirmation mot de passe --}}
                    <div class="mb-5 mt-4" data-fade>
                        <label class="bs-label" for="password_confirmation">Confirmer le mot de passe</label>
                        <div class="bs-field" style="position:relative">
                            <svg class="bs-fi" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <input id="password_confirmation"
                                   :type="showPwdConf ? 'text' : 'password'"
                                   name="password_confirmation"
                                   class="bs-input"
                                   placeholder="Répétez votre mot de passe"
                                   required autocomplete="new-password">
                            <button type="button" class="bs-eye-btn" @click="showPwdConf=!showPwdConf"
                                    :aria-label="showPwdConf ? 'Masquer' : 'Afficher'">
                                <template x-if="!showPwdConf">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                </template>
                                <template x-if="showPwdConf">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                                </template>
                            </button>
                        </div>
                        @error('password_confirmation')
                        <div class="bs-err" role="alert">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    {{-- CGU --}}
                    <div class="flex items-start gap-2.5 mb-5" data-fade>
                        <input id="terms" type="checkbox" required
                               class="mt-0.5 flex-shrink-0"
                               style="width:15px;height:15px;border-radius:4px;accent-color:#6366f1;cursor:pointer">
                        <label for="terms" style="font-size:.78rem;color:#64748b;line-height:1.55;cursor:pointer">
                            J'accepte les
                            <a href="#" class="bs-link" style="font-size:.78rem;font-weight:600">conditions d'utilisation</a>
                            et la
                            <a href="#" class="bs-link" style="font-size:.78rem;font-weight:600">politique de confidentialité</a>
                            de BamaStages.
                        </label>
                    </div>

                    {{-- Bouton --}}
                    <div data-fade>
                        <button type="submit" class="bs-btn"
                                x-bind:style="loading ? 'opacity:.75;cursor:not-allowed' : ''">
                            <span x-show="!loading" class="flex items-center justify-center gap-2">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                                Créer mon compte gratuitement
                            </span>
                            <span x-show="loading" x-cloak class="flex items-center justify-center gap-2">
                                <span class="bs-spinner"></span>
                                Création en cours…
                            </span>
                        </button>
                    </div>

                    <div class="text-center mt-4" data-fade>
                        <span style="font-size:.8rem;color:#4b5563">Déjà un compte ?</span>
                        <a href="{{ route('login') }}" class="bs-link" style="margin-left:5px;font-weight:600;font-size:.8rem">
                            Se connecter →
                        </a>
                    </div>

                </form>
            </div>{{-- /bs-card --}}

            <p class="text-center mt-3" style="font-size:.68rem;color:#1e293b">
                © {{ date('Y') }} BamaStages · Tous droits réservés
            </p>
        </div>{{-- /bs-card-wrap --}}

    </div>{{-- /bs-main --}}

    <script>
    /* Particules */
    (function(){
        const c=document.getElementById('bs-particles');
        for(let i=0;i<24;i++){
            const p=document.createElement('div');p.className='particle';
            p.style.cssText=`left:${Math.random()*100}%;animation-duration:${8+Math.random()*14}s;animation-delay:${-Math.random()*18}s;width:${1+Math.random()*2.5}px;height:${1+Math.random()*2.5}px;opacity:${.2+Math.random()*.45}`;
            c.appendChild(p);
        }
    })();
    /* Animations d'entrée */
    (function(){
        document.querySelectorAll('[data-fade]').forEach((el,i)=>{
            setTimeout(()=>el.classList.add('visible'),100+i*60);
        });
    })();
    </script>

</body>
</html>
