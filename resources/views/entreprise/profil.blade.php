@extends('layouts.entreprise')
@php $pageTitle = 'Profil entreprise'; @endphp
@section('title', 'Profil entreprise')

@section('content')

<div class="d-flex align-items-center justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;color:#0f172a;margin-bottom:.2rem">
            Profil entreprise
        </h4>
        <p style="color:#64748b;font-size:.88rem;margin:0">
            Complétez votre profil pour attirer les meilleurs stagiaires.
        </p>
    </div>
    <a href="{{ route('entreprise.dashboard') }}" class="sp-btn sp-btn-ghost sp-btn-sm">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="row g-4">

    {{-- ── Colonne gauche : carte identité ─────────────── --}}
    <div class="col-lg-4" data-sp-animate>

        <div class="sp-card mb-4">
            <div class="sp-card-body text-center">
                {{-- Logo / photo entreprise + Upload --}}
                @php $entAvatarUrl = Auth::user()->avatarUrl(); @endphp
                <form method="POST" action="{{ route('entreprise.profil.avatar') }}" enctype="multipart/form-data" id="entAvatarForm">
                    @csrf
                    <input type="file" name="avatar" id="entAvatarInput" accept="image/png,image/jpeg,image/webp" style="display:none"
                           onchange="if(this.files.length){ document.getElementById('entAvatarForm').submit(); }">
                    <div style="position:relative;display:inline-block;margin-bottom:.75rem">
                        @if($entAvatarUrl)
                        <div style="width:94px;height:94px;border-radius:20px;overflow:hidden;margin:0 auto;
                                    background:#ffffff;border:2px solid #e2e8f5;padding:4px;
                                    display:flex;align-items:center;justify-content:center;
                                    box-shadow:0 8px 24px rgba(15,23,42,.1)">
                            <img src="{{ $entAvatarUrl }}" alt="{{ Auth::user()->name }}" style="width:100%;height:100%;object-fit:contain;display:block">
                        </div>
                        @else
                        <div style="width:94px;height:94px;border-radius:20px;
                                    background:linear-gradient(135deg,#f97316,#fb923c);
                                    color:#fff;font-family:'Poppins',sans-serif;
                                    font-weight:900;font-size:2rem;
                                    display:flex;align-items:center;justify-content:center;
                                    margin:0 auto;box-shadow:0 8px 24px rgba(249,115,22,.25)">
                            {{ strtoupper(substr(Auth::user()->name ?? 'E', 0, 2)) }}
                        </div>
                        @endif
                        <button type="button"
                                onclick="document.getElementById('entAvatarInput').click()"
                                style="position:absolute;bottom:-6px;right:-6px;width:32px;height:32px;
                                       border-radius:50%;background:#1447e6;color:#fff;border:2.5px solid #fff;
                                       font-size:.78rem;cursor:pointer;display:flex;align-items:center;
                                       justify-content:center;box-shadow:0 3px 10px rgba(20,71,230,.35)"
                                title="Changer le logo / la photo">
                            <i class="bi bi-camera-fill"></i>
                        </button>
                    </div>
                </form>
                @error('avatar')
                <div style="color:#dc2626;font-size:.76rem;font-weight:600;margin-bottom:.5rem">{{ $message }}</div>
                @enderror
                @if(Auth::user()->avatar_path)
                <form method="POST" action="{{ route('entreprise.profil.avatar.delete') }}" class="mb-2"
                      onsubmit="return confirm('Supprimer votre logo / photo de profil ?')">
                    @csrf @method('DELETE')
                    <button type="submit" style="background:none;border:none;color:#ef4444;font-size:.74rem;font-weight:600;cursor:pointer;padding:0">
                        <i class="bi bi-trash3 me-1"></i>Supprimer la photo
                    </button>
                </form>
                @endif

                <h5 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:1.05rem;
                           color:#0f172a;margin-bottom:.2rem">
                    {{ Auth::user()->name }}
                </h5>
                <p style="font-size:.8rem;color:#94a3b8;margin-bottom:.85rem">
                    {{ Auth::user()->email }}
                </p>

                <div class="d-flex flex-wrap justify-content-center gap-2 mb-3">
                    <span style="background:#fff7ed;color:#f97316;font-size:.72rem;font-weight:700;
                                 padding:.28rem .85rem;border-radius:99px">
                        <i class="bi bi-building-fill me-1"></i>Entreprise
                    </span>
                    <span style="background:#dcfce7;color:#16a34a;font-size:.72rem;font-weight:700;
                                 padding:.28rem .85rem;border-radius:99px">
                        <i class="bi bi-patch-check-fill me-1"></i>Vérifié
                    </span>
                </div>

                {{-- Barre de complétion profil --}}
                <div class="text-start px-1">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:.75rem;font-weight:600;color:#64748b">Profil complété</span>
                        <span style="font-size:.75rem;font-weight:700;color:#f97316">70%</span>
                    </div>
                    <div style="height:7px;background:#e2e8f5;border-radius:99px;overflow:hidden">
                        <div style="width:70%;height:100%;
                                    background:linear-gradient(90deg,#f97316,#fb923c);
                                    border-radius:99px;transition:width .8s ease"></div>
                    </div>
                    <p style="font-size:.72rem;color:#94a3b8;margin-top:.4rem">
                        Ajoutez votre secteur et description pour atteindre 100%.
                    </p>
                </div>
            </div>
        </div>

        {{-- Coordonnées rapides --}}
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-info-circle-fill me-2" style="color:#1447e6"></i>
                    Informations rapides
                </h6>
            </div>
            <div class="sp-card-body">
                <div class="d-flex flex-column gap-3">
                    @php
                    $info = [
                        ['bi-geo-alt-fill','#f97316','Ville', $user->ville ?? 'Non renseignée'],
                        ['bi-telephone-fill','#16a34a','Téléphone', $user->telephone ?? 'Non renseigné'],
                        ['bi-globe','#1447e6','Site web', $user->site_web ?? 'Non renseigné'],
                        ['bi-people-fill','#9333ea','Employés', $user->nb_employes ?? 'Non renseigné'],
                    ];
                    @endphp
                    @foreach($info as [$icon,$ic,$label,$val])
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:34px;height:34px;border-radius:9px;
                                    background:{{ $ic }}1a;color:{{ $ic }};font-size:.9rem;
                                    display:flex;align-items:center;justify-content:center;
                                    flex-shrink:0">
                            <i class="bi {{ $icon }}"></i>
                        </div>
                        <div>
                            <div style="font-size:.72rem;color:#94a3b8;font-weight:600;
                                        text-transform:uppercase;letter-spacing:.06em">{{ $label }}</div>
                            <div style="font-size:.85rem;font-weight:600;color:#334155">{{ $val }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    {{-- ── Colonne droite : formulaire ──────────────────── --}}
    <div class="col-lg-8" data-sp-animate data-delay="100">
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-pencil-fill me-2" style="color:#f97316"></i>
                    Modifier le profil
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

                <form method="POST" action="{{ route('entreprise.profil.update') }}"
                      enctype="multipart/form-data">
                    @csrf @method('PATCH')

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="sp-form-label">Nom de l'entreprise *</label>
                            <input type="text" name="name" class="sp-form-control"
                                   value="{{ old('name', $user->name) }}" required
                                   placeholder="Orange Mali, BMS-SA…">
                        </div>
                        <div class="col-sm-6">
                            <label class="sp-form-label">Email *</label>
                            <input type="email" name="email" class="sp-form-control"
                                   value="{{ old('email', $user->email) }}" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="sp-form-label">Téléphone</label>
                            <input type="tel" name="telephone" class="sp-form-control"
                                   value="{{ old('telephone', $user->telephone ?? '') }}"
                                   placeholder="+223 70 00 00 00">
                        </div>
                        <div class="col-sm-6">
                            <label class="sp-form-label">Secteur d'activité</label>
                            <select name="secteur" class="sp-form-control">
                                <option value="">Sélectionner…</option>
                                @foreach(['Télécommunications','Finance & Banque','Informatique & Tech',
                                          'Commerce & Distribution','Énergie','Santé','BTP & Génie civil',
                                          'Médias & Communication','Transport & Logistique','Agriculture',
                                          'Éducation','Administration publique','Autre'] as $s)
                                <option value="{{ $s }}"
                                    {{ old('secteur', $user->secteur ?? '') === $s ? 'selected' : '' }}>
                                    {{ $s }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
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
                        <div class="col-sm-6">
                            <label class="sp-form-label">Adresse</label>
                            <input type="text" name="adresse" class="sp-form-control"
                                   value="{{ old('adresse', $user->adresse ?? '') }}"
                                   placeholder="ACI 2000, Hamdallaye…">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="sp-form-label">Site web</label>
                            <input type="url" name="site_web" class="sp-form-control"
                                   value="{{ old('site_web', $user->site_web ?? '') }}"
                                   placeholder="https://www.entreprise.ml">
                        </div>
                        <div class="col-sm-6">
                            <label class="sp-form-label">Nombre d'employés</label>
                            <select name="nb_employes" class="sp-form-control">
                                <option value="">Sélectionner…</option>
                                @foreach(['1 – 10','11 – 50','51 – 200','201 – 500','500 – 1000','+ 1000'] as $n)
                                <option value="{{ $n }}"
                                    {{ old('nb_employes', $user->nb_employes ?? '') === $n ? 'selected' : '' }}>
                                    {{ $n }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Réseaux sociaux --}}
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="sp-form-label">
                                <i class="bi bi-linkedin me-1" style="color:#0a66c2"></i>LinkedIn
                            </label>
                            <input type="url" name="linkedin" class="sp-form-control"
                                   value="{{ old('linkedin', $user->linkedin ?? '') }}"
                                   placeholder="https://linkedin.com/company/…">
                        </div>
                        <div class="col-sm-6">
                            <label class="sp-form-label">
                                <i class="bi bi-facebook me-1" style="color:#1877f2"></i>Facebook
                            </label>
                            <input type="url" name="facebook" class="sp-form-control"
                                   value="{{ old('facebook', $user->facebook ?? '') }}"
                                   placeholder="https://facebook.com/…">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="sp-form-label">Description de l'entreprise</label>
                        <textarea name="description" rows="4" class="sp-form-control"
                                  placeholder="Présentez votre entreprise, sa mission, ses valeurs et ce qu'elle offre aux stagiaires…">{{ old('description', $user->description ?? '') }}</textarea>
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('entreprise.dashboard') }}" class="sp-btn sp-btn-ghost">
                            Annuler
                        </a>
                        <button type="submit" class="sp-btn sp-btn-orange">
                            <i class="bi bi-check2-circle"></i> Enregistrer les modifications
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>
@endsection
