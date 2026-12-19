@extends('layouts.stagiaire')

@php $pageTitle = 'Mon profil'; @endphp
@section('title', 'Mon profil')

@section('content')

{{-- ── En-tête page ──────────────────────────────────────── --}}
<div class="d-flex align-items-center justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;
                   color:#0f172a;margin-bottom:.2rem">Mon profil</h4>
        <p style="color:#64748b;font-size:.88rem;margin:0">
            Complétez votre profil pour augmenter vos chances d'être recruté.
        </p>
    </div>
    <a href="{{ route('stagiaire.dashboard') }}"
       class="sp-btn sp-btn-ghost sp-btn-sm">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="row g-4">

    {{-- ── Colonne gauche : carte identité ─────────────────── --}}
    <div class="col-lg-4" data-sp-animate>

        {{-- Carte identité --}}
        <div class="sp-card mb-3">
            <div class="sp-card-body text-center">
                {{-- Avatar + Upload photo --}}
                @php $avatarUrl = $user->avatarUrl(); @endphp
                <form method="POST" action="{{ route('stagiaire.profil.avatar') }}" enctype="multipart/form-data" id="stagAvatarForm">
                    @csrf
                    <input type="file" name="avatar" id="stagAvatarInput" accept="image/png,image/jpeg,image/webp" style="display:none"
                           onchange="if(this.files.length){ document.getElementById('stagAvatarForm').submit(); }">
                    <div style="position:relative;display:inline-block;margin-bottom:.75rem">
                        @if($avatarUrl)
                        <div style="width:94px;height:94px;border-radius:50%;overflow:hidden;margin:0 auto;border:4px solid #eff6ff;box-shadow:0 6px 18px rgba(20,71,230,.15);background:#fff">
                            <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" style="width:100%;height:100%;object-fit:cover;display:block">
                        </div>
                        @else
                        <div style="width:94px;height:94px;border-radius:50%;
                                    background:linear-gradient(135deg,#1447e6,#60a5fa);
                                    color:#fff;font-family:'Poppins',sans-serif;
                                    font-weight:800;font-size:2rem;
                                    display:flex;align-items:center;justify-content:center;
                                    margin:0 auto;border:4px solid #eff6ff">
                            {{ strtoupper(substr($user->name ?? 'S', 0, 2)) }}
                        </div>
                        @endif
                        <button type="button"
                                onclick="document.getElementById('stagAvatarInput').click()"
                                style="position:absolute;bottom:0;right:0;
                                       width:32px;height:32px;border-radius:50%;
                                       background:#1447e6;color:#fff;border:2.5px solid #fff;
                                       font-size:.78rem;cursor:pointer;display:flex;
                                       align-items:center;justify-content:center;
                                       box-shadow:0 3px 10px rgba(20,71,230,.35)"
                                title="Changer la photo de profil">
                            <i class="bi bi-camera-fill"></i>
                        </button>
                    </div>
                </form>
                @error('avatar')
                <div style="color:#dc2626;font-size:.76rem;font-weight:600;margin-bottom:.5rem">{{ $message }}</div>
                @enderror
                @if($user->avatar_path)
                <form method="POST" action="{{ route('stagiaire.profil.avatar.delete') }}" class="mb-2"
                      onsubmit="return confirm('Supprimer votre photo de profil ?')">
                    @csrf @method('DELETE')
                    <button type="submit" style="background:none;border:none;color:#ef4444;font-size:.74rem;font-weight:600;cursor:pointer;padding:0">
                        <i class="bi bi-trash3 me-1"></i>Supprimer la photo
                    </button>
                </form>
                @endif

                <h5 style="font-family:'Poppins',sans-serif;font-weight:700;
                           font-size:1.05rem;color:#0f172a;margin-bottom:.2rem">
                    {{ $user->name }}
                </h5>
                <p style="font-size:.8rem;color:#94a3b8;margin-bottom:.85rem">
                    {{ $user->email }}
                </p>

                {{-- Badges rôle + ville --}}
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-3">
                    <span style="background:#eff6ff;color:#1447e6;font-size:.72rem;
                                 font-weight:700;padding:.28rem .85rem;border-radius:99px">
                        <i class="bi bi-mortarboard-fill me-1"></i>Stagiaire
                    </span>
                    @if($user->ville)
                    <span style="background:#dcfce7;color:#16a34a;font-size:.72rem;
                                 font-weight:700;padding:.28rem .85rem;border-radius:99px">
                        <i class="bi bi-geo-alt-fill me-1"></i>{{ $user->ville }}, Mali
                    </span>
                    @endif
                </div>

                {{-- Barre complétion --}}
                <div class="text-start px-1">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:.75rem;font-weight:600;color:#64748b">
                            Profil complété
                        </span>
                        <span style="font-size:.75rem;font-weight:700;color:#1447e6">60%</span>
                    </div>
                    <div style="height:7px;background:#e2e8f5;border-radius:99px;overflow:hidden">
                        <div style="width:60%;height:100%;
                                    background:linear-gradient(90deg,#1447e6,#60a5fa);
                                    border-radius:99px"></div>
                    </div>
                    <p style="font-size:.72rem;color:#94a3b8;margin-top:.4rem">
                        Ajoutez votre téléphone, université et biographie pour atteindre 100%.
                    </p>
                </div>
            </div>
        </div>

        {{-- CV status --}}
        <div class="sp-card">
            <div class="sp-card-body d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;border-radius:12px;
                            background:{{ $user->cv_path ? '#dcfce7' : '#fef3c7' }};
                            color:{{ $user->cv_path ? '#16a34a' : '#d97706' }};
                            font-size:1.25rem;display:flex;align-items:center;
                            justify-content:center;flex-shrink:0">
                    <i class="bi {{ $user->cv_path ? 'bi-file-earmark-check-fill' : 'bi-file-earmark-x' }}"></i>
                </div>
                <div style="flex:1;min-width:0">
                    <div style="font-weight:700;font-size:.875rem;color:#0f172a">Mon CV</div>
                    <div style="font-size:.75rem;color:#94a3b8">
                        {{ $user->cv_path ? 'CV importé et disponible' : 'Aucun CV importé' }}
                    </div>
                </div>
                <a href="{{ route('stagiaire.cv') }}"
                   class="sp-btn sp-btn-ghost sp-btn-sm flex-shrink-0">
                    Gérer
                </a>
            </div>
        </div>

    </div>

    {{-- ── Colonne droite : formulaire profil ──────────────── --}}
    <div class="col-lg-8" data-sp-animate data-delay="100">
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-pencil-fill me-2" style="color:#1447e6"></i>
                    Informations personnelles
                </h6>
            </div>
            <div class="sp-card-body">

                @if($errors->any())
                <div class="alert alert-danger rounded-3 mb-4" style="font-size:.875rem">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('stagiaire.profil.update') }}">
                    @csrf @method('PATCH')

                    {{-- Ligne 1 --}}
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="sp-form-label">Nom complet *</label>
                            <input type="text" name="name" class="sp-form-control"
                                   value="{{ old('name', $user->name) }}" required
                                   placeholder="Mamadou Coulibaly">
                        </div>
                        <div class="col-sm-6">
                            <label class="sp-form-label">Email *</label>
                            <input type="email" name="email" class="sp-form-control"
                                   value="{{ old('email', $user->email) }}" required
                                   placeholder="mamadou@example.com">
                        </div>
                    </div>

                    {{-- Ligne 2 --}}
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="sp-form-label">Téléphone</label>
                            <input type="tel" name="telephone" class="sp-form-control"
                                   value="{{ old('telephone', $user->telephone ?? '') }}"
                                   placeholder="+223 70 00 00 00">
                        </div>
                        <div class="col-sm-6">
                            <label class="sp-form-label">Ville</label>
                            <select name="ville" class="sp-form-control">
                                @foreach(['Bamako','Sikasso','Mopti','Ségou','Kayes','Gao','Tombouctou','Kidal'] as $v)
                                <option value="{{ $v }}"
                                        {{ old('ville', $user->ville ?? 'Bamako') === $v ? 'selected' : '' }}>
                                    {{ $v }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Ligne 3 --}}
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="sp-form-label">Université / École</label>
                            <input type="text" name="universite" class="sp-form-control"
                                   value="{{ old('universite', $user->universite ?? '') }}"
                                   placeholder="USTTB, FSEG, IUG…">
                        </div>
                        <div class="col-sm-6">
                            <label class="sp-form-label">Filière</label>
                            <input type="text" name="filiere" class="sp-form-control"
                                   value="{{ old('filiere', $user->filiere ?? '') }}"
                                   placeholder="Informatique, Finance, Marketing…">
                        </div>
                    </div>

                    {{-- Ligne 4 --}}
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="sp-form-label">Niveau d'étude</label>
                            <select name="niveau" class="sp-form-control">
                                @foreach(['Bac','Bac+1','Bac+2','Bac+3','Bac+4','Bac+5','Doctorat'] as $n)
                                <option value="{{ $n }}"
                                        {{ old('niveau', $user->niveau ?? 'Bac+3') === $n ? 'selected' : '' }}>
                                    {{ $n }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="sp-form-label">Disponibilité</label>
                            <select name="disponibilite" class="sp-form-control">
                                @foreach(['Immédiate','Dans 1 mois','Dans 3 mois','Dans 6 mois'] as $d)
                                <option>{{ $d }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Compétences --}}
                    <div class="mb-3">
                        <label class="sp-form-label">Compétences (séparées par des virgules)</label>
                        <input type="text" name="competences" class="sp-form-control"
                               value="{{ old('competences', $user->competences ?? '') }}"
                               placeholder="PHP, Laravel, HTML, CSS, JavaScript…">
                        <div style="font-size:.72rem;color:#94a3b8;margin-top:.35rem">
                            Ex : PHP, Laravel, HTML, CSS, JavaScript, Excel, Photoshop
                        </div>
                    </div>

                    {{-- Expériences --}}
                    <div class="mb-3">
                        <label class="sp-form-label">Expériences professionnelles</label>
                        <textarea name="experiences" rows="3" class="sp-form-control"
                                  placeholder="Décrivez vos expériences passées (stages, projets, bénévolat…)">{{ old('experiences', $user->experiences ?? '') }}</textarea>
                    </div>

                    {{-- Biographie --}}
                    <div class="mb-4">
                        <label class="sp-form-label">Biographie / À propos de moi</label>
                        <textarea name="biographie" rows="4" class="sp-form-control"
                                  placeholder="Présentez-vous en quelques phrases : vos objectifs, votre motivation, ce que vous apportez…">{{ old('biographie', $user->biographie ?? '') }}</textarea>
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('stagiaire.dashboard') }}"
                           class="sp-btn sp-btn-ghost">Annuler</a>
                        <button type="submit" class="sp-btn sp-btn-primary">
                            <i class="bi bi-check2-circle"></i> Enregistrer les modifications
                        </button>
                    </div>

                </form>
            </div>
        </div>

        {{-- Section compétences affichées --}}
        @php
        $competences = array_filter(
            array_map('trim', explode(',', $user->competences ?? ''))
        );
        @endphp
        @if(!empty($competences))
        <div class="sp-card mt-4">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-tags-fill me-2" style="color:#9333ea"></i>
                    Compétences
                </h6>
            </div>
            <div class="sp-card-body">
                <div class="d-flex flex-wrap gap-2">
                    @foreach($competences as $comp)
                    <span style="background:#f1f5f9;color:#334155;font-size:.8rem;
                                 font-weight:600;padding:.35rem 1rem;border-radius:99px;
                                 border:1.5px solid #e2e8f5;transition:all .2s"
                          onmouseover="this.style.background='#eff6ff';this.style.borderColor='#1447e6';this.style.color='#1447e6'"
                          onmouseout="this.style.background='#f1f5f9';this.style.borderColor='#e2e8f5';this.style.color='#334155'">
                        {{ $comp }}
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

@endsection
