@extends('layouts.entreprise')
@php $pageTitle = 'Paramètres'; @endphp
@section('title', 'Paramètres')

@section('content')

{{-- ── Bouton retour au tableau de bord ──────────────────── --}}
<div style="margin-bottom:1.5rem">
    <a href="{{ route('entreprise.dashboard') }}"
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

{{-- En-tête --}}
<div class="d-flex align-items-center justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;
                   color:#0f172a;margin-bottom:.2rem">
            Paramètres
        </h4>
        <p style="color:#64748b;font-size:.88rem;margin:0">
            Configurez vos préférences et paramètres de compte.
        </p>
    </div>
</div>

<div class="row g-4" data-sp-animate>

    {{-- Colonne gauche: Formulaires --}}
    <div class="col-lg-6">

        {{-- Email et Téléphone --}}
        <div class="sp-card mb-4">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-envelope-fill me-2"></i> Informations de contact
                </h6>
            </div>
            <div class="sp-card-body">
                <form action="{{ route('entreprise.parametres.update') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label class="sp-form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                               class="sp-form-control" required>
                        @error('email')
                            <div class="text-danger mt-1" style="font-size:.8rem">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="sp-form-label">Téléphone</label>
                        <input type="tel" name="telephone" value="{{ old('telephone', Auth::user()->telephone ?? '') }}"
                               placeholder="+223 XX XX XX XX"
                               class="sp-form-control">
                    </div>

                    <button type="submit" class="sp-btn sp-btn-primary w-100">
                        <i class="bi bi-check-circle-fill"></i> Enregistrer
                    </button>
                </form>
            </div>
        </div>

        {{-- Changement de mot de passe --}}
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-shield-lock-fill me-2"></i> Mot de passe
                </h6>
            </div>
            <div class="sp-card-body">
                <form action="{{ route('entreprise.password.update') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label class="sp-form-label">Mot de passe actuel</label>
                        <input type="password" name="current_password" class="sp-form-control" required>
                        @error('current_password')
                            <div class="text-danger mt-1" style="font-size:.8rem">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="sp-form-label">Nouveau mot de passe</label>
                        <input type="password" name="password" class="sp-form-control" required>
                        @error('password')
                            <div class="text-danger mt-1" style="font-size:.8rem">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="sp-form-label">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" class="sp-form-control" required>
                    </div>

                    <button type="submit" class="sp-btn sp-btn-primary w-100">
                        <i class="bi bi-check-circle-fill"></i> Mettre à jour
                    </button>
                </form>
            </div>
        </div>

    </div>

    {{-- Colonne droite: Préférences --}}
    <div class="col-lg-6">

        {{-- Notifications --}}
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-bell-fill me-2"></i> Notifications
                </h6>
            </div>
            <div class="sp-card-body">

                <label style="display:flex;align-items:flex-start;gap:1rem;padding:.85rem 0;
                             cursor:pointer;border-bottom:1px solid var(--sp-border)">
                    <input type="checkbox" checked style="flex-shrink:0;margin-top:.2rem">
                    <div>
                        <div style="font-weight:600;font-size:.9rem;color:var(--sp-text)">
                            Nouvelles candidatures
                        </div>
                        <div style="font-size:.8rem;color:var(--sp-text-soft);margin-top:.2rem">
                            Recevez une notification pour chaque candidature reçue
                        </div>
                    </div>
                </label>

                <label style="display:flex;align-items:flex-start;gap:1rem;padding:.85rem 0;
                             cursor:pointer;border-bottom:1px solid var(--sp-border)">
                    <input type="checkbox" checked style="flex-shrink:0;margin-top:.2rem">
                    <div>
                        <div style="font-weight:600;font-size:.9rem;color:var(--sp-text)">
                            Rappels hebdomadaires
                        </div>
                        <div style="font-size:.8rem;color:var(--sp-text-soft);margin-top:.2rem">
                            Reçevez un résumé chaque lundi
                        </div>
                    </div>
                </label>

                <label style="display:flex;align-items:flex-start;gap:1rem;padding:.85rem 0;
                             cursor:pointer">
                    <input type="checkbox" style="flex-shrink:0;margin-top:.2rem">
                    <div>
                        <div style="font-weight:600;font-size:.9rem;color:var(--sp-text)">
                            Messages directs
                        </div>
                        <div style="font-size:.8rem;color:var(--sp-text-soft);margin-top:.2rem">
                            Notifiez-moi des nouveaux messages
                        </div>
                    </div>
                </label>

            </div>
        </div>

    </div>

</div>

@endsection
