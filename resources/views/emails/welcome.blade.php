@component('mail::message')

{{-- En-tête professionnel avec le vrai logo BamaStages --}}
<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-bottom:1px solid #e2e8f5;padding-bottom:20px;margin-bottom:24px;">
    <tr>
        <td align="center">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="margin:0 auto;">
                <tr>
                    <td style="vertical-align:middle;padding-right:12px;">
                        <img src="{{ asset('favicon.png') }}" alt="BamaStages" width="44" height="44" style="width:44px;height:44px;border-radius:10px;display:block;border:0;">
                    </td>
                    <td style="vertical-align:middle;text-align:left;">
                        <div style="font-family:Arial,Helvetica,sans-serif;font-size:20px;font-weight:800;color:#0f172a;line-height:1.1;letter-spacing:-0.3px;">
                            Bama<span style="color:#1447e6;">Stages</span>
                        </div>
                        <div style="font-family:Arial,Helvetica,sans-serif;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.08em;margin-top:3px;">
                            Plateforme de stages au Mali
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

{{-- Salutation --}}
<h1 style="font-family:Arial,Helvetica,sans-serif;font-size:21px;font-weight:700;color:#0f172a;margin:0 0 10px 0;line-height:1.3;">
    Bienvenue sur BamaStages, {{ $user->name }} !
</h1>

<p style="font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#334155;line-height:1.7;margin:0 0 22px 0;">
    Votre compte
    @if($role === 'Entreprise')
        <strong style="color:#0f172a;">Entreprise / Recruteur</strong>
    @else
        <strong style="color:#0f172a;">Stagiaire</strong>
    @endif
    a été créé avec succès. Une fois votre adresse email confirmée, vous aurez accès à l'ensemble de votre espace personnel.
</p>

{{-- Bandeau rôle --}}
@if($role === 'Entreprise')
<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#fff7ed;border:1px solid #fed7aa;border-radius:12px;margin:0 0 24px 0;">
    <tr>
        <td style="padding:16px 20px;">
            <div style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:700;color:#c2410c;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:6px;">
                Espace Recruteur
            </div>
            <div style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#431407;line-height:1.6;">
                Publiez vos offres de stage, gérez les candidatures reçues, planifiez vos entretiens et recrutez les meilleurs talents maliens.
            </div>
        </td>
    </tr>
</table>
@else
<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;margin:0 0 24px 0;">
    <tr>
        <td style="padding:16px 20px;">
            <div style="font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:700;color:#1447e6;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:6px;">
                Espace Stagiaire
            </div>
            <div style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#1e3a5f;line-height:1.6;">
                Explorez des centaines d'offres de stage au Mali, importez votre CV, postulez en un clic et suivez vos candidatures en temps réel.
            </div>
        </td>
    </tr>
</table>
@endif

{{-- Bouton CTA --}}
<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="margin:0 0 26px 0;">
    <tr>
        <td align="center">
            <a href="{{ $dashboardUrl }}" target="_blank" style="display:inline-block;background-color:#1447e6;color:#ffffff;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:700;text-decoration:none;padding:14px 32px;border-radius:10px;">
                Accéder à mon espace →
            </a>
        </td>
    </tr>
</table>

{{-- Récapitulatif du compte --}}
<p style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:700;color:#0f172a;text-transform:uppercase;letter-spacing:0.06em;margin:0 0 10px 0;">
    Récapitulatif de votre compte
</p>

<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc;border:1px solid #e2e8f5;border-radius:10px;border-collapse:separate;margin:0 0 24px 0;">
    <tr>
        <td style="padding:11px 16px;font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#64748b;font-weight:600;width:38%;border-bottom:1px solid #e2e8f5;">
            Nom complet
        </td>
        <td style="padding:11px 16px;font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#0f172a;font-weight:700;border-bottom:1px solid #e2e8f5;">
            {{ $user->name }}
        </td>
    </tr>
    <tr>
        <td style="padding:11px 16px;font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#64748b;font-weight:600;border-bottom:1px solid #e2e8f5;">
            Adresse email
        </td>
        <td style="padding:11px 16px;font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#0f172a;border-bottom:1px solid #e2e8f5;">
            {{ $user->email }}
        </td>
    </tr>
    <tr>
        <td style="padding:11px 16px;font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#64748b;font-weight:600;">
            Type de compte
        </td>
        <td style="padding:11px 16px;font-family:Arial,Helvetica,sans-serif;font-size:13px;">
            @if($role === 'Entreprise')
                <span style="background-color:#fff7ed;color:#c2410c;padding:3px 10px;border-radius:99px;font-weight:700;font-size:12px;">Entreprise</span>
            @else
                <span style="background-color:#eff6ff;color:#1447e6;padding:3px 10px;border-radius:99px;font-weight:700;font-size:12px;">Stagiaire</span>
            @endif
        </td>
    </tr>
</table>

{{-- Pied de page --}}
<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-top:1px solid #e2e8f5;padding-top:18px;margin-top:8px;">
    <tr>
        <td align="center" style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#94a3b8;line-height:1.6;">
            L'équipe <strong style="color:#475569;">BamaStages Mali</strong><br>
            <a href="mailto:assistant@bama-stages.danayaplus.com" style="color:#1447e6;text-decoration:none;">assistant@bama-stages.danayaplus.com</a>
            &nbsp;·&nbsp;
            <a href="{{ url('/') }}" style="color:#1447e6;text-decoration:none;">bama-stages.danayaplus.com</a>
        </td>
    </tr>
</table>

@endcomponent
