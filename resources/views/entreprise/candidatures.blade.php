@extends('layouts.entreprise')
@php $pageTitle = 'Candidatures reçues'; @endphp
@section('title', 'Candidatures')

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
            Candidatures reçues
        </h4>
        <p style="color:#64748b;font-size:.88rem;margin:0">
            Gérez et analysez les candidatures pour vos offres.
        </p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible mb-3" role="alert">
    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if($candidatures->count() > 0)

    {{-- Tableau des candidatures --}}
    <div class="sp-card" data-sp-animate>
        <div class="sp-card-header">
            <h6 class="sp-card-title">
                <i class="bi bi-send-fill me-2"></i> {{ $candidatures->total() }} candidature(s)
            </h6>
        </div>
        <div class="table-responsive">
            <table class="table mb-0" style="font-size:.875rem">
                <thead style="background:var(--sp-bg)">
                    <tr>
                        <th class="px-4 py-3" style="font-size:.72rem;text-transform:uppercase;
                            letter-spacing:.06em;color:#64748b;border:none;font-weight:700">
                            Candidat
                        </th>
                        <th class="py-3 d-none d-md-table-cell" style="font-size:.72rem;text-transform:uppercase;
                            letter-spacing:.06em;color:#64748b;border:none;font-weight:700">
                            Offre
                        </th>
                        <th class="py-3" style="font-size:.72rem;text-transform:uppercase;
                            letter-spacing:.06em;color:#64748b;border:none;font-weight:700">
                            Date
                        </th>
                        <th class="py-3" style="font-size:.72rem;text-transform:uppercase;
                            letter-spacing:.06em;color:#64748b;border:none;font-weight:700">
                            Statut
                        </th>
                        <th class="py-3 text-end pe-4" style="font-size:.72rem;text-transform:uppercase;
                            letter-spacing:.06em;color:#64748b;border:none;font-weight:700">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody>
                @foreach($candidatures as $c)
                @php
                    $sm = [
                        'en_attente' => ['badge-attente',  'bi-hourglass-split',   'En attente'],
                        'acceptee'   => ['badge-acceptee', 'bi-check-circle-fill', 'Acceptée'],
                        'rejetee'    => ['badge-rejetee',  'bi-x-circle-fill',     'Rejetée'],
                    ];
                    [$cls, $ico, $lbl] = $sm[$c->statut_cand] ?? ['badge-attente','bi-circle','—'];
                    $s = $c->stagiaire;
                @endphp
                <tr style="border-top:1px solid var(--sp-border);transition:background .15s"
                    onmouseover="this.style.background='var(--sp-bg)'"
                    onmouseout="this.style.background='transparent'">

                    {{-- Candidat --}}
                    <td class="px-4 py-3 align-middle">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:34px;height:34px;border-radius:50%;
                                        background:linear-gradient(135deg,var(--sp-primary),#60a5fa);
                                        color:#fff;font-weight:700;font-size:.78rem;
                                        display:flex;align-items:center;justify-content:center;
                                        flex-shrink:0">
                                {{ strtoupper(substr($s->name ?? 'S', 0, 2)) }}
                            </div>
                            <div style="min-width:0">
                                <div style="font-weight:600;font-size:.85rem;color:#0f172a">
                                    {{ $s->name ?? '—' }}
                                </div>
                                <div style="font-size:.72rem;color:#94a3b8">
                                    {{ $s->email ?? '—' }}
                                </div>
                            </div>
                        </div>
                    </td>

                    {{-- Offre --}}
                    <td class="py-3 align-middle d-none d-md-table-cell">
                        <div style="font-size:.82rem;color:#334155;max-width:180px;
                                    white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            {{ $c->offre->titre_offre ?? '—' }}
                        </div>
                    </td>

                    {{-- Date --}}
                    <td class="py-3 align-middle" style="color:#64748b;white-space:nowrap;font-size:.85rem">
                        {{ $c->created_at->format('d/m/Y') }}
                    </td>

                    {{-- Statut --}}
                    <td class="py-3 align-middle">
                        <span class="sp-status-badge {{ $cls }}">
                            <i class="bi {{ $ico }}"></i> {{ $lbl }}
                        </span>
                    </td>

                    {{-- Actions --}}
                    <td class="py-3 align-middle text-end pe-4">
                        <div class="d-flex gap-2 justify-content-end flex-wrap">

                            {{-- Bouton : Voir le dossier --}}
                            <button type="button"
                                    class="sp-btn sp-btn-ghost sp-btn-sm"
                                    title="Voir le dossier"
                                    onclick="ouvrirDossier(
                                        {{ json_encode($s->name ?? '') }},
                                        {{ json_encode($s->email ?? '') }},
                                        {{ json_encode($s->telephone ?? '') }},
                                        {{ json_encode($s->ville ?? '') }},
                                        {{ json_encode($s->universite ?? '') }},
                                        {{ json_encode($s->filiere ?? '') }},
                                        {{ json_encode($s->niveau ?? '') }},
                                        {{ json_encode($s->disponibilite ?? '') }},
                                        {{ json_encode($s->competences ?? '') }},
                                        {{ json_encode($s->experiences ?? '') }},
                                        {{ json_encode($s->biographie ?? '') }},
                                        {{ json_encode($s->cv_path ?? null) }},
                                        {{ $s->id ?? 0 }}
                                    )">
                                <i class="bi bi-person-lines-fill"></i> Dossier
                            </button>

                            {{-- Accepter / Rejeter (uniquement si en attente) --}}
                            @if($c->statut_cand === 'en_attente')
                            <form action="{{ route('entreprise.candidatures.accepter', $c->id) }}"
                                  method="POST" style="display:inline">
                                @csrf
                                <button type="submit"
                                        class="sp-btn sp-btn-success sp-btn-sm"
                                        title="Accepter">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                            <form action="{{ route('entreprise.candidatures.rejeter', $c->id) }}"
                                  method="POST" style="display:inline">
                                @csrf
                                <button type="submit"
                                        class="sp-btn sp-btn-danger sp-btn-sm"
                                        title="Rejeter">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                            @endif

                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if($candidatures->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $candidatures->links('pagination::bootstrap-5') }}
    </div>
    @endif

@else

    {{-- État vide --}}
    <div class="sp-card" data-sp-animate>
        <div class="sp-card-body text-center py-5">
            <div style="font-size:3rem;margin-bottom:1rem">📭</div>
            <h5 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:1.1rem;
                       color:var(--sp-text);margin-bottom:.5rem">
                Aucune candidature
            </h5>
            <p style="color:var(--sp-text-soft);font-size:.9rem">
                Vous n'avez pas encore reçu de candidatures.
            </p>
        </div>
    </div>

@endif

{{-- ══════════════════════════════════════════════════════
     MODAL : Dossier du stagiaire
     Accessible uniquement aux entreprises authentifiées
     (la vue est protégée par le middleware entreprise.only)
══════════════════════════════════════════════════════ --}}
<div id="modalDossier"
     style="display:none;position:fixed;inset:0;z-index:9999;
            align-items:center;justify-content:center;
            background:rgba(0,0,0,.5);backdrop-filter:blur(4px);overflow-y:auto;padding:1rem">
    <div style="background:#fff;border-radius:20px;width:100%;max-width:620px;
                max-height:92vh;overflow-y:auto;
                box-shadow:0 24px 64px rgba(0,0,0,.3);position:relative">

        {{-- En-tête modal --}}
        <div style="padding:1.5rem 1.75rem 1rem;border-bottom:1px solid #f1f5f9;
                    display:flex;align-items:center;justify-content:space-between;
                    position:sticky;top:0;background:#fff;z-index:1;border-radius:20px 20px 0 0">
            <div class="d-flex align-items-center gap-3">
                <div id="modalAvatar"
                     style="width:48px;height:48px;border-radius:50%;
                            background:linear-gradient(135deg,#1447e6,#60a5fa);
                            color:#fff;font-family:'Poppins',sans-serif;font-weight:800;
                            font-size:1.1rem;display:flex;align-items:center;
                            justify-content:center;flex-shrink:0">
                    ??
                </div>
                <div>
                    <h5 id="modalNom"
                        style="font-family:'Poppins',sans-serif;font-weight:800;
                               font-size:1.1rem;color:#0f172a;margin:0 0 .15rem">
                        —
                    </h5>
                    <div id="modalEmail" style="font-size:.78rem;color:#94a3b8"></div>
                </div>
            </div>
            <button type="button" onclick="fermerDossier()"
                    style="background:none;border:none;font-size:1.3rem;
                           color:#94a3b8;cursor:pointer;padding:.35rem .5rem;
                           border-radius:8px;transition:background .2s"
                    onmouseover="this.style.background='#f1f5f9'"
                    onmouseout="this.style.background='none'">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        {{-- Corps du modal --}}
        <div style="padding:1.5rem 1.75rem">

            {{-- CV --}}
            <div style="background:#f8fafc;border:1.5px solid #e2e8f5;border-radius:14px;
                        padding:1rem 1.25rem;margin-bottom:1.25rem;
                        display:flex;align-items:center;justify-content:space-between;gap:1rem">
                <div class="d-flex align-items-center gap-3">
                    <div id="cvIcon"
                         style="width:40px;height:40px;border-radius:10px;
                                background:#dcfce7;color:#16a34a;font-size:1.2rem;
                                display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="bi bi-file-earmark-pdf-fill"></i>
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:.88rem;color:#0f172a">CV du candidat</div>
                        <div id="cvStatus" style="font-size:.75rem;color:#94a3b8">Vérification…</div>
                    </div>
                </div>
                <div id="cvActions"></div>
            </div>

            {{-- Informations personnelles --}}
            <div style="margin-bottom:1.25rem">
                <h6 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:.82rem;
                           color:#1447e6;text-transform:uppercase;letter-spacing:.08em;
                           margin-bottom:.75rem">
                    <i class="bi bi-person-fill me-1"></i> Informations personnelles
                </h6>
                <div class="row g-2" id="infoPerso"></div>
            </div>

            {{-- Formation --}}
            <div style="margin-bottom:1.25rem">
                <h6 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:.82rem;
                           color:#9333ea;text-transform:uppercase;letter-spacing:.08em;
                           margin-bottom:.75rem">
                    <i class="bi bi-mortarboard-fill me-1"></i> Formation
                </h6>
                <div class="row g-2" id="infoFormation"></div>
            </div>

            {{-- Compétences --}}
            <div id="blockCompetences" style="margin-bottom:1.25rem;display:none">
                <h6 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:.82rem;
                           color:#16a34a;text-transform:uppercase;letter-spacing:.08em;
                           margin-bottom:.75rem">
                    <i class="bi bi-tools me-1"></i> Compétences
                </h6>
                <p id="txtCompetences"
                   style="font-size:.875rem;color:#334155;line-height:1.65;
                          background:#f8fafc;border-radius:10px;padding:.85rem 1rem;
                          margin:0;white-space:pre-wrap">
                </p>
            </div>

            {{-- Expériences --}}
            <div id="blockExperiences" style="margin-bottom:1.25rem;display:none">
                <h6 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:.82rem;
                           color:#d97706;text-transform:uppercase;letter-spacing:.08em;
                           margin-bottom:.75rem">
                    <i class="bi bi-briefcase-fill me-1"></i> Expériences
                </h6>
                <p id="txtExperiences"
                   style="font-size:.875rem;color:#334155;line-height:1.65;
                          background:#f8fafc;border-radius:10px;padding:.85rem 1rem;
                          margin:0;white-space:pre-wrap">
                </p>
            </div>

            {{-- Biographie --}}
            <div id="blockBio" style="margin-bottom:1.25rem;display:none">
                <h6 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:.82rem;
                           color:#0ea5e9;text-transform:uppercase;letter-spacing:.08em;
                           margin-bottom:.75rem">
                    <i class="bi bi-chat-quote-fill me-1"></i> À propos
                </h6>
                <p id="txtBio"
                   style="font-size:.875rem;color:#334155;line-height:1.65;
                          background:#f8fafc;border-radius:10px;padding:.85rem 1rem;
                          margin:0;white-space:pre-wrap">
                </p>
            </div>

        </div>

        {{-- Pied du modal --}}
        <div style="padding:.85rem 1.75rem 1.25rem;border-top:1px solid #f1f5f9;
                    display:flex;justify-content:flex-end">
            <button type="button" class="sp-btn sp-btn-ghost" onclick="fermerDossier()">
                <i class="bi bi-x-circle me-1"></i> Fermer
            </button>
        </div>
    </div>
</div>

@endsection

@section('page-scripts')
<script>
/**
 * Ouvre le modal dossier stagiaire avec les données passées depuis Blade.
 * Toutes les données sont déjà contrôlées côté serveur (middleware entreprise.only).
 */
function ouvrirDossier(nom, email, tel, ville, universite, filiere,
                       niveau, dispo, competences, experiences, bio, cvPath, stagiaireId) {

    // ── Avatar + identité ──────────────────────────────────────────────────
    const initiales = (nom || 'SG').substring(0, 2).toUpperCase();
    document.getElementById('modalAvatar').textContent = initiales;
    document.getElementById('modalNom').textContent    = nom   || '—';
    document.getElementById('modalEmail').textContent  = email || '—';

    // ── CV ─────────────────────────────────────────────────────────────────
    const cvStatus  = document.getElementById('cvStatus');
    const cvIcon    = document.getElementById('cvIcon');
    const cvActions = document.getElementById('cvActions');

    if (cvPath) {
        cvStatus.textContent = 'CV disponible';
        cvIcon.style.background = '#dcfce7';
        cvIcon.style.color      = '#16a34a';
        cvActions.innerHTML = `
            <a href="/entreprise/candidats/${stagiaireId}/cv/voir"
               target="_blank"
               class="sp-btn sp-btn-primary sp-btn-sm me-2">
                <i class="bi bi-eye-fill"></i> Consulter
            </a>
            <a href="/entreprise/candidats/${stagiaireId}/cv/telecharger"
               class="sp-btn sp-btn-ghost sp-btn-sm">
                <i class="bi bi-download"></i> Télécharger
            </a>`;
    } else {
        cvStatus.textContent = 'Aucun CV importé';
        cvIcon.style.background = '#fef3c7';
        cvIcon.style.color      = '#d97706';
        cvActions.innerHTML = '<span style="font-size:.78rem;color:#94a3b8;font-style:italic">Non disponible</span>';
    }

    // ── Infos personnelles ─────────────────────────────────────────────────
    const infoPerso = [
        ['bi-telephone-fill', '#1447e6', 'Téléphone', tel],
        ['bi-geo-alt-fill',   '#16a34a', 'Ville',     ville],
        ['bi-calendar3',      '#9333ea', 'Disponibilité', dispo],
    ];
    document.getElementById('infoPerso').innerHTML = infoPerso
        .map(([icon, color, label, val]) => `
            <div class="col-sm-6">
                <div style="display:flex;align-items:flex-start;gap:.6rem;padding:.6rem .75rem;
                            background:#f8fafc;border-radius:10px;border:1px solid #e2e8f5">
                    <i class="bi ${icon}" style="color:${color};font-size:.85rem;margin-top:.15rem;flex-shrink:0"></i>
                    <div>
                        <div style="font-size:.7rem;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.05em">${label}</div>
                        <div style="font-size:.82rem;color:#0f172a;font-weight:600">${val || '—'}</div>
                    </div>
                </div>
            </div>`).join('');

    // ── Formation ──────────────────────────────────────────────────────────
    const infoFormation = [
        ['bi-building-fill',  '#1447e6', 'Université', universite],
        ['bi-book-fill',      '#9333ea', 'Filière',    filiere],
        ['bi-award-fill',     '#d97706', 'Niveau',     niveau],
    ];
    document.getElementById('infoFormation').innerHTML = infoFormation
        .map(([icon, color, label, val]) => `
            <div class="col-sm-6">
                <div style="display:flex;align-items:flex-start;gap:.6rem;padding:.6rem .75rem;
                            background:#f8fafc;border-radius:10px;border:1px solid #e2e8f5">
                    <i class="bi ${icon}" style="color:${color};font-size:.85rem;margin-top:.15rem;flex-shrink:0"></i>
                    <div>
                        <div style="font-size:.7rem;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.05em">${label}</div>
                        <div style="font-size:.82rem;color:#0f172a;font-weight:600">${val || '—'}</div>
                    </div>
                </div>
            </div>`).join('');

    // ── Compétences, expériences, bio ──────────────────────────────────────
    afficherBloc('blockCompetences', 'txtCompetences', competences);
    afficherBloc('blockExperiences', 'txtExperiences', experiences);
    afficherBloc('blockBio',         'txtBio',         bio);

    // ── Afficher le modal ──────────────────────────────────────────────────
    document.getElementById('modalDossier').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function afficherBloc(blockId, txtId, valeur) {
    const block = document.getElementById(blockId);
    if (valeur && valeur.trim()) {
        document.getElementById(txtId).textContent = valeur.trim();
        block.style.display = 'block';
    } else {
        block.style.display = 'none';
    }
}

function fermerDossier() {
    document.getElementById('modalDossier').style.display = 'none';
    document.body.style.overflow = '';
}

// Fermer en cliquant sur l'arrière-plan
document.getElementById('modalDossier').addEventListener('click', function(e) {
    if (e.target === this) fermerDossier();
});

// Fermer avec Échap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') fermerDossier();
});
</script>
@endsection
