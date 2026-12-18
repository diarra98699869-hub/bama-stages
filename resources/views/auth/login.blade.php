<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion — BamaStages</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body {
            min-height: 100dvh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f4f7ff;
            color: #0f172a;
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
        }
        body {
            display: flex;
            flex-direction: column;
            min-height: 100dvh;
        }

        /* Top bar classique */
        .auth-topbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f5;
            padding: .9rem 1.25rem;
        }
        .auth-topbar-inner {
            max-width: 1120px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .brand-link {
            display: inline-flex;
            align-items: center;
            gap: .65rem;
            text-decoration: none;
        }
        .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #1447e6;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .brand-icon img { width: 100%; height: 100%; object-fit: contain; }
        .brand-name {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 1.2rem;
            color: #0f172a;
            letter-spacing: -.3px;
        }
        .brand-name span { color: #1447e6; }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-size: .85rem;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
            padding: .45rem .85rem;
            border-radius: 8px;
            border: 1px solid #e2e8f5;
            background: #fff;
            transition: all .18s;
        }
        .back-link:hover { color: #1447e6; border-color: #1447e6; background: #eff6ff; }

        /* Main container */
        .auth-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .auth-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border: 1px solid #e2e8f5;
            border-radius: 16px;
            padding: 2.25rem 2rem;
            box-shadow: 0 10px 35px rgba(15, 23, 42, .06);
        }
        .auth-header {
            text-align: center;
            margin-bottom: 1.75rem;
        }
        .auth-logo-lg {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: #1447e6;
            padding: 7px;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 18px rgba(20, 71, 230, .2);
        }
        .auth-logo-lg img { width: 100%; height: 100%; object-fit: contain; }
        .auth-title {
            font-family: 'Poppins', sans-serif;
            font-size: 1.45rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: .35rem;
        }
        .auth-subtitle {
            font-size: .88rem;
            color: #64748b;
            line-height: 1.5;
        }

        /* Alerts */
        .auth-alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
            border-radius: 10px;
            padding: .75rem 1rem;
            font-size: .84rem;
            font-weight: 500;
            margin-bottom: 1.25rem;
        }

        /* Form */
        .form-group { margin-bottom: 1.15rem; }
        .form-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: .4rem;
            gap: .5rem;
        }
        .form-label {
            font-size: .8rem;
            font-weight: 600;
            color: #334155;
            display: block;
            margin-bottom: .4rem;
        }
        .form-label-row .form-label { margin-bottom: 0; }
        .forgot-link {
            font-size: .8rem;
            font-weight: 600;
            color: #1447e6;
            text-decoration: none;
        }
        .forgot-link:hover { text-decoration: underline; }

        .input-wrap { position: relative; }
        .input-icon {
            position: absolute;
            left: .9rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1rem;
            pointer-events: none;
        }
        .form-input {
            width: 100%;
            height: 46px;
            padding: 0 2.75rem 0 2.65rem;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-family: inherit;
            font-size: .92rem;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            transition: border-color .18s, box-shadow .18s;
        }
        .form-input::placeholder { color: #94a3b8; }
        .form-input:focus {
            border-color: #1447e6;
            box-shadow: 0 0 0 3px rgba(20, 71, 230, .12);
        }
        .form-input.is-invalid {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, .1);
        }
        .eye-btn {
            position: absolute;
            right: .35rem;
            top: 50%;
            transform: translateY(-50%);
            width: 38px;
            height: 38px;
            border: none;
            background: transparent;
            color: #64748b;
            font-size: 1.05rem;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .eye-btn:hover { color: #0f172a; background: #f1f5f9; }
        .field-error {
            color: #dc2626;
            font-size: .78rem;
            font-weight: 500;
            margin-top: .35rem;
            display: flex;
            align-items: center;
            gap: .3rem;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: .55rem;
            margin-bottom: 1.35rem;
        }
        .remember-row input[type="checkbox"] {
            width: 17px;
            height: 17px;
            accent-color: #1447e6;
            cursor: pointer;
        }
        .remember-row label {
            font-size: .84rem;
            color: #475569;
            cursor: pointer;
        }

        .submit-btn {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 10px;
            background: #1447e6;
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            font-size: .95rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            transition: background .18s, transform .12s, box-shadow .18s;
            box-shadow: 0 4px 14px rgba(20, 71, 230, .25);
        }
        .submit-btn:hover { background: #0f35b3; box-shadow: 0 6px 18px rgba(20, 71, 230, .32); }
        .submit-btn:active { transform: scale(.99); }
        .submit-btn:disabled { opacity: .65; cursor: not-allowed; }

        .auth-divider {
            margin: 1.5rem 0 1.15rem;
            border-top: 1px solid #e2e8f5;
        }
        .auth-footer-text {
            text-align: center;
            font-size: .86rem;
            color: #64748b;
        }
        .auth-footer-text a {
            color: #1447e6;
            font-weight: 700;
            text-decoration: none;
        }
        .auth-footer-text a:hover { text-decoration: underline; }

        .page-copyright {
            text-align: center;
            padding: 1rem;
            font-size: .78rem;
            color: #94a3b8;
        }

        @media (max-width: 575.98px) {
            .auth-main { padding: 1.25rem .85rem; align-items: flex-start; }
            .auth-card { padding: 1.65rem 1.25rem; border-radius: 14px; }
            .form-input { font-size: 16px !important; height: 48px; }
            .back-link span { display: none; }
        }
    </style>
</head>
<body>

    {{-- Barre supérieure classique --}}
    <header class="auth-topbar">
        <div class="auth-topbar-inner">
            <a href="{{ url('/') }}" class="brand-link">
                <div class="brand-icon">
                    <img src="{{ asset('favicon.png') }}" alt="BamaStages">
                </div>
                <span class="brand-name">Bama<span>Stages</span></span>
            </a>
            <a href="{{ url('/') }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Retour à l'accueil</span>
            </a>
        </div>
    </header>

    {{-- Carte de connexion classique --}}
    <main class="auth-main">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo-lg">
                    <img src="{{ asset('favicon.png') }}" alt="BamaStages">
                </div>
                <h1 class="auth-title">Connexion</h1>
                <p class="auth-subtitle">Accédez à votre espace stagiaire, entreprise ou administration.</p>
            </div>

            @if (session('status'))
                <div class="auth-alert-success" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Adresse email</label>
                    <div class="input-wrap">
                        <i class="bi bi-envelope input-icon"></i>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-input @error('email') is-invalid @enderror"
                               placeholder="vous@exemple.com"
                               autocomplete="username"
                               inputmode="email"
                               required
                               autofocus>
                    </div>
                    @error('email')
                        <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="form-label-row">
                        <label for="password" class="form-label">Mot de passe</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">Mot de passe oublié ?</a>
                        @endif
                    </div>
                    <div class="input-wrap">
                        <i class="bi bi-lock input-icon"></i>
                        <input id="password"
                               type="password"
                               name="password"
                               class="form-input @error('password') is-invalid @enderror"
                               placeholder="••••••••"
                               autocomplete="current-password"
                               required>
                        <button type="button" class="eye-btn" id="togglePwd" aria-label="Afficher ou masquer le mot de passe">
                            <i class="bi bi-eye" id="togglePwdIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="remember-row">
                    <input id="remember_me" type="checkbox" name="remember">
                    <label for="remember_me">Se souvenir de moi</label>
                </div>

                <button type="submit" class="submit-btn" id="submitBtn">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Se connecter</span>
                </button>
            </form>

            @if (Route::has('register'))
                <div class="auth-divider"></div>
                <p class="auth-footer-text">
                    Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a>
                </p>
            @endif
        </div>
    </main>

    <footer class="page-copyright">
        &copy; {{ date('Y') }} BamaStages Mali — Tous droits réservés.
    </footer>

    <script>
        (function () {
            const btn = document.getElementById('togglePwd');
            const input = document.getElementById('password');
            const icon = document.getElementById('togglePwdIcon');
            if (btn && input && icon) {
                btn.addEventListener('click', function () {
                    const isPwd = input.type === 'password';
                    input.type = isPwd ? 'text' : 'password';
                    icon.className = isPwd ? 'bi bi-eye-slash' : 'bi bi-eye';
                });
            }
            const form = document.getElementById('loginForm');
            const submit = document.getElementById('submitBtn');
            if (form && submit) {
                form.addEventListener('submit', function () {
                    submit.disabled = true;
                    submit.innerHTML = '<span>Connexion en cours...</span>';
                });
            }
        })();
    </script>
</body>
</html>
