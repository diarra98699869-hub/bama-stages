@component('mail::message')

{{-- HEADER --}}
<div style="text-align:center;padding:32px 0 24px;background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%);border-radius:12px 12px 0 0;margin:-24px -24px 28px;">
    <div style="display:inline-flex;align-items:center;gap:10px">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,#e11d48,#f43f5e);border-radius:11px;display:inline-flex;align-items:center;justify-content:center;font-family:'Arial Black',sans-serif;font-weight:900;font-size:1rem;color:#fff;vertical-align:middle;">
            BS
        </div>
        <span style="font-family:'Arial Black',Arial,sans-serif;font-weight:900;font-size:1.4rem;color:#f1f5f9;vertical-align:middle;">
            Bama<span style="color:#f43f5e;">Stages</span>
        </span>
    </div>
</div>

{{-- Icône centrale --}}
<div style="text-align:center;margin:0 0 20px;">
    <div style="display:inline-block;width:64px;height:64px;background:#eff6ff;border-radius:50%;text-align:center;line-height:64px;font-size:1.8rem;">
        ✉️
    </div>
</div>

<p style="font-family:Arial,sans-serif;font-size:1.1rem;font-weight:700;color:#0f172a;margin:0 0 8px;text-align:center;">
    Vérifiez votre adresse email
</p>

<p style="font-family:Arial,sans-serif;font-size:0.9rem;color:#334155;line-height:1.7;margin:0 0 24px;text-align:center;">
    Bonjour <strong>{{ $user->name }}</strong>,<br>
    Cliquez sur le bouton ci-dessous pour confirmer votre adresse email
    et activer votre compte BamaStages.
</p>

@component('mail::button', ['url' => $verificationUrl, 'color' => 'primary'])
✅ &nbsp; Vérifier mon adresse email
@endcomponent

{{-- Alerte sécurité --}}
<div style="background:#fffbeb;border:1.5px solid #fde68a;border-radius:10px;padding:14px 18px;margin:24px 0;">
    <p style="font-family:Arial,sans-serif;font-size:0.8rem;color:#92400e;margin:0;line-height:1.6;">
        ⚠️ <strong>Ce lien expire dans 60 minutes.</strong>
        Si vous n'avez pas créé de compte sur BamaStages, ignorez simplement cet email.
    </p>
</div>

<hr style="border:none;border-top:1px solid #e2e8f0;margin:24px 0;">

{{-- Lien de secours --}}
<p style="font-family:Arial,sans-serif;font-size:0.78rem;color:#94a3b8;text-align:center;margin:0;line-height:1.6;">
    Si le bouton ne fonctionne pas, copiez-collez ce lien dans votre navigateur :<br>
    <a href="{{ $verificationUrl }}" style="color:#2563eb;word-break:break-all;font-size:0.72rem;">
        {{ $verificationUrl }}
    </a>
</p>

@endcomponent
