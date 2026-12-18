@extends('layouts.stagiaire')

@php $pageTitle = 'Paramètres'; @endphp
@section('title', 'Paramètres')

@section('content')

{{-- ── Bouton retour au tableau de bord ──────────────────── --}}
<div style="margin-bottom:1.5rem">
    <a href="{{ route('stagiaire.dashboard') }}"
       style="display:inline-flex;align-items:center;gap:.5rem;
              padding:.5rem 1rem;border-radius:10px;
              background:#f8fafc;color:#1447e6;text-decoration:none;
              font-size:.85rem;font-weight:600;
              transition:all .2s;border:1px solid #e2e8f5"
       onmouseover="this.style.background='#eff6ff';this.style.borderColor='#1447e6'"
       onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f5'">
        <i class="bi bi-arrow-left"></i> Retour au tableau de bord
    </a>
</div>

<div class="mb-4" data-sp-animate>
    <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;
               color:#0f172a;margin-bottom:.2rem">Paramètres</h4>
    <p style="color:#64748b;font-size:.88rem;margin:0">
        Gérez votre compte, votre sécurité et vos préférences.
    </p>
</div>

<div class="row g-4">

    {{-- ── Colonne gauche : nav paramètres ────────────────── --}}
    <div class="col-lg-3" data-sp-animate>
        <div class="sp-card">
            <div class="sp-card-body p-2 sp-settings-tabs">
                @php
                $tabs = [
                    ['compte',        'bi-person-fill',    'Compte',           '#1447e6','#eff6ff'],
                    ['securite',      'bi-shield-lock-fill','Sécurité',         '#16a34a','#dcfce7'],
                    ['confidentialite','bi-eye-slash-fill', 'Confidentialité',  '#9333ea','#fdf4ff'],
                    ['notifications-pref','bi-bell-fill',  'Notifications',    '#d97706','#fef3c7'],
                ];
                $activeTab = request('tab', 'compte');
                @endphp
                @foreach($tabs as [$id,$icon,$label,$ic,$bg])
                <a href="{{ route('stagiaire.parametres') }}?tab={{ $id }}"
                   style="display:flex;align-items:center;gap:.75rem;
                          padding:.7rem .9rem;border-radius:10px;
                          font-size:.875rem;font-weight:{{ $activeTab === $id ? '700' : '500' }};
                          color:{{ $activeTab === $id ? $ic : '#64748b' }};
                          background:{{ $activeTab === $id ? $bg : 'transparent' }};
                          text-decoration:none;margin-bottom:2px;
                          transition:all .2s"
                   onmouseover="if('{{ $activeTab }}' !== '{{ $id }}'){this.style.background='#f8fafc';this.style.color='#334155'}"
                   onmouseout="if('{{ $activeTab }}' !== '{{ $id }}'){this.style.background='transparent';this.style.color='#64748b'}">
                    <i class="bi {{ $icon }}"
                       style="width:18px;text-align:center;font-size:1rem;color:{{ $ic }}"></i>
                    {{ $label }}
                    @if($activeTab === $id)
                    <i class="bi bi-chevron-right ms-auto" style="font-size:.7rem"></i>
                    @endif
                </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── Colonne droite : contenu onglet ─────────────────── --}}
    <div class="col-lg-9" data-sp-animate data-delay="100">

        {{-- ════════ COMPTE ════════ --}}
        @if($activeTab === 'compte')
        <div class="sp-card mb-4">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-person-fill me-2" style="color:#1447e6"></i>
                    Informations du compte
                </h6>
            </div>
            <div class="sp-card-body">
                @if($errors->hasBag('compte'))
                <div class="alert alert-danger rounded-3 mb-3" style="font-size:.875rem">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->getBag('compte')->all() as $e)
                        <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <form method="POST" action="{{ route('stagiaire.parametres.update') }}">
                    @csrf @method('PATCH')
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label class="sp-form-label">Adresse email</label>
                            <input type="email" name="email"
                                   class="sp-form-control"
                                   value="{{ old('email', $user->email) }}"
                                   required>
                            @error('email')
                            <div style="color:#ef4444;font-size:.75rem;margin-top:.3rem">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="sp-form-label">Téléphone</label>
                            <input type="tel" name="telephone"
                                   class="sp-form-control"
                                   value="{{ old('telephone', $user->telephone ?? '') }}"
                                   placeholder="+223 70 00 00 00">
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="sp-btn sp-btn-primary">
                            <i class="bi bi-check2-circle"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Zone dangereuse --}}
        <div class="sp-card" style="border-color:#fecaca">
            <div class="sp-card-header" style="background:#fff5f5">
                <h6 class="sp-card-title" style="color:#ef4444">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Zone dangereuse
                </h6>
            </div>
            <div class="sp-card-body">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div style="font-weight:700;font-size:.9rem;color:#0f172a;
                                    margin-bottom:.25rem">
                            Supprimer mon compte
                        </div>
                        <p style="font-size:.82rem;color:#64748b;margin:0">
                            Cette action est irréversible. Toutes vos données seront définitivement supprimées.
                        </p>
                    </div>
                    <button class="sp-btn sp-btn-danger flex-shrink-0"
                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.')">
                        <i class="bi bi-trash3-fill"></i> Supprimer
                    </button>
                </div>
            </div>
        </div>

        {{-- ════════ SÉCURITÉ ════════ --}}
        @elseif($activeTab === 'securite')
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-shield-lock-fill me-2" style="color:#16a34a"></i>
                    Changer le mot de passe
                </h6>
            </div>
            <div class="sp-card-body">
                @if($errors->hasBag('password'))
                <div class="alert alert-danger rounded-3 mb-3" style="font-size:.875rem">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->getBag('password')->all() as $e)
                        <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <form method="POST" action="{{ route('stagiaire.password.update') }}">
                    @csrf @method('PATCH')
                    <div class="d-flex flex-column gap-3 mb-4" style="max-width:480px">
                        <div>
                            <label class="sp-form-label">Mot de passe actuel</label>
                            <div style="position:relative">
                                <input type="password" name="current_password"
                                       id="pwdCurrent"
                                       class="sp-form-control"
                                       placeholder="••••••••" required>
                                <button type="button"
                                        onclick="togglePwd('pwdCurrent','eyeCurrent')"
                                        style="position:absolute;right:.85rem;top:50%;
                                               transform:translateY(-50%);background:none;
                                               border:none;color:#94a3b8;cursor:pointer;
                                               font-size:.9rem">
                                    <i class="bi bi-eye-slash" id="eyeCurrent"></i>
                                </button>
                            </div>
                            @error('current_password')
                            <div style="color:#ef4444;font-size:.75rem;margin-top:.3rem">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="sp-form-label">Nouveau mot de passe</label>
                            <div style="position:relative">
                                <input type="password" name="password"
                                       id="pwdNew"
                                       class="sp-form-control"
                                       placeholder="Min. 8 caractères" required>
                                <button type="button"
                                        onclick="togglePwd('pwdNew','eyeNew')"
                                        style="position:absolute;right:.85rem;top:50%;
                                               transform:translateY(-50%);background:none;
                                               border:none;color:#94a3b8;cursor:pointer;
                                               font-size:.9rem">
                                    <i class="bi bi-eye-slash" id="eyeNew"></i>
                                </button>
                            </div>
                            {{-- Indicateur force --}}
                            <div style="height:4px;background:#e2e8f5;border-radius:99px;
                                        margin-top:.5rem;overflow:hidden">
                                <div id="pwdStrengthBar"
                                     style="height:100%;width:0;border-radius:99px;
                                            background:#ef4444;transition:width .3s,background .3s">
                                </div>
                            </div>
                            <div id="pwdStrengthLabel"
                                 style="font-size:.72rem;color:#94a3b8;margin-top:.25rem">
                            </div>
                        </div>
                        <div>
                            <label class="sp-form-label">Confirmer le nouveau mot de passe</label>
                            <div style="position:relative">
                                <input type="password" name="password_confirmation"
                                       id="pwdConfirm"
                                       class="sp-form-control"
                                       placeholder="••••••••" required>
                                <button type="button"
                                        onclick="togglePwd('pwdConfirm','eyeConfirm')"
                                        style="position:absolute;right:.85rem;top:50%;
                                               transform:translateY(-50%);background:none;
                                               border:none;color:#94a3b8;cursor:pointer;
                                               font-size:.9rem">
                                    <i class="bi bi-eye-slash" id="eyeConfirm"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="sp-btn sp-btn-success">
                            <i class="bi bi-shield-check"></i> Mettre à jour le mot de passe
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ════════ CONFIDENTIALITÉ ════════ --}}
        @elseif($activeTab === 'confidentialite')
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-eye-slash-fill me-2" style="color:#9333ea"></i>
                    Confidentialité du profil
                </h6>
            </div>
            <div class="sp-card-body">
                <div class="d-flex flex-column gap-4">
                    @foreach([
                        ['Rendre mon profil visible',
                         'Votre profil sera visible par les entreprises partenaires et les recruteurs.', true],
                        ['Afficher mon CV aux entreprises',
                         'Les entreprises pourront télécharger votre CV depuis votre profil.', true],
                        ['Apparaître dans les recherches',
                         'Votre profil apparaîtra dans les résultats de recherche des recruteurs.', false],
                        ['Afficher mes coordonnées',
                         'Votre email et téléphone seront visibles pour les entreprises avec qui vous avez candidaté.', true],
                    ] as [$label,$desc,$checked])
                    <div class="d-flex align-items-center justify-content-between gap-3"
                         style="padding-bottom:1rem;border-bottom:1px solid #f1f5f9">
                        <div>
                            <div style="font-weight:700;font-size:.9rem;color:#0f172a;
                                        margin-bottom:.2rem">{{ $label }}</div>
                            <div style="font-size:.8rem;color:#64748b">{{ $desc }}</div>
                        </div>
                        <label style="position:relative;display:inline-flex;
                                      align-items:center;cursor:pointer;flex-shrink:0">
                            <input type="checkbox"
                                   {{ $checked ? 'checked' : '' }}
                                   style="opacity:0;width:0;height:0;position:absolute"
                                   onchange="toggleSwitch(this)">
                            <div class="toggle-track {{ $checked ? 'on' : '' }}"
                                 style="width:44px;height:24px;border-radius:99px;
                                        background:{{ $checked ? '#1447e6' : '#e2e8f5' }};
                                        position:relative;transition:background .2s">
                                <div style="position:absolute;top:3px;
                                            left:{{ $checked ? '23px' : '3px' }};
                                            width:18px;height:18px;border-radius:50%;
                                            background:#fff;box-shadow:0 1px 4px rgba(0,0,0,.2);
                                            transition:left .2s"></div>
                            </div>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ════════ NOTIFICATIONS PREF ════════ --}}
        @elseif($activeTab === 'notifications-pref')
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-bell-fill me-2" style="color:#d97706"></i>
                    Préférences de notifications
                </h6>
            </div>
            <div class="sp-card-body">
                {{-- Email --}}
                <h6 style="font-family:'Poppins',sans-serif;font-weight:700;
                           font-size:.85rem;color:#0f172a;margin-bottom:1rem;
                           display:flex;align-items:center;gap:.5rem">
                    <i class="bi bi-envelope-fill" style="color:#1447e6"></i>
                    Notifications email
                </h6>
                <div class="d-flex flex-column gap-3 mb-4">
                    @foreach([
                        ['Nouvelles offres correspondant à mon profil', true],
                        ['Candidature acceptée ou refusée',             true],
                        ['Nouveau message d\'une entreprise',           true],
                        ['Rappels pour compléter mon profil',           false],
                        ['Newsletter et actualités BamaStages',         false],
                    ] as [$label,$checked])
                    <label style="display:flex;align-items:center;gap:.85rem;
                                  font-size:.875rem;color:#334155;cursor:pointer">
                        <input type="checkbox"
                               {{ $checked ? 'checked' : '' }}
                               style="accent-color:#1447e6;width:16px;height:16px;
                                      cursor:pointer;flex-shrink:0">
                        {{ $label }}
                    </label>
                    @endforeach
                </div>

                {{-- Push --}}
                <h6 style="font-family:'Poppins',sans-serif;font-weight:700;
                           font-size:.85rem;color:#0f172a;margin-bottom:1rem;
                           display:flex;align-items:center;gap:.5rem;
                           padding-top:1rem;border-top:1px solid #f1f5f9">
                    <i class="bi bi-bell-fill" style="color:#d97706"></i>
                    Notifications dans l'application
                </h6>
                <div class="d-flex flex-column gap-3 mb-4">
                    @foreach([
                        ['Alertes en temps réel',           true],
                        ['Mises à jour des candidatures',   true],
                        ['Messages des entreprises',        true],
                        ['Suggestions d\'offres',           false],
                    ] as [$label,$checked])
                    <label style="display:flex;align-items:center;gap:.85rem;
                                  font-size:.875rem;color:#334155;cursor:pointer">
                        <input type="checkbox"
                               {{ $checked ? 'checked' : '' }}
                               style="accent-color:#d97706;width:16px;height:16px;
                                      cursor:pointer;flex-shrink:0">
                        {{ $label }}
                    </label>
                    @endforeach
                </div>

                <div class="d-flex justify-content-end">
                    <button class="sp-btn sp-btn-primary">
                        <i class="bi bi-check2-circle"></i> Enregistrer les préférences
                    </button>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

@endsection

@section('page-scripts')
<script>
/* Toggle visibilité mot de passe */
function togglePwd(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye-slash';
    }
}

/* Indicateur de force du mot de passe */
const pwdNew = document.getElementById('pwdNew');
if (pwdNew) {
    pwdNew.addEventListener('input', function () {
        const val   = this.value;
        const bar   = document.getElementById('pwdStrengthBar');
        const label = document.getElementById('pwdStrengthLabel');
        let score = 0;
        if (val.length >= 8)              score++;
        if (/[A-Z]/.test(val))            score++;
        if (/[0-9]/.test(val))            score++;
        if (/[^A-Za-z0-9]/.test(val))     score++;

        const levels = [
            { w:'25%',  bg:'#ef4444', txt:'Très faible' },
            { w:'50%',  bg:'#f97316', txt:'Faible'      },
            { w:'75%',  bg:'#f59e0b', txt:'Moyen'       },
            { w:'100%', bg:'#16a34a', txt:'Fort'        },
        ];
        if (val.length === 0) { bar.style.width='0'; label.textContent=''; return; }
        const lvl = levels[Math.max(0, score - 1)];
        bar.style.width      = lvl.w;
        bar.style.background = lvl.bg;
        label.textContent    = lvl.txt;
        label.style.color    = lvl.bg;
    });
}

/* Toggle switch confidentialité */
function toggleSwitch(input) {
    const track   = input.nextElementSibling;
    const thumb   = track.querySelector('div');
    const isChecked = input.checked;
    track.style.background = isChecked ? '#1447e6' : '#e2e8f5';
    thumb.style.left       = isChecked ? '23px' : '3px';
}
</script>
@endsection
