<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Vérification par code OTP — BamaStages</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <x-pwa-head />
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
            max-width: 470px;
            background: #ffffff;
            border: 1px solid #e2e8f5;
            border-radius: 16px;
            padding: 2.25rem 2rem;
            box-shadow: 0 10px 35px rgba(15, 23, 42, .06);
        }

        .email-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1447e6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin: 0 auto 1.15rem;
        }

        h1 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.4rem;
            color: #0f172a;
            text-align: center;
            margin-bottom: .45rem;
        }
        .subtitle {
            font-size: .88rem;
            color: #64748b;
            text-align: center;
            line-height: 1.6;
            margin-bottom: 1.25rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: .8rem;
            background: #f8fafc;
            border: 1px solid #e2e8f5;
            border-radius: 12px;
            padding: .8rem 1rem;
            margin-bottom: 1.35rem;
        }
        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #1447e6;
            color: #fff;
            font-weight: 700;
            font-size: .82rem;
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
            padding: .12rem .5rem;
            font-size: .78rem;
            font-weight: 600;
            color: #1447e6;
            word-break: break-all;
        }

        .toast-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: .75rem .95rem;
            margin-bottom: 1.15rem;
            font-size: .82rem;
            color: #15803d;
            display: flex;
            align-items: center;
            gap: .55rem;
        }
        .toast-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: .75rem .95rem;
            margin-bottom: 1.15rem;
            font-size: .82rem;
            color: #dc2626;
            display: flex;
            align-items: center;
            gap: .55rem;
        }

        /* 6 cases OTP */
        .otp-label {
            display: block;
            text-align: center;
            font-size: .8rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: .7rem;
        }
        .otp-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: .5rem;
            margin-bottom: 1.25rem;
        }
        .otp-box {
            width: 100%;
            height: 54px;
            border: 1.5px solid #cbd5e1;
            border-radius: 11px;
            text-align: center;
            font-family: 'Poppins', monospace;
            font-size: 1.45rem;
            font-weight: 700;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        .otp-box:focus {
            border-color: #1447e6;
            background: #eff6ff;
            box-shadow: 0 0 0 3px rgba(20, 71, 230, .14);
        }
        .otp-box.is-invalid {
            border-color: #ef4444;
        }

        .btn-verify {
            width: 100%;
            height: 48px;
            background: #1447e6;
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: .95rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background .18s, box-shadow .18s;
            box-shadow: 0 4px 14px rgba(20, 71, 230, .25);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            margin-bottom: .75rem;
        }
        .btn-verify:hover { background: #0f35b3; }
        .btn-verify:disabled { opacity: .65; cursor: not-allowed; }

        .btn-resend {
            width: 100%;
            height: 44px;
            background: #f8fafc;
            color: #1447e6;
            font-family: inherit;
            font-weight: 600;
            font-size: .86rem;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            cursor: pointer;
            transition: all .18s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
        }
        .btn-resend:hover { background: #eff6ff; border-color: #1447e6; }
        .btn-resend:disabled { opacity: .6; cursor: not-allowed; }

        .resend-timer {
            font-size: .78rem;
            color: #64748b;
            text-align: center;
            margin-top: .45rem;
            min-height: 1.15rem;
        }

        .auth-divider {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin: .9rem 0;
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
            height: 42px;
            background: #fff1f2;
            color: #be123c;
            font-family: inherit;
            font-weight: 600;
            font-size: .84rem;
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
            font-size: .76rem;
            color: #64748b;
            margin-top: 1.15rem;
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
            .auth-card { padding: 1.5rem 1.15rem; border-radius: 14px; }
            .otp-grid { gap: .38rem; }
            .otp-box { height: 50px; font-size: 1.35rem; }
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
                <i class="bi bi-shield-lock-fill"></i>
            </div>

            <h1>Vérifiez votre email</h1>

            <p class="subtitle">
                Entrez le <strong>code OTP à 6 chiffres</strong> envoyé à votre adresse email (valable 15 minutes).
            </p>

            <div class="user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
                </div>
                <div style="min-width:0">
                    <div style="font-weight:700;font-size:.86rem;color:#0f172a">
                        {{ Auth::user()->name }}
                    </div>
                    <div class="email-highlight">{{ Auth::user()->email }}</div>
                </div>
            </div>

            @if(session('status') == 'verification-link-sent')
                <div class="toast-success" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>
                        <strong>Nouveau code OTP envoyé !</strong> Vérifiez votre boîte de réception et vos spams.
                    </span>
                </div>
            @endif

            @error('otp')
                <div class="toast-error" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ $message }}</span>
                </div>
            @enderror

            {{-- Formulaire de vérification OTP --}}
            <form method="POST" action="{{ route('verification.verify.otp') }}" id="otpForm">
                @csrf
                <input type="hidden" name="otp" id="otpFull">

                <label class="otp-label" for="otp-0">Code de vérification à 6 chiffres</label>
                <div class="otp-grid" id="otpGrid">
                    @for($i = 0; $i < 6; $i++)
                    <input type="text"
                           id="otp-{{ $i }}"
                           class="otp-box @error('otp') is-invalid @enderror"
                           inputmode="numeric"
                           pattern="[0-9]*"
                           maxlength="1"
                           autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                           aria-label="Chiffre {{ $i + 1 }} du code OTP"
                           {{ $i === 0 ? 'autofocus' : '' }}>
                    @endfor
                </div>

                <button type="submit" class="btn-verify" id="verifyBtn">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Vérifier mon compte</span>
                </button>
            </form>

            {{-- Renvoyer un nouveau code OTP --}}
            <form method="POST" action="{{ route('verification.send') }}" id="resend-form">
                @csrf
                <button type="submit" class="btn-resend" id="resend-btn">
                    <i class="bi bi-arrow-clockwise"></i>
                    Renvoyer un nouveau code OTP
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
    (function () {
        const boxes = Array.from(document.querySelectorAll('.otp-box'));
        const otpFull = document.getElementById('otpFull');
        const form = document.getElementById('otpForm');
        const verifyBtn = document.getElementById('verifyBtn');

        function syncOtp() {
            otpFull.value = boxes.map(b => b.value).join('');
        }

        boxes.forEach((box, idx) => {
            box.addEventListener('input', (e) => {
                const digits = e.target.value.replace(/\D/g, '');
                if (digits.length > 1) {
                    digits.slice(0, 6).split('').forEach((d, i) => {
                        if (boxes[i]) boxes[i].value = d;
                    });
                    syncOtp();
                    const nextIdx = Math.min(digits.length, 5);
                    boxes[nextIdx].focus();
                    return;
                }
                e.target.value = digits;
                syncOtp();
                if (digits && idx < boxes.length - 1) {
                    boxes[idx + 1].focus();
                }
            });

            box.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !box.value && idx > 0) {
                    boxes[idx - 1].focus();
                    boxes[idx - 1].value = '';
                    syncOtp();
                }
            });

            box.addEventListener('paste', (e) => {
                e.preventDefault();
                const text = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                text.split('').forEach((d, i) => {
                    if (boxes[i]) boxes[i].value = d;
                });
                syncOtp();
                if (text.length > 0) {
                    boxes[Math.min(text.length - 1, 5)].focus();
                }
            });
        });

        form.addEventListener('submit', () => {
            syncOtp();
            verifyBtn.disabled = true;
            verifyBtn.innerHTML = '<span>Vérification en cours...</span>';
        });
    })();

    function startTimer(btn) {
        const timerEl = document.getElementById('timer-msg');
        let seconds = 60;

        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Nouveau code envoyé…';

        const interval = setInterval(() => {
            seconds--;
            timerEl.textContent = `Vous pourrez demander un nouveau code dans ${seconds}s`;

            if (seconds <= 0) {
                clearInterval(interval);
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-arrow-clockwise"></i> Renvoyer un nouveau code OTP';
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
    <x-pwa-install />
</body>
</html>
