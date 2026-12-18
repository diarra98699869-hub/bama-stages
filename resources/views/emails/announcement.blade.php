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

@php
$typeConfig = [
    'info'    => ['bg'=>'#eff6ff','border'=>'#bfdbfe','color'=>'#1447e6','label'=>'Information'],
    'success' => ['bg'=>'#f0fdf4','border'=>'#bbf7d0','color'=>'#15803d','label'=>'Bonne nouvelle'],
    'warning' => ['bg'=>'#fffbeb','border'=>'#fde68a','color'=>'#b45309','label'=>'Important'],
    'danger'  => ['bg'=>'#fef2f2','border'=>'#fecaca','color'=>'#dc2626','label'=>'Urgent'],
];
$cfg = $typeConfig[$type] ?? $typeConfig['info'];
@endphp

<div style="margin:0 0 18px 0;">
    <span style="display:inline-block;background-color:{{ $cfg['bg'] }};border:1px solid {{ $cfg['border'] }};color:{{ $cfg['color'] }};border-radius:99px;padding:5px 14px;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;">
        {{ $cfg['label'] }}
    </span>
</div>

<p style="font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:700;color:#0f172a;margin:0 0 8px 0;">
    Bonjour {{ $destinataire->name }},
</p>

<h1 style="font-family:Arial,Helvetica,sans-serif;font-size:19px;font-weight:700;color:#0f172a;margin:0 0 16px 0;line-height:1.35;">
    {{ $titre }}
</h1>

<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc;border:1px solid #e2e8f5;border-left:4px solid {{ $cfg['color'] }};border-radius:8px;margin:0 0 26px 0;">
    <tr>
        <td style="padding:16px 20px;font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#334155;line-height:1.75;white-space:pre-line;">{{ $corps }}</td>
    </tr>
</table>

<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="margin:0 0 24px 0;">
    <tr>
        <td align="center">
            <a href="{{ url('/') }}" target="_blank" style="display:inline-block;background-color:#1447e6;color:#ffffff;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:700;text-decoration:none;padding:13px 30px;border-radius:10px;">
                Accéder à BamaStages →
            </a>
        </td>
    </tr>
</table>

<p style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#334155;margin:0 0 4px 0;">
    Cordialement,
</p>
<p style="font-family:Arial,Helvetica,sans-serif;font-size:14px;font-weight:700;color:#0f172a;margin:0 0 20px 0;">
    {{ $sender }}<br>
    <span style="font-weight:400;color:#64748b;">Équipe BamaStages</span>
</p>

<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-top:1px solid #e2e8f5;padding-top:18px;margin-top:8px;">
    <tr>
        <td align="center" style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#94a3b8;line-height:1.6;">
            Cet email a été envoyé par l'équipe administrative de BamaStages.<br>
            <a href="mailto:assistant@bama-stages.danayaplus.com" style="color:#1447e6;text-decoration:none;">assistant@bama-stages.danayaplus.com</a>
            &nbsp;·&nbsp;
            <a href="{{ url('/') }}" style="color:#1447e6;text-decoration:none;">bama-stages.danayaplus.com</a>
        </td>
    </tr>
</table>

@endcomponent
