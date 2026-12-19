@extends('layouts.stagiaire')

@php $pageTitle = 'Tableau de bord'; @endphp
@section('title', 'Tableau de bord')

@section('content')

{{-- ── Bienvenue ────────────────────────────────────────────────── --}}
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center
            justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.45rem;
                   color:#0f172a;margin-bottom:.25rem">
            Bonjour {{ Auth::user()->name }} 👋
        </h4>
        <p style="color:#64748b;font-size:.9rem;margin:0">
            Ravi de vous revoir sur BamaStages. Voici un aperçu de votre espace.
        </p>
    </div>
    <a href="{{ route('stagiaire.recherche') }}" class="sp-btn sp-btn-primary flex-shrink-0">
        <i class="bi bi-search"></i> Trouver un stage
    </a>
</div>

{{-- ── Cartes statistiques ─────────────────────────────────────── --}}
<div class="row g-3 mb-4">

    {{-- Total candidatures --}}
    <div class="col-6 col-xl-3" data-sp-animate data-delay="100">
        <div class="sp-stat-card" style="color:#1447e6">
            <div class="icon-wrap" style="background:#eff6ff;color:#1447e6">
                <i class="bi bi-send-fill"></i>
            </div>
            <div>
                <div class="stat-num js-counter" data-target="{{ $stats['total'] }}">
                    {{ $stats['total'] }}
                </div>
                <div class="stat-label">Candidatures envoyées</div>
            </div>
        </div>
    </div>

    {{-- Acceptées --}}
    <div class="col-6 col-xl-3" data-sp-animate data-delay="200">
        <div class="sp-stat-card" style="color:#16a34a">
            <div class="icon-wrap" style="background:#dcfce7;color:#16a34a">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div>
                <div class="stat-num js-counter" data-target="{{ $stats['acceptee'] }}">
                    {{ $stats['acceptee'] }}
                </div>
                <div class="stat-label">Candidatures acceptées</div>
            </div>
        </div>
    </div>

    {{-- En attente --}}
    <div class="col-6 col-xl-3" data-sp-animate data-delay="300">
        <div class="sp-stat-card" style="color:#d97706">
            <div class="icon-wrap" style="background:#fef3c7;color:#d97706">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div>
                <div class="stat-num js-counter" data-target="{{ $stats['attente'] }}">
                    {{ $stats['attente'] }}
                </div>
                <div class="stat-label">En attente de réponse</div>
            </div>
        </div>
    </div>

    {{-- Sauvegardées --}}
    <div class="col-6 col-xl-3" data-sp-animate data-delay="400">
        <div class="sp-stat-card" style="color:#9333ea">
            <div class="icon-wrap" style="background:#fdf4ff;color:#9333ea">
                <i class="bi bi-bookmark-heart-fill"></i>
            </div>
            <div>
                <div class="stat-num">{{ $stats['sauv'] }}</div>
                <div class="stat-label">Offres sauvegardées</div>
            </div>
        </div>
    </div>

</div>

{{-- ── Ligne principale : candidatures récentes + profil ──────── --}}
<div class="row g-3 mb-4">

    {{-- Candidatures récentes --}}
    <div class="col-lg-8" data-sp-animate>
        <div class="sp-card h-100">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-clock-history me-2" style="color:#1447e6"></i>
                    Candidatures récentes
                </h6>
                <a href="{{ route('stagiaire.candidatures') }}"
                   class="sp-btn sp-btn-ghost sp-btn-sm">
                    Voir tout <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @if($recentCandidatures->isEmpty())
            <div class="sp-card-body text-center py-5">
                <div style="font-size:3rem;margin-bottom:1rem">📭</div>
                <p style="color:#94a3b8;font-size:.9rem;margin:0">
                    Aucune candidature pour l'instant.
                </p>
                <a href="{{ route('stagiaire.recherche') }}"
                   class="sp-btn sp-btn-primary mt-3">
                    <i class="bi bi-search"></i> Explorer les offres
                </a>
            </div>
            @else
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:.875rem">
                    <thead style="background:#f8fafc">
                        <tr>
                            <th class="px-4 py-3 fw-600"
                                style="font-size:.75rem;text-transform:uppercase;
                                       letter-spacing:.06em;color:#64748b;border:none">
                                Entreprise / Poste
                            </th>
                            <th class="py-3 fw-600"
                                style="font-size:.75rem;text-transform:uppercase;
                                       letter-spacing:.06em;color:#64748b;border:none">
                                Date
                            </th>
                            <th class="py-3 fw-600"
                                style="font-size:.75rem;text-transform:uppercase;
                                       letter-spacing:.06em;color:#64748b;border:none">
                                Statut
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($recentCandidatures as $c)
                    <tr style="border-top:1px solid #f1f5f9">
                        <td class="px-4 py-3 align-middle">
                            <div style="font-weight:600;color:#0f172a">
                                {{ $c->offre->titre_offre ?? '—' }}
                            </div>
                            <div style="font-size:.78rem;color:#94a3b8">
                                <i class="bi bi-building me-1"></i>
                                {{ $c->offre->entreprise->name ?? '—' }}
                            </div>
                        </td>
                        <td class="py-3 align-middle" style="color:#64748b;white-space:nowrap">
                            {{ $c->created_at->format('d/m/Y') }}
                        </td>
                        <td class="py-3 align-middle">
                            @php
                                $map = [
                                    'en_attente' => ['badge-attente',  'bi-hourglass-split', 'En attente'],
                                    'acceptee'   => ['badge-acceptee', 'bi-check-circle-fill','Acceptée'],
                                    'rejetee'    => ['badge-rejetee',  'bi-x-circle-fill',   'Rejetée'],
                                ];
                                [$cls, $ico, $lbl] = $map[$c->statut_cand] ?? ['badge-attente','bi-circle','Inconnu'];
                            @endphp
                            <span class="sp-status-badge {{ $cls }}">
                                <i class="bi {{ $ico }}"></i> {{ $lbl }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    {{-- Profil completeness + CV --}}
    <div class="col-lg-4 d-flex flex-column gap-3" data-sp-animate data-delay="100">

        {{-- Profil --}}
        <div class="sp-card flex-grow-1">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-person-circle me-2" style="color:#9333ea"></i>
                    Mon profil
                </h6>
            </div>
            <div class="sp-card-body text-center">
                {{-- Avatar --}}
                @php $dashAv = Auth::user()?->avatarUrl(); @endphp
                @if($dashAv)
                <div style="width:72px;height:72px;border-radius:50%;overflow:hidden;margin:0 auto .85rem;border:3px solid #eff6ff;background:#fff">
                    <img src="{{ $dashAv }}" alt="{{ Auth::user()->name }}" style="width:100%;height:100%;object-fit:cover;display:block">
                </div>
                @else
                <div style="width:72px;height:72px;border-radius:50%;
                            background:linear-gradient(135deg,#1447e6,#60a5fa);
                            color:#fff;font-family:'Poppins',sans-serif;
                            font-weight:800;font-size:1.5rem;
                            display:flex;align-items:center;justify-content:center;
                            margin:0 auto .85rem">
                    {{ strtoupper(substr(Auth::user()->name ?? 'S', 0, 2)) }}
                </div>
                @endif
                <div style="font-family:'Poppins',sans-serif;font-weight:700;
                            font-size:.95rem;color:#0f172a">
                    {{ Auth::user()->name }}
                </div>
                <div style="font-size:.78rem;color:#94a3b8;margin-top:.2rem;
                            margin-bottom:1rem">
                    {{ Auth::user()->email }}
                </div>
                {{-- Barre de complétion --}}
                <div class="text-start mb-1">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:.75rem;font-weight:600;color:#64748b">Complétion du profil</span>
                        <span style="font-size:.75rem;font-weight:700;color:#1447e6">{{ $completion }}%</span>
                    </div>
                    <div style="height:6px;background:#e2e8f5;border-radius:99px;overflow:hidden">
                        <div style="width:{{ $completion }}%;height:100%;background:linear-gradient(90deg,#1447e6,#60a5fa);
                                    border-radius:99px;transition:width .8s ease"></div>
                    </div>
                </div>
                <a href="{{ route('stagiaire.profil') }}"
                   class="sp-btn sp-btn-outline w-100 mt-3">
                    <i class="bi bi-pencil-fill"></i> Modifier mon profil
                </a>
            </div>
        </div>

        {{-- CV status --}}
        <div class="sp-card">
            <div class="sp-card-body d-flex align-items-center gap-3">
                <div style="width:46px;height:46px;border-radius:12px;
                            background:{{ Auth::user()->cv_path ? '#dcfce7' : '#fef3c7' }};
                            color:{{ Auth::user()->cv_path ? '#16a34a' : '#d97706' }};
                            display:flex;align-items:center;justify-content:center;
                            font-size:1.3rem;flex-shrink:0">
                    <i class="bi {{ Auth::user()->cv_path ? 'bi-file-earmark-check-fill' : 'bi-file-earmark-x-fill' }}"></i>
                </div>
                <div style="min-width:0;flex:1">
                    <div style="font-weight:700;font-size:.88rem;color:#0f172a">Mon CV</div>
                    <div style="font-size:.75rem;color:#94a3b8">
                        {{ Auth::user()->cv_path ? 'CV importé ✓' : 'Aucun CV importé' }}
                    </div>
                </div>
                <a href="{{ route('stagiaire.cv') }}"
                   class="sp-btn sp-btn-ghost sp-btn-sm flex-shrink-0">
                    {{ Auth::user()->cv_path ? 'Voir' : 'Importer' }}
                </a>
            </div>
        </div>

    </div>
</div>

{{-- ── Offres récentes à explorer ──────────────────────────────── --}}
<div data-sp-animate>
    <div class="sp-card">
        <div class="sp-card-header">
            <h6 class="sp-card-title">
                <i class="bi bi-briefcase-fill me-2" style="color:#16a34a"></i>
                Offres récentes à explorer
            </h6>
            <a href="{{ route('stagiaire.recherche') }}"
               class="sp-btn sp-btn-ghost sp-btn-sm">
                Toutes les offres <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="sp-card-body">
            @if($offresRecentes->isEmpty())
                <p style="color:#94a3b8;font-size:.9rem;text-align:center;padding:1rem 0;margin:0">
                    Aucune offre disponible pour l'instant.
                </p>
            @else
            <div class="row g-3 offre-grid-2">
                @php
                $palettes = [
                    ['#1447e6','#eff6ff'], ['#16a34a','#dcfce7'],
                    ['#d97706','#fef3c7'], ['#9333ea','#fdf4ff'],
                ];
                @endphp
                @foreach($offresRecentes as $idx => $offre)
                @php
                    [$ic, $bg] = $palettes[$idx % count($palettes)];
                    $partnerLogo = $offre->entreprise?->partnerLogoUrl();
                @endphp
                <div class="col-6 col-xl-3">
                    <div class="offre-search-card">
                        <div class="d-flex align-items-start gap-2 gap-md-3 mb-2">
                            @if($partnerLogo)
                            <div class="offre-logo" style="background:#ffffff;border:1px solid #e2e8f5;padding:4px;overflow:hidden">
                                <img src="{{ $partnerLogo }}" alt="{{ $offre->entreprise->name ?? 'Entreprise' }}" style="width:100%;height:100%;object-fit:contain">
                            </div>
                            @else
                            <div class="offre-logo" style="background:{{ $ic }}">
                                {{ strtoupper(substr($offre->entreprise->name ?? 'E', 0, 2)) }}
                            </div>
                            @endif
                            <div style="min-width:0;flex:1">
                                <div class="offre-title-clamp" style="font-weight:700;font-size:.88rem;color:#0f172a;
                                            white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                                    {{ $offre->titre_offre }}
                                </div>
                                <div class="offre-company-name" style="font-size:.75rem;color:#64748b">
                                    {{ $offre->entreprise->name ?? '—' }}
                                </div>
                            </div>
                        </div>
                        <p class="offre-desc-clamp" style="font-size:.8rem;color:#64748b;line-height:1.65;
                                  margin-bottom:.85rem;flex:1">
                            {{ Str::limit($offre->desc_offre, 80) }}
                        </p>
                        <div class="d-flex gap-1 flex-wrap mb-3 offre-tags-row">
                            <span class="offre-tag" style="background:#f1f5f9;color:#64748b">
                                <i class="bi bi-geo-alt"></i> Bamako
                            </span>
                            <span class="offre-tag" style="background:{{ $bg }};color:{{ $ic }}">
                                <i class="bi bi-clock"></i>
                                {{ $offre->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <div class="d-flex gap-2 mt-auto offre-actions-row">
                            <a href="{{ route('stagiaire.recherche') }}"
                               class="sp-btn sp-btn-outline sp-btn-sm flex-grow-1 justify-content-center">
                                Voir
                            </a>
                            <form method="POST" action="{{ route('stagiaire.postuler', $offre->id) }}">
                                @csrf
                                <button type="submit" class="sp-btn sp-btn-primary sp-btn-sm">
                                    <i class="bi bi-send"></i> Postuler
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

@endsection

@section('page-scripts')
<script>
/* Compteurs animés */
document.querySelectorAll('.js-counter').forEach(el => {
    const target = parseInt(el.dataset.target, 10) || 0;
    if (!target) return;
    let current = 0;
    const step = Math.ceil(target / 40);
    const timer = setInterval(() => {
        current = Math.min(current + step, target);
        el.textContent = current;
        if (current >= target) clearInterval(timer);
    }, 30);
});
</script>
@endsection
