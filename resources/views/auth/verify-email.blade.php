<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérifiez votre email — BamaStages</title>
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
            max-width: 490px;
            background: #ffffff;
            border: 1px solid #e2e8f5;
            border-radius: 16px;
            padding: 2.25rem 2rem;
            box-shadow: 0 10px 35px rgba(15, 23, 42, .06);
        }

        .email-icon {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1447e6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.85rem;
            margin: 0 auto 1.25rem;
        }

        h1 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.4rem;
            color: #0f172a;
            text-align: center;
            margin-bottom: .5rem;
        }
        .subtitle {
            font-size: .88rem;
            color: #64748b;
            text-align: center;
            line-height: 1.6;
            margin-bottom: 1.35rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: .8rem;
            background: #f8fafc;
            border: 1px solid #e2e8f5;
            border-radius: 12px;
            padding: .85rem 1rem;
            margin-bottom: 1.25rem;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #1447e6;
            color: #fff;
            font-weight: 700;
            font-size: .85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .email-highlight {
            display: inline-block;
            margin-top: 2px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            padding: .15rem .55rem;
            font-size: .8rem;
            font-weight: 600;
            color: #1447e6;
            word-break: break-all;
        }

        .toast-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: .75rem 1rem;
            margin-bottom: 1.25rem;
            font-size: .83rem;
            color: #15803d;
            display: flex;
            align-items: center;
            gap: .6rem;
        }

        .steps {
            background: #f8fafc;
            border: 1px solid #e2e8f5;
            border-radius: 12px;
            padding: 1rem 1.15rem;
            margin-bottom: 1.35rem;
        }
        .steps-title {
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #64748b;
            margin-bottom: .5rem;
        }
        .step {
            display: flex;
            align-items: flex-start;
            gap: .7rem;
            padding: .45rem 0;
            border-bottom: 1px solid #e2e8f5;
        }
        .step:last-child { border-bottom: none; padding-bottom: 0; }
        .step-n {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            flex-shrink: 0;
            background: #eff6ff;
            color: #1447e6;
            font-size: .7rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 1px;
        }
        .step-t { font-size: .82rem; color: #334155; line-height: 1.5; }

        .btn-resend {
            width: 100%;
            height: 48px;
            background: #1447e6;
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: .92rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background .18s, box-shadow .18s;
            box-shadow: 0 4px 14px rgba(20, 71, 230, .25);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
        }
        .btn-resend:hover { background: #0f35b3; }
        .btn-resend:disabled { opacity: .65; cursor: not-allowed; }

        .resend-timer {
            font-size: .78rem;
            color: #64748b;
            text-align: center;
            margin-top: .5rem;
            min-height: 1.15rem;
        }

        .auth-divider {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin: 1rem 0;
        }
        .auth-divider::before, .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f5;
        }
        .auth-divider span { font-size: .75rem; color: #94a3b8; }

        .btn-logout {
            width: 100%;
            height: 44px;
            background: #fff1f2;
            color: #be123c;
            font-family: inherit;
            font-weight: 600;
            font-size: .86rem;
            border: 1px solid #fecdd3;
            border-radius: 10px;
            cursor: pointer;
            transition: all .18s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
        }
        .btn-logout:hover { background: #ffe4e6; color: #9f1239; }

        .support-note {
            text-align: center;
            font-size: .78rem;
            color: #64748b;
            margin-top: 1.25rem;
            line-height: 1.6;
        }
        .support-note a { color: #1447e6; font-weight: 600; text-decoration: none; }
        .support-note a:hover { text-decoration: underline; }

        .page-copyright {
            text-align: center;
            padding: 1rem;
            font-size: .78rem;
            color: #94a3b8;
        }

        @media (max-width: 575.98px) {
            .auth-main { padding: 1.25rem .85rem; align-items: flex-start; }
            .auth-card { padding: 1.5rem 1.2rem; border-radius: 14px; }
            .back-link span { display: none; }
        }
    </style>
</head>
<body>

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

    <main class="auth-main">
        <div class="auth-card">
            <div class="email-icon">
                <i class="bi bi-envelope-check-fill"></i>
            </div>

            <h1>Vérifiez votre adresse email</h1>

            <p class="subtitle">
                Nous avons envoyé un lien de vérification à votre adresse email.
                Cliquez sur ce lien pour activer votre compte et accéder à votre espace.
            </p>

            <div class="user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
                </div>
                <div style="min-width:0">
                    <div style="font-weight:700;font-size:.88rem;color:#0f172a">
                        {{ Auth::user()->name }}
                    </div>
                    <div class="email-highlight">{{ Auth::user()->email }}</div>
                </div>
            </div>

            @if(session('status') == 'verification-link-sent')
                <div class="toast-success" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>
                        <strong>Email envoyé !</strong> Vérifiez votre boîte de réception
                        et vos spams si vous ne le trouvez pas.
                    </span>
                </div>
            @endif

            <div class="steps">
                <div class="steps-title">Comment vérifier ?</div>
                @foreach([
                    ['Ouvrez votre boîte email sur', '<strong>' . e(Auth::user()->email) . '</strong>'],
                    ['Cherchez l\'email de BamaStages', 'Objet : "Vérifiez votre adresse email"'],
                    ['Cliquez sur le bouton', '<strong>Vérifier mon adresse email</strong>'],
                    ['Vous serez redirigé', 'vers votre tableau de bord automatiquement'],
                ] as [$title, $desc])
                <div class="step">
                    <div class="step-n">{{ $loop->index + 1 }}</div>
                    <div class="step-t">{{ $title }} — {!! $desc !!}</div>
                </div>
                @endforeach
            </div>

            <form method="POST" action="{{ route('verification.send') }}" id="resend-form">
                @csrf
                <button type="submit" class="btn-resend" id="resend-btn">
                    <i class="bi bi-send-fill"></i>
                    Renvoyer le lien de vérification
                </button>
            </form>
            <div class="resend-timer" id="timer-msg"></div>

            <div class="auth-divider"><span>ou</span></div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-left"></i>
                    Se déconnecter et changer de compte
                </button>
            </form>

            <p class="support-note">
                Un problème ? Contactez-nous à
                <a href="mailto:assistant@bama-stages.danayaplus.com">assistant@bama-stages.danayaplus.com</a>
            </p>
        </div>
    </main>

    <footer class="page-copyright">
        &copy; {{ date('Y') }} BamaStages Mali — Tous droits réservés.
    </footer>

    <script>
    function startTimer(btn) {
        const timerEl = document.getElementById('timer-msg');
        let seconds = 60;

        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Email envoyé…';

        const interval = setInterval(() => {
            seconds--;
            timerEl.textContent = `Vous pourrez renvoyer un lien dans ${seconds}s`;

            if (seconds <= 0) {
                clearInterval(interval);
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-send-fill"></i> Renvoyer le lien de vérification';
                timerEl.textContent = '';
            }
        }, 1000);
    }

    @if(session('status') == 'verification-link-sent')
        document.addEventListener('DOMContentLoaded', () => {
            startTimer(document.getElementById('resend-btn'));
        });
    @endif
    </script>
</body>
</html>
