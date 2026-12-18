@component('mail::message')

{{--
  Template email d'annonce administrative — BamaStages
  Envoyé par l'administrateur via le panneau Admin > Notifications
--}}

{{-- ══ HEADER ══ --}}
<div style="background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%);border-radius:14px;padding:28px 24px 22px;margin:-16px -16px 28px;text-align:center;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="margin:0 auto 12px;">
        <tr>
            <td style="vertical-align:middle;padding-right:10px;">
                <div style="width:44px;height:44px;background:linear-gradient(135deg,#e11d48,#f43f5e);border-radius:11px;text-align:center;line-height:44px;">
                    <span style="font-family:Arial Black,Arial,sans-serif;font-weight:900;font-size:.95rem;color:#fff;display:table-cell;vertical-align:middle;width:44px;height:44px;">BS</span>
                </div>
            </td>
            <td style="vertical-align:middle;">
                <span style="font-family:Arial Black,Arial,sans-serif;font-weight:900;font-size:1.4rem;color:#f1f5f9;letter-spacing:-.5px;">Bama<span style="color:#f43f5e;">Stages</span></span>
            </td>
        </tr>
    </table>
    <p style="font-family:Arial,sans-serif;font-size:.7rem;color:#475569;text-transform:uppercase;letter-spacing:.14em;margin:0;">
        🇲🇱 &nbsp;Plateforme de stages au Mali
    </p>
</div>

{{-- ══ BADGE TYPE ══ --}}
@php
$typeConfig = [
    'info'    => ['bg'=>'#eff6ff','border'=>'#bfdbfe','color'=>'#1d4ed8','emoji'=>'📢','label'=>'Information'],
    'success' => ['bg'=>'#f0fdf4','border'=>'#bbf7d0','color'=>'#15803d','emoji'=>'✅','label'=>'Bonne nouvelle'],
    'warning' => ['bg'=>'#fffbeb','border'=>'#fde68a','color'=>'#b45309','emoji'=>'⚠️','label'=>'Important'],
    'danger'  => ['bg'=>'#fef2f2','border'=>'#fecaca','color'=>'#dc2626','emoji'=>'🚨','label'=>'Urgent'],
];
$cfg = $typeConfig[$type] ?? $typeConfig['info'];
@endphp

<div style="background:{{ $cfg['bg'] }};border:1.5px solid {{ $cfg['border'] }};border-radius:10px;padding:10px 16px;margin:0 0 22px 0;display:inline-block;">
    <span style="font-family:Arial,sans-serif;font-size:.78rem;font-weight:700;color:{{ $cfg['color'] }};">
        {{ $cfg['emoji'] }} &nbsp;{{ $cfg['label'] }}
    </span>
</div>

{{-- ══ SALUTATION ══ --}}
<p style="font-family:Arial,sans-serif;font-size:1rem;font-weight:700;color:#0f172a;margin:0 0 8px 0;">
    Bonjour {{ $destinataire->name }},
</p>

{{-- ══ TITRE ══ --}}
<p style="font-family:Arial,sans-serif;font-size:1.15rem;font-weight:800;color:#0f172a;margin:0 0 16px 0;line-height:1.35;">
    {{ $titre }}
</p>

{{-- ══ CORPS DU MESSAGE ══ --}}
<div style="background:#f8fafc;border-left:4px solid {{ $cfg['color'] }};border-radius:0 10px 10px 0;padding:16px 20px;margin:0 0 26px 0;">
    <p style="font-family:Arial,sans-serif;font-size:.9rem;color:#334155;line-height:1.8;margin:0;white-space:pre-line;">{{ $corps }}</p>
</div>

{{-- ══ BOUTON CTA ══ --}}
@component('mail::button', ['url' => url('/'), 'color' => 'primary'])
Accéder à BamaStages →
@endcomponent

{{-- ══ DIVIDER ══ --}}
<div style="border-top:1px solid #e2e8f0;margin:26px 0 20px;"></div>

{{-- ══ SIGNATURE ══ --}}
<p style="font-family:Arial,sans-serif;font-size:.85rem;color:#334155;margin:0 0 4px 0;">
    Cordialement,
</p>
<p style="font-family:Arial,sans-serif;font-size:.88rem;font-weight:700;color:#0f172a;margin:0 0 14px 0;">
    {{ $sender }}<br>
    <span style="font-weight:400;color:#64748b;">Équipe BamaStages</span>
</p>

<p style="font-family:Arial,sans-serif;font-size:.73rem;color:#94a3b8;margin:0;line-height:1.6;">
    Cet email a été envoyé par l'équipe administrative de BamaStages.<br>
    <a href="mailto:bamastages2@gmail.com" style="color:#2563eb;text-decoration:none;">bamastages2@gmail.com</a>
    &nbsp;·&nbsp;
    <a href="{{ url('/') }}" style="color:#2563eb;text-decoration:none;">bamastages.ml</a>
</p>

@endcomponent
