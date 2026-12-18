@extends('layouts.stagiaire')

@php $pageTitle = 'Mon CV'; @endphp
@section('title', 'Mon CV')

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

<div class="d-flex align-items-center justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;
                   color:#0f172a;margin-bottom:.2rem">Mon CV</h4>
        <p style="color:#64748b;font-size:.88rem;margin:0">
            Importez votre CV en PDF pour que les entreprises puissent le consulter.
        </p>
    </div>
    <a href="{{ route('stagiaire.profil') }}"
       class="sp-btn sp-btn-ghost sp-btn-sm">
        <i class="bi bi-arrow-left"></i> Mon profil
    </a>
</div>

<div class="row g-4">

    {{-- ── Upload + actions ────────────────────────────────── --}}
    <div class="col-lg-5" data-sp-animate>

        {{-- Statut actuel --}}
        <div class="sp-card mb-4">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-file-earmark-person-fill me-2"
                       style="color:{{ $user->cv_path ? '#16a34a' : '#d97706' }}"></i>
                    Statut du CV
                </h6>
                @if($user->cv_path)
                <span style="background:#dcfce7;color:#15803d;font-size:.72rem;
                             font-weight:700;padding:.25rem .75rem;border-radius:99px">
                    <i class="bi bi-check-circle-fill me-1"></i>CV importé
                </span>
                @else
                <span style="background:#fef3c7;color:#b45309;font-size:.72rem;
                             font-weight:700;padding:.25rem .75rem;border-radius:99px">
                    <i class="bi bi-exclamation-circle-fill me-1"></i>Aucun CV
                </span>
                @endif
            </div>
            <div class="sp-card-body">
                @if($user->cv_path)
                {{-- Fichier existant --}}
                <div style="background:#f6f8ff;border:1.5px dashed #1447e6;
                            border-radius:14px;padding:1.25rem;
                            display:flex;align-items:center;gap:1rem;margin-bottom:1.25rem">
                    <div style="width:48px;height:48px;background:#eff6ff;
                                border-radius:12px;display:flex;align-items:center;
                                justify-content:center;font-size:1.5rem;
                                color:#1447e6;flex-shrink:0">
                        <i class="bi bi-file-earmark-pdf-fill"></i>
                    </div>
                    <div style="min-width:0;flex:1">
                        <div style="font-weight:700;font-size:.875rem;color:#0f172a;
                                    white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            cv_{{ Str::slug($user->name ?? 'stagiaire') }}.pdf
                        </div>
                        <div style="font-size:.75rem;color:#94a3b8;margin-top:.2rem">
                            Importé le {{ Auth::user()->updated_at->format('d/m/Y') }}
                        </div>
                    </div>
                </div>

                {{-- Actions fichier existant --}}
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('stagiaire.viewCv') }}"
                       target="_blank"
                       class="sp-btn sp-btn-primary justify-content-center">
                        <i class="bi bi-eye-fill"></i> Voir le CV
                    </a>
                    <a href="{{ route('stagiaire.downloadCv') }}"
                       class="sp-btn sp-btn-outline justify-content-center">
                        <i class="bi bi-download"></i> Télécharger
                    </a>
                </div>
                @else
                {{-- Zone upload vide --}}
                <div style="background:#f6f8ff;border:2px dashed #e2e8f5;
                            border-radius:14px;padding:2.5rem 1.5rem;
                            text-align:center;margin-bottom:1.25rem">
                    <div style="font-size:3rem;color:#cbd5e1;margin-bottom:.75rem">
                        <i class="bi bi-cloud-arrow-up-fill"></i>
                    </div>
                    <p style="color:#64748b;font-size:.875rem;margin:0">
                        Aucun CV importé pour l'instant.
                    </p>
                    <p style="color:#94a3b8;font-size:.78rem;margin-top:.25rem">
                        Importez un fichier PDF (max. 5 Mo)
                    </p>
                </div>
                @endif
            </div>
        </div>

        {{-- Formulaire import / remplacement --}}
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-upload me-2" style="color:#1447e6"></i>
                    {{ $user->cv_path ? 'Remplacer mon CV' : 'Importer mon CV' }}
                </h6>
            </div>
            <div class="sp-card-body">
                <form method="POST"
                      action="{{ route('stagiaire.uploadCv') }}"
                      enctype="multipart/form-data">
                    @csrf

                    {{-- Zone de dépôt --}}
                    <label for="cvFile"
                           id="dropZone"
                           style="display:block;background:#f6f8ff;
                                  border:2px dashed #cbd5e1;border-radius:14px;
                                  padding:2rem;text-align:center;cursor:pointer;
                                  transition:all .2s;margin-bottom:1rem"
                           ondragover="event.preventDefault();this.style.borderColor='#1447e6';this.style.background='#eff6ff'"
                           ondragleave="this.style.borderColor='#cbd5e1';this.style.background='#f6f8ff'"
                           ondrop="handleDrop(event)">
                        <i class="bi bi-file-earmark-pdf"
                           style="font-size:2.5rem;color:#94a3b8;display:block;margin-bottom:.75rem"></i>
                        <div style="font-weight:600;font-size:.9rem;color:#334155;margin-bottom:.25rem">
                            Glissez votre PDF ici
                        </div>
                        <div style="font-size:.78rem;color:#94a3b8;margin-bottom:.75rem">
                            ou cliquez pour parcourir
                        </div>
                        <span style="background:#eff6ff;color:#1447e6;font-size:.75rem;
                                     font-weight:600;padding:.3rem .9rem;border-radius:99px">
                            Parcourir
                        </span>
                        <div id="fileNameDisplay"
                             style="margin-top:.6rem;font-size:.78rem;color:#16a34a;
                                    font-weight:600;display:none">
                        </div>
                    </label>

                    <input type="file" id="cvFile" name="cv"
                           accept="application/pdf"
                           class="d-none"
                           onchange="showFileName(this)">

                    @error('cv')
                    <div style="color:#ef4444;font-size:.78rem;margin-bottom:.75rem">
                        <i class="bi bi-exclamation-circle-fill me-1"></i>{{ $message }}
                    </div>
                    @enderror

                    <button type="submit" class="sp-btn sp-btn-success w-100 justify-content-center">
                        <i class="bi bi-cloud-upload-fill"></i>
                        {{ $user->cv_path ? 'Remplacer le CV' : 'Importer le CV' }}
                    </button>
                </form>

                {{-- Supprimer --}}
                @if($user->cv_path)
                <form method="POST"
                      action="{{ route('stagiaire.deleteCv') }}"
                      class="mt-2"
                      onsubmit="return confirm('Supprimer définitivement votre CV ?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="sp-btn sp-btn-danger w-100 justify-content-center">
                        <i class="bi bi-trash3-fill"></i> Supprimer le CV
                    </button>
                </form>
                @endif
            </div>
        </div>

    </div>

    {{-- ── Aperçu PDF + conseils ────────────────────────────── --}}
    <div class="col-lg-7" data-sp-animate data-delay="100">

        {{-- Aperçu PDF --}}
        @if($user->cv_path)
        <div class="sp-card mb-4">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-eye-fill me-2" style="color:#9333ea"></i>Aperçu du CV
                </h6>
                <a href="{{ route('stagiaire.viewCv') }}"
                   target="_blank"
                   class="sp-btn sp-btn-ghost sp-btn-sm">
                    <i class="bi bi-arrow-up-right-square"></i> Ouvrir
                </a>
            </div>
            <div class="sp-card-body p-0">
                <iframe src="{{ route('stagiaire.viewCv') }}"
                        class="sp-cv-iframe"
                        style="width:100%;height:520px;border:none;border-radius:0 0 20px 20px"
                        title="Aperçu du CV">
                    <p style="padding:1rem;color:#64748b;font-size:.875rem">
                        Votre navigateur ne supporte pas l'aperçu PDF.
                        <a href="{{ route('stagiaire.downloadCv') }}"
                           style="color:#1447e6">Téléchargez-le ici.</a>
                    </p>
                </iframe>
            </div>
        </div>
        @endif

        {{-- Conseils --}}
        <div class="sp-card">
            <div class="sp-card-header">
                <h6 class="sp-card-title">
                    <i class="bi bi-lightbulb-fill me-2" style="color:#d97706"></i>
                    Conseils pour un bon CV
                </h6>
            </div>
            <div class="sp-card-body">
                <div class="d-flex flex-column gap-3">
                    @foreach([
                        ['bi-check2-circle','#dcfce7','#16a34a','Format PDF recommandé',
                         "Assurez-vous que votre CV est bien lisible au format PDF, d'une taille maximale de 5 Mo."],
                        ['bi-person-lines-fill','#eff6ff','#1447e6','Informations essentielles',
                         "Incluez vos coordonnées, votre formation, vos expériences et vos compétences clés."],
                        ['bi-trophy-fill','#fef3c7','#d97706','Mettez en valeur vos atouts',
                         "Mentionnez vos projets personnels, certifications, langues et centres d'intérêt."],
                        ['bi-file-earmark-text-fill','#fdf4ff','#9333ea','1 à 2 pages maximum',
                         "Un CV concis et bien structuré est plus efficace qu'un document trop long."],
                    ] as [$icon,$bg,$color,$title,$desc])
                    <div class="d-flex gap-3 align-items-start">
                        <div style="width:36px;height:36px;border-radius:10px;
                                    background:{{ $bg }};color:{{ $color }};
                                    font-size:.95rem;display:flex;align-items:center;
                                    justify-content:center;flex-shrink:0">
                            <i class="bi {{ $icon }}"></i>
                        </div>
                        <div>
                            <div style="font-weight:700;font-size:.875rem;
                                        color:#0f172a;margin-bottom:.2rem">{{ $title }}</div>
                            <div style="font-size:.8rem;color:#64748b;line-height:1.6">{{ $desc }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@section('page-scripts')
<script>
function showFileName(input) {
    const display = document.getElementById('fileNameDisplay');
    const zone    = document.getElementById('dropZone');
    if (input.files.length) {
        display.textContent = '✓ ' + input.files[0].name;
        display.style.display = 'block';
        zone.style.borderColor = '#16a34a';
        zone.style.background  = '#f0fdf4';
    }
}
function handleDrop(e) {
    e.preventDefault();
    const input = document.getElementById('cvFile');
    const zone  = document.getElementById('dropZone');
    const dt    = e.dataTransfer;
    if (dt.files.length) {
        input.files = dt.files;
        showFileName(input);
    }
    zone.style.borderColor = '#cbd5e1';
    zone.style.background  = '#f6f8ff';
}
</script>
@endsection
