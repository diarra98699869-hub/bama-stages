@extends('layouts.admin')
@php $pageTitle = 'Modifier l\'utilisateur'; @endphp
@section('title', 'Modifier un utilisateur')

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
            Modifier l'utilisateur
        </h4>
        <p style="color:#64748b;font-size:.875rem;margin:0">{{ $user->email }}</p>
    </div>
    <a href="{{ route('admin.utilisateurs') }}" class="sp-btn sp-btn-ghost sp-btn-sm">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7" data-sp-animate>
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title"><i class="bi bi-pencil-fill me-2" style="color:#dc2626"></i>Modifier les informations</h6>
            </div>
            <div class="sp-card-body">
                @if($errors->any())
                <div style="background:#fee2e2;border:1px solid #fecaca;border-radius:10px;
                            padding:.85rem 1rem;margin-bottom:1.25rem;font-size:.82rem;color:#dc2626">
                    <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
                @endif

                <form method="POST" action="{{ route('admin.utilisateurs.update', $user->id) }}">
                    @csrf @method('PATCH')
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="sp-form-label">Nom complet *</label>
                            <input type="text" name="name" class="sp-form-control"
                                   value="{{ old('name', $user->name) }}" required
                                   style="{{ $errors->has('name') ? 'border-color:#dc2626' : '' }}">
                            @error('name')
                            <div style="font-size:.72rem;color:#dc2626;margin-top:.3rem;display:flex;align-items:center;gap:.3rem">
                                <i class="bi bi-exclamation-circle-fill"></i>{{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="sp-form-label">Email *</label>
                            <input type="email" name="email" class="sp-form-control"
                                   value="{{ old('email', $user->email) }}" required
                                   style="{{ $errors->has('email') ? 'border-color:#dc2626' : '' }}">
                            @error('email')
                            <div style="font-size:.72rem;color:#dc2626;margin-top:.3rem;display:flex;align-items:center;gap:.3rem">
                                <i class="bi bi-exclamation-circle-fill"></i>{{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="sp-form-label">Rôle *</label>
                        <select name="role_user" class="sp-form-control" required>
                            @foreach(['Stagiaire','Entreprise','Admin'] as $r)
                            <option value="{{ $r }}" {{ old('role_user', $user->role_user) === $r ? 'selected' : '' }}>{{ $r }}</option>
                            @endforeach
                        </select>
                        @error('role_user')
                        <div style="font-size:.72rem;color:#dc2626;margin-top:.3rem">{{ $message }}</div>
                        @enderror
                    </div>
                    @if(Auth::user()->isSuperAdmin())
                    <div class="mb-4">
                        <label class="sp-form-label">Nouveau mot de passe <span style="font-weight:400;text-transform:none;color:#94a3b8">(laisser vide pour ne pas changer)</span></label>
                        <input type="password" name="password" class="sp-form-control" placeholder="Min. 8 caractères" autocomplete="new-password">
                        @error('password')
                        <div style="font-size:.72rem;color:#dc2626;margin-top:.3rem">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('admin.utilisateurs') }}" class="sp-btn sp-btn-ghost">
                            <i class="bi bi-arrow-left"></i> Annuler
                        </a>
                        <button type="submit" class="sp-btn sp-btn-red">
                            <i class="bi bi-check2-circle"></i> Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Infos utilisateur à droite --}}
    <div class="col-lg-5" data-sp-animate data-delay="100">
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-person-circle me-2" style="color:#1447e6"></i>Informations actuelles
                </h6>
            </div>
            <div class="sp-card-body">
                <div class="d-flex flex-column gap-3">
                    @php
                    $roleMap = [
                        'Stagiaire'  => ['#fdf4ff','#9333ea','bi-mortarboard-fill'],
                        'Entreprise' => ['#fff7ed','#f97316','bi-building-fill'],
                        'Admin'      => ['#fee2e2','#dc2626','bi-shield-fill'],
                    ];
                    [$rb,$rc,$ri] = $roleMap[$user->role_user] ?? ['#f1f5f9','#64748b','bi-person-fill'];
                    @endphp
                    <div style="display:flex;align-items:center;gap:.85rem">
                        @php $partnerLogo = $user->partnerLogoUrl(); @endphp
                        @if($partnerLogo)
                        <div style="width:48px;height:48px;border-radius:12px;
                                    background:#ffffff;border:1px solid #e2e8f5;padding:4px;
                                    display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden">
                            <img src="{{ $partnerLogo }}" alt="{{ $user->name }}" style="width:100%;height:100%;object-fit:contain">
                        </div>
                        @else
                        <div style="width:48px;height:48px;border-radius:50%;
                                    background:{{ $rc }}20;color:{{ $rc }};
                                    font-weight:800;font-size:1rem;
                                    display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        @endif
                        <div>
                            <div style="font-weight:700;font-size:.9rem;color:var(--a-text)">{{ $user->name }}</div>
                            <div style="font-size:.75rem;color:var(--a-text-muted)">{{ $user->email }}</div>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;
                                padding:.75rem;background:var(--a-surface2);border-radius:10px">
                        <span style="font-size:.8rem;color:var(--a-text-soft)">Rôle actuel</span>
                        <span style="background:{{ $rb }};color:{{ $rc }};font-size:.72rem;font-weight:700;
                                     padding:.2rem .7rem;border-radius:99px;
                                     display:inline-flex;align-items:center;gap:.3rem">
                            <i class="bi {{ $ri }}"></i> {{ $user->role_user }}
                        </span>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;
                                padding:.75rem;background:var(--a-surface2);border-radius:10px">
                        <span style="font-size:.8rem;color:var(--a-text-soft)">Statut du compte</span>
                        @if($user->email_verified_at)
                        <span style="background:#dcfce7;color:#15803d;font-size:.72rem;font-weight:700;padding:.2rem .65rem;border-radius:99px">
                            <i class="bi bi-check-circle-fill me-1"></i>Actif / Vérifié
                        </span>
                        @else
                        <span style="background:#fef3c7;color:#b45309;font-size:.72rem;font-weight:700;padding:.2rem .65rem;border-radius:99px">
                            <i class="bi bi-clock-fill me-1"></i>Non vérifié / Inactif
                        </span>
                        @endif
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;
                                padding:.75rem;background:var(--a-surface2);border-radius:10px">
                        <span style="font-size:.8rem;color:var(--a-text-soft)">Inscrit le</span>
                        <span style="font-size:.8rem;font-weight:600;color:var(--a-text-mid)">
                            {{ $user->created_at->format('d/m/Y à H:i') }}
                        </span>
                    </div>

                    @if($user->role_user === 'Entreprise')
                        <div style="border-top:1px solid var(--a-border);padding-top:.75rem;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--a-text-muted)">
                            Fiche Entreprise
                        </div>
                        @foreach([
                            ['Offres publiées', ($user->offres_count ?? 0) . ' offre(s)'],
                            ['Secteur d\'activité', $user->secteur],
                            ['Téléphone', $user->telephone],
                            ['Ville', $user->ville],
                            ['Adresse', $user->adresse],
                            ['Effectif', $user->nb_employes],
                        ] as [$kLabel, $kVal])
                        @if(!empty($kVal))
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding:.65rem .75rem;background:var(--a-surface2);border-radius:10px">
                            <span style="font-size:.78rem;color:var(--a-text-soft)">{{ $kLabel }}</span>
                            <span style="font-size:.8rem;font-weight:600;color:var(--a-text);text-align:right">{{ $kVal }}</span>
                        </div>
                        @endif
                        @endforeach
                        @if($user->site_web)
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding:.65rem .75rem;background:var(--a-surface2);border-radius:10px">
                            <span style="font-size:.78rem;color:var(--a-text-soft)">Site web</span>
                            <a href="{{ $user->site_web }}" target="_blank" rel="noopener" style="font-size:.8rem;font-weight:600;color:#2563eb;word-break:break-all">
                                {{ $user->site_web }} <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        </div>
                        @endif
                        @if($user->description)
                        <div style="padding:.75rem;background:var(--a-surface2);border-radius:10px">
                            <div style="font-size:.75rem;font-weight:700;color:var(--a-text-soft);margin-bottom:.35rem">Description</div>
                            <div style="font-size:.8rem;color:var(--a-text-mid);line-height:1.55">{{ $user->description }}</div>
                        </div>
                        @endif
                    @elseif($user->role_user === 'Stagiaire')
                        <div style="border-top:1px solid var(--a-border);padding-top:.75rem;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--a-text-muted)">
                            Fiche Stagiaire
                        </div>
                        @foreach([
                            ['Candidatures', ($user->candidatures_count ?? 0) . ' envoyée(s)'],
                            ['Téléphone', $user->telephone],
                            ['Ville', $user->ville],
                            ['Université', $user->universite],
                            ['Filière', $user->filiere],
                            ['Niveau', $user->niveau],
                            ['Disponibilité', $user->disponibilite],
                        ] as [$kLabel, $kVal])
                        @if(!empty($kVal))
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding:.65rem .75rem;background:var(--a-surface2);border-radius:10px">
                            <span style="font-size:.78rem;color:var(--a-text-soft)">{{ $kLabel }}</span>
                            <span style="font-size:.8rem;font-weight:600;color:var(--a-text);text-align:right">{{ $kVal }}</span>
                        </div>
                        @endif
                        @endforeach
                        @if($user->competences)
                        <div style="padding:.75rem;background:var(--a-surface2);border-radius:10px">
                            <div style="font-size:.75rem;font-weight:700;color:var(--a-text-soft);margin-bottom:.35rem">Compétences</div>
                            <div style="font-size:.8rem;color:var(--a-text-mid);line-height:1.5">{{ $user->competences }}</div>
                        </div>
                        @endif
                    @endif

                    @if($user->cv_path)
                    <div style="display:flex;align-items:center;justify-content:space-between;
                                padding:.75rem;background:var(--a-green-lt);border-radius:10px">
                        <span style="font-size:.8rem;color:var(--a-green);font-weight:600">
                            <i class="bi bi-file-earmark-check-fill me-1"></i>CV importé
                        </span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
