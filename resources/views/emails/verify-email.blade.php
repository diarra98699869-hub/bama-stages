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

{{-- Titre & message --}}
<h1 style="font-family:Arial,Helvetica,sans-serif;font-size:21px;font-weight:700;color:#0f172a;text-align:center;margin:0 0 12px 0;line-height:1.3;">
    Confirmez votre adresse email
</h1>

<p style="font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#334155;line-height:1.7;margin:0 0 24px 0;text-align:center;">
    Bonjour <strong style="color:#0f172a;">{{ $user->name }}</strong>,<br>
    Merci pour votre inscription sur <strong style="color:#1447e6;">BamaStages</strong>.
    Cliquez sur le bouton ci-dessous pour vérifier votre adresse email et activer votre compte.
</p>

{{-- Bouton CTA principal --}}
<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="margin:0 0 26px 0;">
    <tr>
        <td align="center">
            <a href="{{ $verificationUrl }}" target="_blank" style="display:inline-block;background-color:#1447e6;color:#ffffff;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:700;text-decoration:none;padding:14px 32px;border-radius:10px;">
                Vérifier mon adresse email
            </a>
        </td>
    </tr>
</table>

{{-- Encadré sécurité --}}
<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc;border:1px solid #e2e8f5;border-radius:10px;margin:0 0 22px 0;">
    <tr>
        <td style="padding:14px 18px;font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#475569;line-height:1.6;">
            <strong style="color:#0f172a;">Information de sécurité :</strong>
            ce lien de vérification est valable pendant <strong>60 minutes</strong>.
            Si vous n'êtes pas à l'origine de cette inscription, vous pouvez ignorer cet email en toute sécurité.
        </td>
    </tr>
</table>

{{-- Lien de secours --}}
<p style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#64748b;line-height:1.6;margin:0 0 20px 0;word-break:break-all;">
    Si le bouton ne fonctionne pas, copiez et collez ce lien dans votre navigateur :<br>
    <a href="{{ $verificationUrl }}" style="color:#1447e6;text-decoration:underline;">{{ $verificationUrl }}</a>
</p>

{{-- Pied de page --}}
<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-top:1px solid #e2e8f5;padding-top:18px;margin-top:8px;">
    <tr>
        <td align="center" style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#94a3b8;line-height:1.6;">
            © {{ date('Y') }} BamaStages Mali · Tous droits réservés<br>
            <a href="mailto:assistant@bama-stages.danayaplus.com" style="color:#1447e6;text-decoration:none;">assistant@bama-stages.danayaplus.com</a>
            &nbsp;·&nbsp;
            <a href="{{ url('/') }}" style="color:#1447e6;text-decoration:none;">bama-stages.danayaplus.com</a>
        </td>
    </tr>
</table>

@endcomponent
