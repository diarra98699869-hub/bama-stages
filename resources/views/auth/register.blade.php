<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inscription — BamaStages</title>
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
            overflow: hidden;
            flex-shrink: 0;
        }
        .brand-icon img { width: 100%; height: 100%; object-fit: cover; display: block; }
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
            max-width: 500px;
            background: #ffffff;
            border: 1px solid #e2e8f5;
            border-radius: 16px;
            padding: 2.25rem 2rem;
            box-shadow: 0 10px 35px rgba(15, 23, 42, .06);
        }
        .auth-header {
            text-align: center;
            margin-bottom: 1.65rem;
        }
        .auth-logo-lg {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            margin: 0 auto .9rem;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(15, 23, 42, .12);
        }
        .auth-logo-lg img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .auth-title {
            font-family: 'Poppins', sans-serif;
            font-size: 1.45rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: .3rem;
        }
        .auth-subtitle {
            font-size: .88rem;
            color: #64748b;
            line-height: 1.5;
        }

        /* Role selector */
        .form-group { margin-bottom: 1.1rem; }
        .form-label {
            font-size: .8rem;
            font-weight: 600;
            color: #334155;
            display: block;
            margin-bottom: .45rem;
        }
        .role-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: .65rem;
            margin-bottom: .65rem;
        }
        .role-card {
            display: flex;
            align-items: center;
            gap: .7rem;
            padding: .75rem .85rem;
            border: 1.5px solid #e2e8f5;
            border-radius: 11px;
            background: #f8fafc;
            cursor: pointer;
            transition: all .18s;
            text-align: left;
            width: 100%;
            font-family: inherit;
        }
        .role-card:hover {
            border-color: #93c5fd;
            background: #eff6ff;
        }
        .role-card.selected {
            border-color: #1447e6;
            background: #eff6ff;
            box-shadow: 0 0 0 3px rgba(20, 71, 230, .12);
        }
        .role-card.role-admin.selected {
            border-color: #e11d48;
            background: #fff1f2;
            box-shadow: 0 0 0 3px rgba(225, 29, 72, .12);
        }
        .role-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .role-title {
            font-size: .85rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
        }
        .role-desc {
            font-size: .73rem;
            color: #64748b;
            margin-top: 2px;
        }
        .role-badge {
            margin-left: auto;
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            background: #fef3c7;
            border: 1px solid #fde68a;
            color: #b45309;
            border-radius: 99px;
            padding: .18rem .6rem;
            font-size: .68rem;
            font-weight: 700;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .admin-notice {
            display: none;
            margin-top: .65rem;
            padding: .75rem .9rem;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 10px;
            color: #92400e;
            font-size: .79rem;
            line-height: 1.55;
            gap: .55rem;
            align-items: flex-start;
        }
        .admin-notice.show { display: flex; }

        /* Inputs */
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

        /* Password strength */
        .pwd-strength-wrap {
            display: none;
            margin-top: .45rem;
        }
        .pwd-strength-track {
            height: 4px;
            border-radius: 99px;
            background: #e2e8f0;
            overflow: hidden;
        }
        .pwd-strength-bar {
            height: 100%;
            width: 0%;
            border-radius: 99px;
            transition: width .25s ease, background .25s ease;
        }
        .pwd-strength-label {
            font-size: .72rem;
            font-weight: 600;
            text-align: right;
            margin-top: 3px;
        }

        /* Terms */
        .terms-row {
            display: flex;
            align-items: flex-start;
            gap: .55rem;
            margin: 1.15rem 0 1.35rem;
        }
        .terms-row input[type="checkbox"] {
            width: 17px;
            height: 17px;
            margin-top: 2px;
            accent-color: #1447e6;
            cursor: pointer;
            flex-shrink: 0;
        }
        .terms-row label {
            font-size: .81rem;
            color: #475569;
            line-height: 1.5;
            cursor: pointer;
        }
        .terms-row a {
            color: #1447e6;
            font-weight: 600;
            text-decoration: none;
        }
        .terms-row a:hover { text-decoration: underline; }

        /* Submit */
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
            .auth-card { padding: 1.5rem 1.2rem; border-radius: 14px; }
            .role-grid { grid-template-columns: 1fr; }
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

    {{-- Carte d'inscription classique --}}
    <main class="auth-main">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo-lg">
                    <img src="{{ asset('favicon.png') }}" alt="BamaStages">
                </div>
                <h1 class="auth-title">Créer un compte</h1>
                <p class="auth-subtitle">Rejoignez BamaStages gratuitement et démarrez dès aujourd'hui.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf

                {{-- Choix du rôle --}}
                @php $selectedRole = old('role_user', 'Stagiaire'); @endphp
                <div class="form-group">
                    <label class="form-label">Je suis</label>
                    <input type="hidden" name="role_user" id="roleUserInput" value="{{ $selectedRole }}">

                    <div class="role-grid">
                        <button type="button"
                                class="role-card {{ $selectedRole === 'Stagiaire' ? 'selected' : '' }}"
                                data-role="Stagiaire">
                            <div class="role-icon" style="background:#eff6ff;color:#1447e6">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                            <div>
                                <div class="role-title">Stagiaire</div>
                                <div class="role-desc">Cherche un stage</div>
                            </div>
                        </button>

                        <button type="button"
                                class="role-card {{ $selectedRole === 'Entreprise' ? 'selected' : '' }}"
                                data-role="Entreprise">
                            <div class="role-icon" style="background:#fff7ed;color:#ea580c">
                                <i class="bi bi-building-fill"></i>
                            </div>
                            <div>
                                <div class="role-title">Entreprise</div>
                                <div class="role-desc">Publie des offres</div>
                            </div>
                        </button>
                    </div>

                    <button type="button"
                            class="role-card role-admin {{ $selectedRole === 'Administrateur' ? 'selected' : '' }}"
                            data-role="Administrateur">
                        <div class="role-icon" style="background:#fff1f2;color:#e11d48">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <div>
                            <div class="role-title">Administrateur</div>
                            <div class="role-desc">Gère la plateforme</div>
                        </div>
                        <span class="role-badge">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            Validation requise
                        </span>
                    </button>

                    <div id="adminNotice" class="admin-notice {{ $selectedRole === 'Administrateur' ? 'show' : '' }}">
                        <i class="bi bi-info-circle-fill" style="color:#d97706;font-size:1rem;flex-shrink:0;margin-top:1px"></i>
                        <div>
                            <strong>Demande en attente de validation :</strong>
                            Votre compte sera créé mais l'accès au panneau d'administration nécessitera l'approbation du Super Administrateur.
                        </div>
                    </div>

                    @error('role_user')
                        <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                {{-- Nom complet --}}
                <div class="form-group">
                    <label for="name" class="form-label">Nom complet</label>
                    <div class="input-wrap">
                        <i class="bi bi-person input-icon"></i>
                        <input id="name"
                               type="text"
                               name="name"
                               value="{{ old('name') }}"
                               class="form-input @error('name') is-invalid @enderror"
                               placeholder="Mamadou Coulibaly"
                               autocomplete="name"
                               required
                               autofocus>
                    </div>
                    @error('name')
                        <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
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
                               autocomplete="email"
                               inputmode="email"
                               required>
                    </div>
                    @error('email')
                        <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                {{-- Mot de passe --}}
                <div class="form-group">
                    <label for="password" class="form-label">Mot de passe</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock input-icon"></i>
                        <input id="password"
                               type="password"
                               name="password"
                               class="form-input @error('password') is-invalid @enderror"
                               placeholder="Min. 8 caractères"
                               autocomplete="new-password"
                               required>
                        <button type="button" class="eye-btn" data-toggle-pwd="password" aria-label="Afficher ou masquer le mot de passe">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="pwd-strength-wrap" id="pwdStrengthWrap">
                        <div class="pwd-strength-track">
                            <div class="pwd-strength-bar" id="pwdStrengthBar"></div>
                        </div>
                        <div class="pwd-strength-label" id="pwdStrengthLabel"></div>
                    </div>
                    @error('password')
                        <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                {{-- Confirmation mot de passe --}}
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                    <div class="input-wrap">
                        <i class="bi bi-shield-check input-icon"></i>
                        <input id="password_confirmation"
                               type="password"
                               name="password_confirmation"
                               class="form-input @error('password_confirmation') is-invalid @enderror"
                               placeholder="Répétez votre mot de passe"
                               autocomplete="new-password"
                               required>
                        <button type="button" class="eye-btn" data-toggle-pwd="password_confirmation" aria-label="Afficher ou masquer la confirmation">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                {{-- CGU --}}
                <div class="terms-row">
                    <input id="terms" type="checkbox" required>
                    <label for="terms">
                        J'accepte les <a href="{{ url('/') }}#why">conditions d'utilisation</a> et la
                        <a href="{{ url('/') }}#why">politique de confidentialité</a> de BamaStages.
                    </label>
                </div>

                <button type="submit" class="submit-btn" id="submitBtn">
                    <i class="bi bi-person-plus-fill"></i>
                    <span>Créer mon compte</span>
                </button>
            </form>

            <div class="auth-divider"></div>
            <p class="auth-footer-text">
                Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a>
            </p>
        </div>
    </main>

    <footer class="page-copyright">
        &copy; {{ date('Y') }} BamaStages Mali — Tous droits réservés.
    </footer>

    <script>
        (function () {
            // Sélection de rôle
            const roleInput = document.getElementById('roleUserInput');
            const adminNotice = document.getElementById('adminNotice');
            const roleCards = document.querySelectorAll('.role-card[data-role]');
            roleCards.forEach(function (card) {
                card.addEventListener('click', function () {
                    const role = card.getAttribute('data-role');
                    roleInput.value = role;
                    roleCards.forEach(c => c.classList.remove('selected'));
                    card.classList.add('selected');
                    if (adminNotice) {
                        adminNotice.classList.toggle('show', role === 'Administrateur');
                    }
                });
            });

            // Afficher / masquer les mots de passe
            document.querySelectorAll('[data-toggle-pwd]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const target = document.getElementById(btn.getAttribute('data-toggle-pwd'));
                    const icon = btn.querySelector('i');
                    if (!target || !icon) return;
                    const isPwd = target.type === 'password';
                    target.type = isPwd ? 'text' : 'password';
                    icon.className = isPwd ? 'bi bi-eye-slash' : 'bi bi-eye';
                });
            });

            // Indicateur de force du mot de passe
            const pwdInput = document.getElementById('password');
            const strengthWrap = document.getElementById('pwdStrengthWrap');
            const strengthBar = document.getElementById('pwdStrengthBar');
            const strengthLabel = document.getElementById('pwdStrengthLabel');
            if (pwdInput && strengthWrap && strengthBar && strengthLabel) {
                pwdInput.addEventListener('input', function () {
                    const v = pwdInput.value;
                    if (!v.length) {
                        strengthWrap.style.display = 'none';
                        return;
                    }
                    strengthWrap.style.display = 'block';
                    let s = 0;
                    if (v.length >= 8) s++;
                    if (/[A-Z]/.test(v)) s++;
                    if (/[0-9]/.test(v)) s++;
                    if (/[^A-Za-z0-9]/.test(v)) s++;
                    const labels = ['', 'Faible', 'Moyen', 'Bon', 'Fort'];
                    const colors = ['', '#ef4444', '#f97316', '#eab308', '#16a34a'];
                    const widths = ['0%', '25%', '50%', '75%', '100%'];
                    strengthBar.style.width = widths[s] || '0%';
                    strengthBar.style.background = colors[s] || '#ef4444';
                    strengthLabel.textContent = labels[s] || '';
                    strengthLabel.style.color = colors[s] || '#ef4444';
                });
            }

            // Anti double-soumission
            const form = document.getElementById('registerForm');
            const submit = document.getElementById('submitBtn');
            if (form && submit) {
                form.addEventListener('submit', function () {
                    submit.disabled = true;
                    submit.innerHTML = '<span>Création en cours...</span>';
                });
            }
        })();
    </script>
</body>
</html>
