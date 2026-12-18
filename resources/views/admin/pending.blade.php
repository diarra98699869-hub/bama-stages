<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande en attente — BamaStages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html,body{height:100%}
        body {
            font-family:'Inter',sans-serif;
            background:linear-gradient(135deg,#0f172a 0%,#1e1b4b 50%,#0f172a 100%);
            min-height:100vh;
            display:flex;align-items:center;justify-content:center;
            padding:1.5rem;
            color:#f1f5f9;
        }

        /* Orbes d'arrière-plan */
        .orb {
            position:fixed;border-radius:50%;filter:blur(80px);opacity:.35;
            pointer-events:none;
        }
        .orb-1{width:400px;height:400px;background:#4338ca;top:-100px;left:-100px}
        .orb-2{width:350px;height:350px;background:#7c3aed;bottom:-80px;right:-60px}

        /* Carte principale */
        .card {
            position:relative;z-index:10;
            background:rgba(255,255,255,.06);
            backdrop-filter:blur(24px);
            border:1px solid rgba(255,255,255,.1);
            border-radius:24px;
            padding:3rem 2.5rem;
            max-width:520px;width:100%;
            text-align:center;
            box-shadow:0 32px 64px rgba(0,0,0,.4);
        }

        /* Icône animée */
        .icon-wrap {
            width:80px;height:80px;border-radius:50%;
            background:linear-gradient(135deg,#f59e0b,#f97316);
            display:flex;align-items:center;justify-content:center;
            font-size:2.2rem;color:#fff;
            margin:0 auto 1.5rem;
            box-shadow:0 8px 32px rgba(245,158,11,.4);
            animation:pulse 2.5s ease-in-out infinite;
        }
        @keyframes pulse {
            0%,100%{box-shadow:0 8px 32px rgba(245,158,11,.4)}
            50%{box-shadow:0 8px 48px rgba(245,158,11,.7)}
        }

        h1 {
            font-family:'Poppins',sans-serif;
            font-weight:800;font-size:1.65rem;
            color:#f1f5f9;margin-bottom:.5rem;
        }

        .subtitle {
            font-size:.95rem;color:#94a3b8;
            line-height:1.7;margin-bottom:2rem;
        }

        /* Étapes */
        .steps {
            background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.08);
            border-radius:16px;padding:1.5rem;
            text-align:left;margin-bottom:2rem;
        }
        .step {
            display:flex;align-items:flex-start;gap:.85rem;
            padding:.65rem 0;
            border-bottom:1px solid rgba(255,255,255,.06);
        }
        .step:last-child{border-bottom:none}
        .step-num {
            width:28px;height:28px;border-radius:50%;flex-shrink:0;
            display:flex;align-items:center;justify-content:center;
            font-size:.75rem;font-weight:700;color:#fff;
        }
        .step-text{font-size:.85rem;color:#cbd5e1;line-height:1.6}

        /* Badge statut */
        .status-badge {
            display:inline-flex;align-items:center;gap:.5rem;
            background:rgba(245,158,11,.12);
            border:1px solid rgba(245,158,11,.3);
            border-radius:99px;padding:.45rem 1.1rem;
            font-size:.8rem;font-weight:700;color:#fbbf24;
            margin-bottom:2rem;
        }
        .status-dot {
            width:8px;height:8px;border-radius:50%;background:#f59e0b;
            animation:blink 1.5s ease-in-out infinite;
        }
        @keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}

        /* Info utilisateur */
        .user-info {
            display:flex;align-items:center;gap:.85rem;
            background:rgba(255,255,255,.05);
            border-radius:12px;padding:1rem 1.25rem;
            margin-bottom:2rem;text-align:left;
        }
        .user-avatar {
            width:44px;height:44px;border-radius:50%;
            background:linear-gradient(135deg,#e11d48,#f87171);
            display:flex;align-items:center;justify-content:center;
            font-weight:800;font-size:1rem;color:#fff;flex-shrink:0;
        }

        /* Boutons */
        .btn {
            display:inline-flex;align-items:center;gap:.5rem;
            font-family:'Inter',sans-serif;font-weight:600;font-size:.875rem;
            border-radius:12px;padding:.65rem 1.4rem;
            border:none;cursor:pointer;transition:all .2s;
            text-decoration:none;
        }
        .btn-logout {
            background:rgba(239,68,68,.15);color:#f87171;
            border:1px solid rgba(239,68,68,.25);width:100%;
            justify-content:center;
        }
        .btn-logout:hover{background:rgba(239,68,68,.25);color:#fca5a5}

        .footer-note {
            margin-top:1.5rem;font-size:.75rem;color:#475569;
            line-height:1.6;
        }
        .footer-note a{color:#818cf8;text-decoration:none}
        .footer-note a:hover{color:#a5b4fc}
    </style>
</head>
<body>

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<div class="card">

    {{-- Icône --}}
    <div class="icon-wrap">
        <i class="bi bi-hourglass-split"></i>
    </div>

    {{-- Titre --}}
    <h1>Demande en cours d'examen</h1>

    <p class="subtitle">
        Votre demande d'accès administrateur a bien été reçue.<br>
        Elle est en attente de validation par le Super Administrateur.
    </p>

    {{-- Badge statut --}}
    <div class="status-badge">
        <span class="status-dot"></span>
        En attente de validation
    </div>

    {{-- Info utilisateur --}}
    <div class="user-info">
        <div class="user-avatar">
            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
        </div>
        <div>
            <div style="font-weight:700;font-size:.9rem;color:#f1f5f9">
                {{ Auth::user()->name }}
            </div>
            <div style="font-size:.75rem;color:#94a3b8">{{ Auth::user()->email }}</div>
        </div>
        <div style="margin-left:auto;font-size:.7rem;color:#94a3b8">
            Inscrit le {{ Auth::user()->created_at->format('d/m/Y') }}
        </div>
    </div>

    {{-- Étapes du processus --}}
    <div class="steps">
        <div style="font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;
                    color:#64748b;margin-bottom:.75rem">Processus de validation</div>

        @php
        $steps = [
            ['bg'=>'#16a34a', 'label'=>'Demande soumise', 'done'=>true],
            ['bg'=>'#f59e0b', 'label'=>'Examen par le Super Administrateur', 'done'=>false],
            ['bg'=>'#1447e6', 'label'=>'Validation et accès accordé', 'done'=>false],
        ];
        @endphp

        @foreach($steps as $i => $step)
        <div class="step">
            <div class="step-num"
                 style="background:{{ $step['done'] ? $step['bg'] : 'rgba(255,255,255,.1)' }}">
                @if($step['done'])
                    <i class="bi bi-check-lg"></i>
                @else
                    {{ $i + 1 }}
                @endif
            </div>
            <div class="step-text"
                 style="color:{{ $step['done'] ? '#f1f5f9' : '#94a3b8' }};
                        font-weight:{{ $step['done'] ? '600' : '400' }}">
                {{ $step['label'] }}
                @if(!$step['done'] && $i === 1)
                    <span style="display:block;font-size:.72rem;color:#64748b;margin-top:2px">
                        Délai habituel : 24 à 48 heures
                    </span>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    {{-- Déconnexion --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-logout">
            <i class="bi bi-box-arrow-left"></i>
            Se déconnecter
        </button>
    </form>

    <p class="footer-note">
        Une question ? Contactez-nous à
        <a href="mailto:bamastages2@gmail.com">bamastages2@gmail.com</a><br>
        © {{ date('Y') }} BamaStages · Tous droits réservés
    </p>

</div>

</body>
</html>
