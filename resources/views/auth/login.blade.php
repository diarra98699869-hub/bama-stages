<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion — BamaStages</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind CSS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ── Tokens (Charte BamaStages : Bleu #1447e6 + Vert #16a34a + Navy #060e24) ── */
        :root {
            --c-bg:       #060e24;
            --c-card:     rgba(255,255,255,.055);
            --c-border:   rgba(255,255,255,.11);
            --c-border-f: rgba(20,71,230,.85);
            --c-text:     #f1f5f9;
            --c-muted:    #94a3b8;
            --c-primary:  #1447e6;
            --c-pdk:      #0f35b3;
            --c-green:    #16a34a;
            --c-glow:     rgba(20,71,230,.38);
        }

        /* ── Reset minimal ───────────────────────────── */
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html,body{min-height:100dvh;overflow-x:clip;overflow-y:auto;-webkit-overflow-scrolling:touch}
        @media(max-width:767px){input,select,textarea{font-size:16px!important}}

        /* ── Fond animé (Charte Accueil BamaStages) ──── */
        #bs-bg {
            position: fixed; inset: 0; z-index: 0;
            background: radial-gradient(ellipse 85% 65% at 50% -10%, #102a7a 0%, #060e24 60%);
        }

        /* Orbes flottants */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: .42;
            animation: drift linear infinite;
        }
        .orb-1{ width:520px;height:520px;background:#1447e6;top:-160px;left:-140px;animation-duration:26s }
        .orb-2{ width:380px;height:380px;background:#16a34a;bottom:-120px;right:-80px;animation-duration:22s;animation-delay:-9s }
        .orb-3{ width:280px;height:280px;background:#0ea5e9;top:35%;left:55%;animation-duration:18s;animation-delay:-14s }

        @keyframes drift {
            0%,100%{ transform: translateY(0)   rotate(0deg) }
            33%    { transform: translateY(-28px) rotate(3deg) }
            66%    { transform: translateY(18px)  rotate(-2deg) }
        }

        /* Grille subtile */
        #bs-grid {
            position: fixed; inset: 0; z-index: 1; pointer-events: none;
            background-image:
                linear-gradient(rgba(255,255,255,.022) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.022) 1px, transparent 1px);
            background-size: 48px 48px;
        }

        /* Particules */
        #bs-particles { position:fixed;inset:0;z-index:2;pointer-events:none;overflow:hidden }
        .particle {
            position:absolute;
            width:2px;height:2px;border-radius:50%;
            background:rgba(165,180,252,.7);
            animation:particleRise linear infinite;
        }
        @keyframes particleRise{from{transform:translateY(110vh);opacity:0}10%{opacity:1}90%{opacity:.4}to{transform:translateY(-5vh);opacity:0}}

        /* ── Card wrapper ────────────────────────────── */
        #bs-card-wrap {
            position:relative;z-index:10;
            width:100%;max-width:440px;
            animation:cardIn .7s cubic-bezier(.22,.68,0,1.2) both;
        }
        @keyframes cardIn {
            from{opacity:0;transform:translateY(32px) scale(.96)}
            to  {opacity:1;transform:translateY(0)   scale(1)}
        }

        /* ── Glass card ──────────────────────────────── */
        .bs-card {
            background: var(--c-card);
            backdrop-filter: blur(28px) saturate(180%);
            -webkit-backdrop-filter: blur(28px) saturate(180%);
            border: 1px solid var(--c-border);
            border-radius: 24px;
            padding: 44px 40px;
            box-shadow:
                0 0 0 1px rgba(255,255,255,.035) inset,
                0 32px 64px rgba(0,0,0,.45),
                0 4px 24px rgba(0,0,0,.3);
        }
        @media(max-width:479px){.bs-card{padding:26px 18px;border-radius:18px}}

        /* ── Logo ────────────────────────────────────── */
        .bs-logo-box {
            width:52px;height:52px;border-radius:14px;
            background:linear-gradient(135deg,#1447e6,#2563eb);
            display:flex;align-items:center;justify-content:center;
            padding:6px;
            box-shadow:0 8px 24px rgba(20,71,230,.45);
            flex-shrink:0;
            overflow:hidden;
        }

        /* ── Champ de formulaire ─────────────────────── */
        .bs-field {
            position:relative;
        }
        .bs-field-icon {
            position:absolute;left:14px;top:50%;transform:translateY(-50%);
            color:#4b5563;font-size:15px;pointer-events:none;
            transition:color .2s;
        }
        .bs-input {
            width:100%;
            background:rgba(255,255,255,.055);
            border:1px solid rgba(255,255,255,.1);
            border-radius:12px;
            padding:13px 14px 13px 42px;
            font-size:.9rem;
            color:var(--c-text);
            outline:none;
            transition:border-color .25s, box-shadow .25s, background .25s;
            caret-color:#60a5fa;
        }
        .bs-input::placeholder{color:#64748b}
        .bs-input:hover{border-color:rgba(255,255,255,.22);background:rgba(255,255,255,.075)}
        .bs-input:focus{
            border-color:var(--c-border-f);
            background:rgba(20,71,230,.09);
            box-shadow:0 0 0 3px rgba(20,71,230,.24);
        }
        .bs-input:focus ~ .bs-field-icon { color:#60a5fa }
        .bs-input.bs-error{border-color:#f87171;box-shadow:0 0 0 3px rgba(248,113,113,.18)}

        /* Toggle mot de passe */
        .bs-eye-btn {
            position:absolute;right:14px;top:50%;transform:translateY(-50%);
            background:none;border:none;cursor:pointer;
            color:#64748b;font-size:15px;padding:4px;
            border-radius:6px;transition:color .2s;line-height:1;
        }
        .bs-eye-btn:hover{color:#60a5fa}
        .bs-eye-btn:focus-visible{outline:2px solid #1447e6;outline-offset:2px}

        /* ── Bouton principal ────────────────────────── */
        .bs-btn {
            position:relative;overflow:hidden;
            width:100%;padding:13px;
            border:none;border-radius:12px;cursor:pointer;
            background:linear-gradient(135deg,#1447e6 0%,#0f35b3 100%);
            color:#fff;font-family:'Poppins',sans-serif;font-weight:700;font-size:.95rem;letter-spacing:.01em;
            box-shadow:0 6px 24px rgba(20,71,230,.45);
            transition:transform .2s,box-shadow .2s;
        }
        .bs-btn::before {
            content:'';
            position:absolute;top:0;left:-100%;width:60%;height:100%;
            background:linear-gradient(90deg,transparent,rgba(255,255,255,.18),transparent);
            transition:left .5s ease;
        }
        .bs-btn:hover{transform:translateY(-1px);box-shadow:0 10px 30px rgba(20,71,230,.58)}
        .bs-btn:hover::before{left:160%}
        .bs-btn:active{transform:translateY(0);box-shadow:0 4px 16px rgba(20,71,230,.4)}
        .bs-btn:disabled{opacity:.65;cursor:not-allowed;transform:none}
        .bs-btn:focus-visible{outline:2px solid #60a5fa;outline-offset:3px}

        /* ── Checkbox ────────────────────────────────── */
        .bs-checkbox {
            width:16px;height:16px;border-radius:5px;flex-shrink:0;
            accent-color:#1447e6;cursor:pointer;
        }

        /* ── Lien ────────────────────────────────────── */
        .bs-link{color:#60a5fa;font-size:.82rem;font-weight:600;transition:color .2s;text-decoration:none}
        .bs-link:hover{color:#4ade80}
        .bs-link:focus-visible{outline:2px solid #1447e6;outline-offset:2px;border-radius:4px}

        /* ── Divider ─────────────────────────────────── */
        .bs-divider{display:flex;align-items:center;gap:12px;margin:20px 0}
        .bs-divider::before,.bs-divider::after{content:'';flex:1;height:1px;background:rgba(255,255,255,.08)}

        /* ── Alerte session status ───────────────────── */
        .bs-alert {
            background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.25);
            border-radius:10px;padding:10px 14px;
            font-size:.82rem;color:#86efac;margin-bottom:20px;
        }

        /* ── Message d'erreur ────────────────────────── */
        .bs-err {
            display:flex;align-items:center;gap:6px;
            margin-top:6px;font-size:.75rem;color:#f87171;
            animation:errIn .2s ease both;
        }
        @keyframes errIn{from{opacity:0;transform:translateY(-4px)}to{opacity:1;transform:translateY(0)}}

        /* ── Spinner ─────────────────────────────────── */
        .bs-spinner{
            width:16px;height:16px;border:2px solid rgba(255,255,255,.3);
            border-top-color:#fff;border-radius:50%;
            animation:spin .6s linear infinite;display:inline-block;
        }
        @keyframes spin{to{transform:rotate(360deg)}}

        /* ── Badge Mali ──────────────────────────────── */
        .bs-badge {
            display:inline-flex;align-items:center;gap:5px;
            background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);
            border-radius:99px;padding:3px 10px;font-size:.72rem;color:#94a3b8;
        }

        /* ── Entrées différées ───────────────────────── */
        .anim-d1{animation-delay:.05s}.anim-d2{animation-delay:.10s}
        .anim-d3{animation-delay:.15s}.anim-d4{animation-delay:.20s}
        .anim-d5{animation-delay:.25s}.anim-d6{animation-delay:.30s}
        .anim-d7{animation-delay:.35s}.anim-d8{animation-delay:.40s}

        [data-fade]{opacity:0;transform:translateY(10px);transition:opacity .45s ease,transform .45s ease}
        [data-fade].visible{opacity:1;transform:translateY(0)}
    </style>
</head>

<body class="h-full flex items-center justify-center px-4 py-8"
      style="background:var(--c-bg)">

    {{-- Arrière-plan ---------------------------------------------------- --}}
    <div id="bs-bg" aria-hidden="true">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>
    <div id="bs-grid"   aria-hidden="true"></div>
    <div id="bs-particles" aria-hidden="true"></div>

    {{-- Contenu principal ---------------------------------------------- --}}
    <div id="bs-card-wrap">

        {{-- Status session (reset mot de passe…) --}}
        @if (session('status'))
        <div class="bs-alert" role="alert">
            {{ session('status') }}
        </div>
        @endif

        <div class="bs-card"
             x-data="{
                 showPwd : false,
                 loading : false,
                 emailErr: {{ $errors->has('email') ? 'true' : 'false' }},
                 pwdErr  : {{ $errors->has('password') ? 'true' : 'false' }}
             }">

            {{-- Logo + titre ------------------------------------------ --}}
            <div class="flex flex-col items-center text-center mb-8" data-fade>
                <a href="{{ url('/') }}" class="flex items-center gap-3 mb-5" style="text-decoration:none">
                    <div class="bs-logo-box">
                        <img src="{{ asset('favicon.png') }}" alt="BamaStages" style="width:100%;height:100%;object-fit:contain">
                    </div>
                    <div class="text-left">
                        <div style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.35rem;color:#f1f5f9;letter-spacing:-.4px;line-height:1.1">
                            Bama<span style="color:#4ade80">Stages</span>
                        </div>
                        <div class="bs-badge" style="margin-top:4px">
                            <span>🇲🇱</span>
                            <span>Mali · Plateforme de stages</span>
                        </div>
                    </div>
                </a>

                <h1 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.5rem;color:#f1f5f9;line-height:1.25;margin-bottom:.45rem">
                    Bon retour parmi nous
                </h1>
                <p style="font-size:.85rem;color:var(--c-muted);line-height:1.6">
                    Connectez-vous pour accéder à votre espace
                    et découvrir les meilleures opportunités de stage.
                </p>
            </div>

            {{-- Formulaire -------------------------------------------- --}}
            <form method="POST"
                  action="{{ route('login') }}"
                  @submit="loading = true"
                  novalidate>
                @csrf

                {{-- Email --}}
                <div class="bs-field mb-4" data-fade>
                    <label for="email"
                           style="display:block;font-size:.78rem;font-weight:600;
                                  color:#94a3b8;margin-bottom:6px;letter-spacing:.04em;text-transform:uppercase">
                        Adresse email
                    </label>
                    <div class="bs-field" style="position:relative">
                        <svg class="bs-field-icon" xmlns="http://www.w3.org/2000/svg"
                             width="15" height="15" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="16" x="2" y="4" rx="2"/>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                        </svg>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="bs-input @error('email') bs-error @enderror"
                               :class="{'bs-error': emailErr}"
                               placeholder="vous@exemple.com"
                               required
                               autofocus
                               autocomplete="email"
                               aria-describedby="email-error"
                               aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                               @input="emailErr = false">
                    </div>
                    @error('email')
                    <div id="email-error" class="bs-err" role="alert">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                {{-- Mot de passe --}}
                <div class="mb-2" data-fade>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password"
                               style="font-size:.78rem;font-weight:600;
                                      color:#94a3b8;letter-spacing:.04em;text-transform:uppercase">
                            Mot de passe
                        </label>
                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="bs-link"
                           style="font-size:.75rem">
                            Mot de passe oublié ?
                        </a>
                        @endif
                    </div>
                    <div class="bs-field" style="position:relative">
                        <svg class="bs-field-icon" xmlns="http://www.w3.org/2000/svg"
                             width="15" height="15" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <input id="password"
                               :type="showPwd ? 'text' : 'password'"
                               name="password"
                               class="bs-input @error('password') bs-error @enderror"
                               :class="{'bs-error': pwdErr}"
                               placeholder="••••••••••"
                               required
                               autocomplete="off"
                               aria-describedby="pwd-error"
                               aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                               @input="pwdErr = false">

                        {{-- Toggle visibilité --}}
                        <button type="button"
                                class="bs-eye-btn"
                                @click="showPwd = !showPwd"
                                :aria-label="showPwd ? 'Masquer le mot de passe' : 'Afficher le mot de passe'"
                                :aria-pressed="showPwd">
                            <template x-if="!showPwd">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </template>
                            <template x-if="showPwd">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                    <line x1="1" y1="1" x2="23" y2="23"/>
                                </svg>
                            </template>
                        </button>
                    </div>
                    @error('password')
                    <div id="pwd-error" class="bs-err" role="alert">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                {{-- Se souvenir de moi --------------------------------- --}}
                <div class="flex items-center gap-2.5 mb-6 mt-4" data-fade>
                    <input id="remember_me"
                           type="checkbox"
                           name="remember"
                           class="bs-checkbox"
                           aria-label="Se souvenir de moi">
                    <label for="remember_me"
                           style="font-size:.82rem;color:#64748b;cursor:pointer;user-select:none">
                        Se souvenir de moi sur cet appareil
                    </label>
                </div>

                {{-- Bouton connexion ----------------------------------- --}}
                <div data-fade>
                    <button type="submit"
                            class="bs-btn"
                            :disabled="loading">
                        <span x-show="!loading"
                              class="flex items-center justify-center gap-2">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2.5"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                                <polyline points="10 17 15 12 10 7"/>
                                <line x1="15" y1="12" x2="3" y2="12"/>
                            </svg>
                            Se connecter
                        </span>
                        <span x-show="loading"
                              x-cloak
                              class="flex items-center justify-center gap-2">
                            <span class="bs-spinner"></span>
                            Connexion en cours…
                        </span>
                    </button>
                </div>

                {{-- Lien inscription ------------------------------------ --}}
                <div data-fade class="text-center mt-5">
                    <span style="font-size:.82rem;color:#4b5563">
                        Pas encore de compte ?
                    </span>
                    <a href="{{ route('register') }}"
                       class="bs-link"
                       style="margin-left:5px;font-weight:600;font-size:.82rem">
                        Créer un compte gratuitement →
                    </a>
                </div>

            </form>
        </div>{{-- /bs-card --}}

        {{-- Pied de page discret --}}
        <p class="text-center mt-4" style="font-size:.7rem;color:#1e293b">
            © {{ date('Y') }} BamaStages · Tous droits réservés
        </p>

    </div>{{-- /bs-card-wrap --}}

    <script>
    /* ── Particules ─────────────────────────────────────────────── */
    (function () {
        const container = document.getElementById('bs-particles');
        const count = 28;
        for (let i = 0; i < count; i++) {
            const p = document.createElement('div');
            p.className = 'particle';
            p.style.cssText = `
                left: ${Math.random() * 100}%;
                animation-duration: ${8 + Math.random() * 14}s;
                animation-delay:    ${-Math.random() * 18}s;
                width:  ${1 + Math.random() * 2.5}px;
                height: ${1 + Math.random() * 2.5}px;
                opacity: ${0.25 + Math.random() * 0.5};
            `;
            container.appendChild(p);
        }
    })();

    /* ── Animation d'entrée des champs ─────────────────────────── */
    (function () {
        const els = document.querySelectorAll('[data-fade]');
        els.forEach((el, i) => {
            setTimeout(() => el.classList.add('visible'), 120 + i * 65);
        });
    })();
    </script>

</body>
</html>
