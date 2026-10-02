@extends('layouts.admin')
@php $pageTitle = 'Ajouter un utilisateur'; @endphp
@section('title', 'Ajouter un utilisateur')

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

<div class="d-flex align-items-center justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;color:#0f172a;margin-bottom:.2rem">
            Ajouter un utilisateur
        </h4>
        <p style="color:#64748b;font-size:.875rem;margin:0">Créer un nouveau compte sur la plateforme.</p>
    </div>
    <a href="{{ route('admin.utilisateurs') }}" class="sp-btn sp-btn-ghost sp-btn-sm">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7" data-sp-animate>
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title"><i class="bi bi-person-plus-fill me-2" style="color:#dc2626"></i>Informations</h6>
            </div>
            <div class="sp-card-body">
                @if($errors->any())
                <div style="background:#fee2e2;border:1px solid #fecaca;border-radius:10px;
                            padding:.85rem 1rem;margin-bottom:1.25rem;font-size:.82rem;color:#dc2626">
                    <div style="font-weight:700;margin-bottom:.35rem">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        Veuillez corriger les erreurs suivantes :
                    </div>
                    <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
                @endif

                <form method="POST" action="{{ route('admin.utilisateurs.store') }}">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="sp-form-label">Nom complet *</label>
                            <input type="text" name="name" class="sp-form-control"
                                   style="{{ $errors->has('name') ? 'border-color:#e11d48!important' : '' }}"
                                   value="{{ old('name') }}" required placeholder="Mamadou Coulibaly">
                            @error('name')
                            <div style="font-size:.72rem;color:#e11d48;margin-top:.3rem;display:flex;align-items:center;gap:.3rem">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="sp-form-label">Adresse email *</label>
                            <input type="email" name="email" class="sp-form-control"
                                   style="{{ $errors->has('email') ? 'border-color:#e11d48!important' : '' }}"
                                   value="{{ old('email') }}" required placeholder="nom@exemple.com">
                            @error('email')
                            <div style="font-size:.72rem;color:#e11d48;margin-top:.3rem;display:flex;align-items:center;gap:.3rem">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="sp-form-label">Rôle *</label>
                            <select name="role_user" class="sp-form-control" required>
                                @foreach(['Stagiaire','Entreprise','Admin'] as $r)
                                <option value="{{ $r }}" {{ old('role_user') === $r ? 'selected' : '' }}>{{ $r }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label class="sp-form-label">Mot de passe *</label>
                            <input type="password" name="password" class="sp-form-control"
                                   style="{{ $errors->has('password') ? 'border-color:#e11d48!important' : '' }}"
                                   required placeholder="Min. 8 caractères">
                            @error('password')
                            <div style="font-size:.72rem;color:#e11d48;margin-top:.3rem;display:flex;align-items:center;gap:.3rem">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="sp-form-label">Confirmation *</label>
                            <input type="password" name="password_confirmation" class="sp-form-control"
                                   required placeholder="Répéter le mot de passe">
                        </div>
                    </div>
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('admin.utilisateurs') }}" class="sp-btn sp-btn-ghost">Annuler</a>
                        <button type="submit" class="sp-btn sp-btn-red">
                            <i class="bi bi-check2-circle"></i> Créer l'utilisateur
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5" data-sp-animate data-delay="100">
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title"><i class="bi bi-info-circle-fill me-2" style="color:#1447e6"></i>Informations</h6>
            </div>
            <div class="sp-card-body">
                <div class="d-flex flex-column gap-3">
                    @foreach([
                        ['Stagiaire','bi-mortarboard-fill','#9333ea','Peut chercher des stages et postuler aux offres.'],
                        ['Entreprise','bi-building-fill','#f97316','Peut publier des offres et gérer les candidatures.'],
                        ['Admin','bi-shield-fill','#dc2626','Accès complet au panneau d\'administration.'],
                    ] as [$role,$icon,$ic,$desc])
                    <div style="background:#f8fafc;border-radius:12px;padding:1rem;
                                border:1px solid var(--sp-border)">
                        <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.4rem">
                            <i class="bi {{ $icon }}" style="color:{{ $ic }};font-size:1rem"></i>
                            <span style="font-weight:700;font-size:.875rem;color:#0f172a">{{ $role }}</span>
                        </div>
                        <p style="font-size:.8rem;color:#64748b;margin:0;line-height:1.6">{{ $desc }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
