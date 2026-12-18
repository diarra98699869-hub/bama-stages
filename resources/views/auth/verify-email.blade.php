<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérifiez votre email — BamaStages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html,body{height:100%}
        body {
            font-family:'Inter',sans-serif;
            background: linear-gradient(135deg,#0f172a 0%,#1e1b4b 50%,#0f172a 100%);
            min-height:100vh;
            display:flex;align-items:center;justify-content:center;
            padding:1.5rem;
            color:#f1f5f9;
        }

        /* Orbes */
        .orb { position:fixed;border-radius:50%;filter:blur(90px);opacity:.35;pointer-events:none }
        .orb-1 { width:450px;height:450px;background:#1d4ed8;top:-120px;left:-100px }
        .orb-2 { width:380px;height:380px;background:#7c3aed;bottom:-100px;right:-80px }

        /* Carte */
        .card {
            position:relative;z-index:10;
            background:rgba(255,255,255,.06);
            backdrop-filter:blur(24px);
            -webkit-backdrop-filter:blur(24px);
            border:1px solid rgba(255,255,255,.1);
            border-radius:24px;
            padding:2.75rem 2.25rem;
            max-width:500px;width:100%;
            box-shadow:0 32px 64px rgba(0,0,0,.4);
        }

        /* Icône email animée */
        .email-icon {
            width:80px;height:80px;border-radius:50%;
            background:linear-gradient(135deg,#2563eb,#3b82f6);
            display:flex;align-items:center;justify-content:center;
            font-size:2.2rem;color:#fff;
            margin:0 auto 1.5rem;
            box-shadow:0 8px 32px rgba(37,99,235,.5);
            animation:iconPulse 3s ease-in-out infinite;
        }
        @keyframes iconPulse {
            0%,100% { box-shadow:0 8px 32px rgba(37,99,235,.4);transform:scale(1) }
            50%      { box-shadow:0 8px 48px rgba(37,99,235,.7);transform:scale(1.04) }
        }

        /* Typography */
        h1 {
            font-family:'Poppins',sans-serif;font-weight:800;
            font-size:1.55rem;color:#f1f5f9;
            text-align:center;margin-bottom:.5rem;
        }
        .subtitle {
            font-size:.9rem;color:#94a3b8;text-align:center;
            line-height:1.7;margin-bottom:1.75rem;
        }
        .email-highlight {
            background:rgba(37,99,235,.15);border:1px solid rgba(37,99,235,.3);
            border-radius:8px;padding:.4rem .85rem;
            font-size:.85rem;font-weight:600;color:#93c5fd;
            display:inline-block;margin-top:.25rem;
        }

        /* Étapes */
        .steps {
            background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.08);
            border-radius:14px;padding:1.25rem 1.4rem;margin-bottom:1.75rem;
        }
        .step {
            display:flex;align-items:flex-start;gap:.75rem;
            padding:.55rem 0;
            border-bottom:1px solid rgba(255,255,255,.06);
        }
        .step:last-child{border-bottom:none}
        .step-n {
            width:24px;height:24px;border-radius:50%;flex-shrink:0;
            background:rgba(37,99,235,.3);color:#93c5fd;
            font-size:.68rem;font-weight:700;
            display:flex;align-items:center;justify-content:center;
        }
        .step-t { font-size:.82rem;color:#cbd5e1;line-height:1.55 }

        /* Bouton renvoyer */
        .btn-resend {
            width:100%;padding:.8rem;
            background:linear-gradient(135deg,#2563eb,#3b82f6);
            color:#fff;font-family:'Inter',sans-serif;font-weight:700;
            font-size:.9rem;border:none;border-radius:12px;cursor:pointer;
            transition:all .2s;box-shadow:0 4px 16px rgba(37,99,235,.35);
            display:flex;align-items:center;justify-content:center;gap:.5rem;
            text-decoration:none;margin-bottom:.75rem;
        }
        .btn-resend:hover {
            transform:translateY(-1px);
            box-shadow:0 8px 24px rgba(37,99,235,.5);
        }
        .btn-resend:disabled {
            opacity:.6;cursor:not-allowed;transform:none;
        }

        /* Bouton déconnexion */
        .btn-logout {
            width:100%;padding:.65rem;
            background:rgba(239,68,68,.1);color:#fca5a5;
            font-family:'Inter',sans-serif;font-weight:600;font-size:.85rem;
            border:1px solid rgba(239,68,68,.2);border-radius:10px;
            cursor:pointer;transition:all .2s;
            display:flex;align-items:center;justify-content:center;gap:.5rem;
            text-decoration:none;
        }
        .btn-logout:hover { background:rgba(239,68,68,.2);color:#f87171 }

        /* Toast succès */
        .toast-success {
            background:rgba(22,163,74,.12);border:1px solid rgba(22,163,74,.3);
            border-radius:10px;padding:.8rem 1rem;margin-bottom:1.25rem;
            font-size:.82rem;color:#86efac;
            display:flex;align-items:center;gap:.6rem;
            animation:fadeIn .35s ease;
        }
        @keyframes fadeIn { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:translateY(0)} }

        /* Timer */
        .resend-timer {
            font-size:.75rem;color:#64748b;text-align:center;
            margin-top:.4rem;min-height:1.2rem;
        }

        /* Info utilisateur */
        .user-info {
            display:flex;align-items:center;gap:.75rem;
            background:rgba(255,255,255,.05);border-radius:12px;
            padding:.9rem 1.1rem;margin-bottom:1.5rem;
        }
        .user-avatar {
            width:40px;height:40px;border-radius:50%;
            background:linear-gradient(135deg,#2563eb,#60a5fa);
            color:#fff;font-weight:700;font-size:.85rem;
            display:flex;align-items:center;justify-content:center;flex-shrink:0;
        }
    </style>
</head>
<body>

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<div class="card">

    {{-- Logo --}}
    <div style="text-align:center;margin-bottom:1.5rem">
        <div style="display:inline-flex;align-items:center;gap:.6rem">
            <div style="width:36px;height:36px;background:linear-gradient(135deg,#e11d48,#f43f5e);border-radius:9px;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:.85rem;color:#fff">BS</div>
            <span style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.1rem;color:#f1f5f9">Bama<span style="color:#f43f5e">Stages</span></span>
        </div>
    </div>

    {{-- Icône --}}
    <div class="email-icon">
        <i class="bi bi-envelope-check-fill"></i>
    </div>

    {{-- Titre --}}
    <h1>Vérifiez votre email</h1>

    {{-- Infos utilisateur --}}
    <div class="user-info">
        <div class="user-avatar">
            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
        </div>
        <div>
            <div style="font-weight:600;font-size:.88rem;color:#f1f5f9">
                {{ Auth::user()->name }}
            </div>
            <div class="email-highlight">{{ Auth::user()->email }}</div>
        </div>
    </div>

    <p class="subtitle">
        Nous avons envoyé un lien de vérification à votre adresse email.
        Cliquez sur ce lien pour activer votre compte et accéder à votre espace.
    </p>

    {{-- Toast succès si lien renvoyé --}}
    @if(session('status') == 'verification-link-sent')
    <div class="toast-success">
        <i class="bi bi-check-circle-fill"></i>
        <span>
            <strong>Email envoyé !</strong> Vérifiez votre boîte de réception
            et vos spams si vous ne le trouvez pas.
        </span>
    </div>
    @endif

    {{-- Étapes --}}
    <div class="steps">
        <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#475569;margin-bottom:.6rem">
            Comment vérifier ?
        </div>
        @foreach([
            ['Ouvrez votre boîte email sur', '<strong>' . Auth::user()->email . '</strong>'],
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

    {{-- Bouton renvoyer --}}
    <form method="POST" action="{{ route('verification.send') }}" id="resend-form">
        @csrf
        <button type="submit"
                class="btn-resend"
                id="resend-btn"
                onclick="startTimer(this)">
            <i class="bi bi-send-fill"></i>
            Renvoyer le lien de vérification
        </button>
    </form>
    <div class="resend-timer" id="timer-msg"></div>

    {{-- Séparateur --}}
    <div style="display:flex;align-items:center;gap:.75rem;margin:1.25rem 0">
        <div style="flex:1;height:1px;background:rgba(255,255,255,.08)"></div>
        <span style="font-size:.72rem;color:#475569">ou</span>
        <div style="flex:1;height:1px;background:rgba(255,255,255,.08)"></div>
    </div>

    {{-- Bouton déconnexion --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-logout">
            <i class="bi bi-box-arrow-left"></i>
            Se déconnecter et changer de compte
        </button>
    </form>

    {{-- Pied de page --}}
    <p style="text-align:center;font-size:.72rem;color:#334155;margin-top:1.5rem;line-height:1.6">
        Un problème ? Contactez-nous à
        <a href="mailto:bamastages2@gmail.com" style="color:#60a5fa;text-decoration:none">bamastages2@gmail.com</a><br>
        © {{ date('Y') }} BamaStages · Tous droits réservés
    </p>

</div>

<script>
/**
 * Démarre un compteur de 60 secondes après l'envoi pour éviter le spam.
 * Désactive le bouton pendant le délai.
 */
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

// Si le statut indique que l'email a été renvoyé, démarrer le timer auto
@if(session('status') == 'verification-link-sent')
    document.addEventListener('DOMContentLoaded', () => {
        startTimer(document.getElementById('resend-btn'));
    });
@endif
</script>

</body>
</html>
