@extends('layouts.admin')
@php $pageTitle = 'Paramètres'; @endphp
@section('title', 'Paramètres de la plateforme')

@section('content')

{{-- ── Bouton retour au tableau de bord ──────────────────── --}}
<div style="margin-bottom:1.5rem">
    <a href="{{ route('admin.dashboard') }}"
       style="display:inline-flex;align-items:center;gap:.5rem;
              padding:.5rem 1rem;border-radius:10px;
              background:#f8fafc;color:#dc2626;text-decoration:none;
              font-size:.85rem;font-weight:600;
              transition:all .2s;border:1px solid #e2e8f5"
       onmouseover="this.style.background='#fee2e2';this.style.borderColor='#dc2626'"
       onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f5'">
        <i class="bi bi-arrow-left"></i> Retour au tableau de bord
    </a>
</div>

<div class="mb-4" data-sp-animate>
    <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;color:#0f172a;margin-bottom:.2rem">
        Paramètres de la plateforme
    </h4>
    <p style="color:#64748b;font-size:.875rem;margin:0">
        Configurez BamaStages directement depuis l'interface.
    </p>
</div>

@php
$activeTab = request('tab', 'general');
$tabs = [
    ['general',        'bi-sliders',        'Général'],
    ['securite',       'bi-shield-lock-fill','Sécurité'],
    ['notifications',  'bi-bell-fill',      'Notifications'],
    ['confidentialite','bi-eye-slash-fill', 'Confidentialité'],
];
@endphp

<div class="row g-4">

    {{-- Navigation onglets --}}
    <div class="col-lg-3" data-sp-animate>
        <div class="sp-card">
            <div class="sp-card-body p-2">
                @foreach($tabs as [$id,$icon,$label])
                @php $isActiveTab = ($activeTab === $id); @endphp
                <a href="{{ route('admin.parametres') }}?tab={{ $id }}"
                   class="adm-param-tab {{ $isActiveTab ? 'active' : '' }}"
                   style="display:flex;align-items:center;gap:.75rem;padding:.7rem .9rem;
                          border-radius:10px;font-size:.875rem;
                          font-weight:{{ $isActiveTab ? '700' : '500' }};
                          color:{{ $isActiveTab ? '#dc2626' : '#64748b' }};
                          background:{{ $isActiveTab ? '#fee2e2' : 'transparent' }};
                          text-decoration:none;margin-bottom:2px;transition:all .2s">
                    <i class="bi {{ $icon }}" style="font-size:1rem;width:20px;text-align:center;color:#dc2626"></i>
                    {{ $label }}
                    @if($isActiveTab)
                    <i class="bi bi-chevron-right ms-auto" style="font-size:.7rem"></i>
                    @endif
                </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Contenu onglet --}}
    <div class="col-lg-9" data-sp-animate data-delay="100">

        @if($activeTab === 'general')
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title"><i class="bi bi-sliders me-2" style="color:#dc2626"></i>Paramètres généraux</h6>
            </div>
            <div class="sp-card-body">
                <form method="POST" action="{{ route('admin.parametres.update') }}">
                    @csrf @method('PATCH')
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="sp-form-label">Nom de la plateforme *</label>
                            <input type="text" name="site_name" class="sp-form-control"
                                   value="{{ old('site_name', $settings->site_name ?? 'BamaStages') }}" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="sp-form-label">Email de contact *</label>
                            <input type="email" name="contact_email" class="sp-form-control"
                                   value="{{ old('contact_email', $settings->contact_email ?? 'bamastages2@gmail.com') }}" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="sp-form-label">Téléphone</label>
                            <input type="tel" name="contact_phone" class="sp-form-control"
                                   value="{{ old('contact_phone', $settings->contact_phone ?? '+223 73 50 50 18') }}">
                        </div>
                        <div class="col-sm-6">
                            <label class="sp-form-label">Site web</label>
                            <input type="url" name="site_url" class="sp-form-control"
                                   value="{{ old('site_url', $settings->site_url ?? 'https://www.bamastages.ml') }}">
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="sp-form-label">LinkedIn</label>
                            <input type="url" name="linkedin" class="sp-form-control"
                                   value="{{ old('linkedin') }}" placeholder="https://linkedin.com/company/bamastages">
                        </div>
                        <div class="col-sm-6">
                            <label class="sp-form-label">Facebook</label>
                            <input type="url" name="facebook" class="sp-form-control"
                                   value="{{ old('facebook') }}" placeholder="https://facebook.com/bamastages">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="sp-form-label">Description de la plateforme</label>
                        <textarea name="description" rows="3" class="sp-form-control"
                                  placeholder="BamaStages – La plateforme N°1 de mise en relation stagiaires–entreprises au Mali.">{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="sp-form-label">Inscriptions</label>
                        <div class="d-flex flex-column gap-2">
                            @foreach(['Ouvrir les inscriptions stagiaires','Ouvrir les inscriptions entreprises','Activer la vérification email'] as $opt)
                            <label style="display:flex;align-items:center;gap:.65rem;font-size:.875rem;color:#334155;cursor:pointer">
                                <input type="checkbox" checked style="accent-color:#dc2626;width:15px;height:15px">
                                {{ $opt }}
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="d-flex gap-2 justify-content-end">
                        <button type="submit" class="sp-btn sp-btn-red">
                            <i class="bi bi-check2-circle"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @elseif($activeTab === 'securite')
        <div class="sp-card mb-4">
            <div class="sp-card-header">
                <h6 class="sp-card-title"><i class="bi bi-key-fill me-2" style="color:#dc2626"></i>Modifier mon mot de passe</h6>
            </div>
            <div class="sp-card-body">
                @if (session('status') === 'password-updated')
                    <div class="alert alert-success py-2 px-3 mb-3" style="font-size:.85rem;border-radius:10px">
                        <i class="bi bi-check-circle-fill me-1"></i> Votre mot de passe a été mis à jour avec succès.
                    </div>
                @endif
                <form method="POST" action="{{ route('password.update') }}" class="row g-3">
                    @csrf
                    @method('PUT')
                    <div class="col-12">
                        <label for="update_password_current_password" class="sp-form-label">Mot de passe actuel</label>
                        <input id="update_password_current_password" name="current_password" type="password" class="sp-form-control" autocomplete="current-password" required>
                        @error('current_password', 'updatePassword')
                            <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="update_password_password" class="sp-form-label">Nouveau mot de passe</label>
                        <input id="update_password_password" name="password" type="password" class="sp-form-control" autocomplete="new-password" required>
                        @error('password', 'updatePassword')
                            <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="update_password_password_confirmation" class="sp-form-label">Confirmer le nouveau mot de passe</label>
                        <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="sp-form-control" autocomplete="new-password" required>
                        @error('password_confirmation', 'updatePassword')
                            <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12">
                        <button type="submit" class="sp-btn sp-btn-red">
                            <i class="bi bi-shield-check"></i> Mettre à jour le mot de passe
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title"><i class="bi bi-shield-lock-fill me-2" style="color:#dc2626"></i>Sécurité</h6>
            </div>
            <div class="sp-card-body">
                <div class="d-flex flex-column gap-4">
                    @foreach([
                        ['Authentification à deux facteurs (2FA)','Ajouter une couche de sécurité supplémentaire pour les comptes Admin.',false],
                        ['Historique des connexions','Enregistrer et afficher l\'historique des connexions des administrateurs.',true],
                        ['Blocage automatique (brute force)','Bloquer automatiquement après 5 tentatives échouées.',true],
                        ['Notification de nouvelle connexion','Envoyer un email lors d\'une connexion depuis un nouvel appareil.',true],
                    ] as [$title,$desc,$checked])
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;
                                padding-bottom:1rem;border-bottom:1px solid #f1f5f9">
                        <div>
                            <div style="font-weight:700;font-size:.9rem;color:#0f172a;margin-bottom:.2rem">{{ $title }}</div>
                            <div style="font-size:.8rem;color:#64748b">{{ $desc }}</div>
                        </div>
                        <label style="position:relative;display:inline-flex;align-items:center;cursor:pointer;flex-shrink:0">
                            <input type="checkbox" {{ $checked ? 'checked' : '' }}
                                   style="opacity:0;width:0;height:0;position:absolute">
                            <div style="width:44px;height:24px;border-radius:99px;
                                        background:{{ $checked ? '#dc2626' : '#e2e8f5' }};
                                        position:relative;transition:background .2s;cursor:pointer"
                                 onclick="const d=this;d.style.background=d.style.background==='rgb(220, 38, 38)'?'#e2e8f5':'#dc2626';const t=d.querySelector('div');t.style.left=d.style.background==='rgb(220, 38, 38)'?'23px':'3px'">
                                <div style="position:absolute;top:3px;left:{{ $checked ? '23px' : '3px' }};
                                            width:18px;height:18px;border-radius:50%;background:#fff;
                                            box-shadow:0 1px 4px rgba(0,0,0,.2);transition:left .2s"></div>
                            </div>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        @elseif($activeTab === 'notifications')
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title"><i class="bi bi-bell-fill me-2" style="color:#dc2626"></i>Préférences notifications</h6>
            </div>
            <div class="sp-card-body">
                <p style="font-size:.875rem;color:#64748b;margin-bottom:1rem">
                    Les emails de notifications système sont gérés automatiquement.
                    Pour envoyer des annonces personnalisées, utilisez la section "Notifications" du menu.
                </p>
                <div style="background:#fee2e2;border:1px solid #fecaca;border-radius:12px;
                           padding:1rem;text-align:center">
                    <i class="bi bi-info-circle-fill" style="color:#dc2626;font-size:1.2rem;margin-bottom:.5rem;display:block"></i>
                    <p style="margin:0;font-size:.875rem;color:#dc2626">
                        Cette section affiche les paramètres de notification système.
                        Les modifications se font via l'écran "Envoyer une annonce".
                    </p>
                </div>
            </div>
        </div>

        @elseif($activeTab === 'confidentialite')
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title"><i class="bi bi-eye-slash-fill me-2" style="color:#dc2626"></i>Confidentialité</h6>
            </div>
            <div class="sp-card-body">
                <p style="font-size:.875rem;color:#64748b;margin-bottom:1rem">
                    Les politiques de confidentialité et conditions d'utilisation doivent être configurées
                    via les fichiers de configuration de l'application.
                </p>
                <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;
                           padding:1rem;text-align:center">
                    <i class="bi bi-info-circle-fill" style="color:#1447e6;font-size:1.2rem;margin-bottom:.5rem;display:block"></i>
                    <p style="margin:0;font-size:.875rem;color:#1447e6">
                        Modifiez les politiques directement en contact avec votre équipe technique.
                    </p>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection

@section('page-css')
.adm-param-tab:hover:not(.active) { background: #f8fafc !important; color: #334155 !important }
@endsection
