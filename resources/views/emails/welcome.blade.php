@component('mail::message')

{{--
==========================================================
  Email de bienvenue BamaStages
  Destinataires : Stagiaires et Entreprises uniquement
  Compatible : Gmail, Outlook, Apple Mail, mobile
==========================================================
--}}

{{-- ══════ HEADER ══════ --}}
<div style="background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%);border-radius:14px;padding:30px 24px 24px;margin:-16px -16px 28px;text-align:center;">

    {{-- Logo --}}
    <div style="margin-bottom:14px">
        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="margin:0 auto">
            <tr>
                <td style="vertical-align:middle;padding-right:10px">
                    <div style="width:46px;height:46px;background:linear-gradient(135deg,#e11d48,#f43f5e);border-radius:12px;display:table;text-align:center;line-height:46px;">
                        <span style="font-family:Arial Black,Arial,sans-serif;font-weight:900;font-size:1rem;color:#ffffff;line-height:46px;display:table-cell;vertical-align:middle;">BS</span>
                    </div>
                </td>
                <td style="vertical-align:middle">
                    <span style="font-family:Arial Black,Arial,sans-serif;font-weight:900;font-size:1.5rem;color:#f1f5f9;letter-spacing:-0.5px;">Bama<span style="color:#f43f5e;">Stages</span></span>
                </td>
            </tr>
        </table>
    </div>

    <p style="font-family:Arial,sans-serif;font-size:0.72rem;color:#475569;text-transform:uppercase;letter-spacing:0.14em;margin:0;">
        🇲🇱 &nbsp;Plateforme de stages au Mali
    </p>
</div>

{{-- ══════ SALUTATION ══════ --}}
<p style="font-family:Arial,sans-serif;font-size:1.15rem;font-weight:700;color:#0f172a;margin:0 0 10px 0;">
    Bonjour {{ $user->name }} 👋
</p>

<p style="font-family:Arial,sans-serif;font-size:0.95rem;color:#334155;line-height:1.75;margin:0 0 22px 0;">
    Bienvenue sur <strong style="color:#0f172a;">BamaStages</strong> !<br>
    Votre compte
    @if($role === 'Entreprise')
        <strong>recruteur</strong>
    @else
        <strong>stagiaire</strong>
    @endif
    a été créé avec succès.
    Vous pouvez dès maintenant accéder à votre espace personnel.
</p>

{{-- ══════ BANDEAU RÔLE ══════ --}}
@if($role === 'Entreprise')
<div style="background:#fff7ed;border:1.5px solid #fed7aa;border-radius:12px;padding:16px 20px;margin:0 0 24px 0;">
    <p style="font-family:Arial,sans-serif;font-size:0.78rem;font-weight:700;color:#c2410c;margin:0 0 7px 0;text-transform:uppercase;letter-spacing:0.08em;">
        🏢 &nbsp;Espace Recruteur
    </p>
    <p style="font-family:Arial,sans-serif;font-size:0.88rem;color:#431407;line-height:1.65;margin:0;">
        Publiez vos offres de stage, consultez les candidatures reçues
        et trouvez les meilleurs talents maliens depuis votre tableau de bord.
    </p>
</div>
@else
<div style="background:#eff6ff;border:1.5px solid #bfdbfe;border-radius:12px;padding:16px 20px;margin:0 0 24px 0;">
    <p style="font-family:Arial,sans-serif;font-size:0.78rem;font-weight:700;color:#1d4ed8;margin:0 0 7px 0;text-transform:uppercase;letter-spacing:0.08em;">
        🎓 &nbsp;Espace Stagiaire
    </p>
    <p style="font-family:Arial,sans-serif;font-size:0.88rem;color:#1e3a5f;line-height:1.65;margin:0;">
        Explorez des centaines d'offres de stage, gérez vos candidatures
        et construisez votre avenir professionnel depuis votre tableau de bord.
    </p>
</div>
@endif

{{-- ══════ BOUTON CTA ══════ --}}
@component('mail::button', ['url' => $dashboardUrl, 'color' => 'primary'])
Accéder à mon espace →
@endcomponent

{{-- ══════ CE QUE VOUS POUVEZ FAIRE ══════ --}}
<p style="font-family:Arial,sans-serif;font-size:0.9rem;font-weight:700;color:#0f172a;margin:26px 0 14px 0;">
    Ce que vous pouvez faire dès maintenant :
</p>

@if($role === 'Entreprise')
    @php
    $features = [
        ['🚀','Publier une offre',    'Créez votre première offre de stage en quelques minutes.'],
        ['📋','Gérer les candidatures','Consultez les CVs et lettres de motivation des candidats.'],
        ['✅','Recruter',             'Acceptez ou refusez les candidatures directement depuis l\'application.'],
    ];
    @endphp
@else
    @php
    $features = [
        ['🔍','Rechercher un stage',  'Explorez les offres filtrées par domaine, ville et durée.'],
        ['📄','Postuler en un clic',   'Envoyez votre candidature et suivez son avancement en temps réel.'],
        ['📁','Importer votre CV',     'Déposez votre CV PDF pour qu\'il soit visible par les entreprises.'],
    ];
    @endphp
@endif

<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse:separate;border-spacing:0 8px;">
@foreach($features as [$emoji, $title, $desc])
    <tr>
        <td width="44" style="vertical-align:top;padding-top:2px;">
            <div style="width:36px;height:36px;background:#f1f5f9;border-radius:9px;text-align:center;line-height:36px;font-size:1rem;">
                {{ $emoji }}
            </div>
        </td>
        <td style="vertical-align:top;padding-left:12px;">
            <strong style="font-family:Arial,sans-serif;font-size:0.875rem;color:#0f172a;display:block;margin-bottom:3px;">
                {{ $title }}
            </strong>
            <span style="font-family:Arial,sans-serif;font-size:0.82rem;color:#64748b;line-height:1.55;">
                {{ $desc }}
            </span>
        </td>
    </tr>
@endforeach
</table>

{{-- ══════ DIVIDER ══════ --}}
<div style="border-top:1px solid #e2e8f0;margin:28px 0 22px 0;"></div>

{{-- ══════ RÉCAPITULATIF COMPTE ══════ --}}
<p style="font-family:Arial,sans-serif;font-size:0.85rem;font-weight:700;color:#0f172a;margin:0 0 12px 0;">
    📋 Votre compte
</p>

<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%"
       style="background:#f8fafc;border-radius:10px;overflow:hidden;border-collapse:collapse;">
    <tr>
        <td style="padding:10px 16px;font-family:Arial,sans-serif;font-size:0.8rem;color:#64748b;font-weight:600;width:38%;border-bottom:1px solid #e2e8f0;">
            Nom complet
        </td>
        <td style="padding:10px 16px;font-family:Arial,sans-serif;font-size:0.8rem;color:#0f172a;font-weight:600;border-bottom:1px solid #e2e8f0;">
            {{ $user->name }}
        </td>
    </tr>
    <tr>
        <td style="padding:10px 16px;font-family:Arial,sans-serif;font-size:0.8rem;color:#64748b;font-weight:600;border-bottom:1px solid #e2e8f0;">
            Adresse email
        </td>
        <td style="padding:10px 16px;font-family:Arial,sans-serif;font-size:0.8rem;color:#0f172a;border-bottom:1px solid #e2e8f0;">
            {{ $user->email }}
        </td>
    </tr>
    <tr>
        <td style="padding:10px 16px;font-family:Arial,sans-serif;font-size:0.8rem;color:#64748b;font-weight:600;">
            Type de compte
        </td>
        <td style="padding:10px 16px;font-family:Arial,sans-serif;font-size:0.8rem;">
            @if($role === 'Entreprise')
            <span style="background:#fff7ed;color:#c2410c;padding:3px 10px;border-radius:99px;font-weight:700;font-size:0.75rem;">
                Entreprise
            </span>
            @else
            <span style="background:#eff6ff;color:#1d4ed8;padding:3px 10px;border-radius:99px;font-weight:700;font-size:0.75rem;">
                Stagiaire
            </span>
            @endif
        </td>
    </tr>
</table>

{{-- ══════ SIGNATURE ══════ --}}
<p style="font-family:Arial,sans-serif;font-size:0.88rem;color:#334155;line-height:1.75;margin:24px 0 6px 0;">
    Nous sommes heureux de vous compter parmi nos utilisateurs.
    N'hésitez pas à nous contacter si vous avez des questions.
</p>

<p style="font-family:Arial,sans-serif;font-size:0.9rem;color:#0f172a;font-weight:700;margin:0;">
    L'équipe BamaStages 🇲🇱
</p>

<p style="font-family:Arial,sans-serif;font-size:0.78rem;color:#94a3b8;margin:14px 0 0 0;">
    <a href="mailto:bamastages2@gmail.com" style="color:#2563eb;text-decoration:none;">bamastages2@gmail.com</a>
    &nbsp;·&nbsp;
    <a href="{{ url('/') }}" style="color:#2563eb;text-decoration:none;">bamastages.ml</a>
</p>

@endcomponent
