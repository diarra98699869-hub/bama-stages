@extends('layouts.entreprise')
@php $pageTitle = 'Publier une offre'; @endphp
@section('title', 'Publier une offre de stage')

@section('content')

{{-- En-tête --}}
<div class="d-flex align-items-center justify-content-between gap-3 mb-4" data-sp-animate>
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.4rem;
                   color:#0f172a;margin-bottom:.2rem">
            Publier une offre
        </h4>
        <p style="color:#64748b;font-size:.88rem;margin:0">
            Complétez le formulaire ci-dessous pour publier une nouvelle offre de stage.
        </p>
    </div>
    <a href="{{ route('entreprise.offres') }}" class="sp-btn sp-btn-ghost sp-btn-sm">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="row" data-sp-animate>
    <div class="col-lg-8 mx-auto">
        <div class="sp-card">
            <div class="sp-card-body">
                <form action="{{ route('entreprise.offres.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Titre de l'offre --}}
                    <div class="mb-4">
                        <label class="sp-form-label">Titre de l'offre *</label>
                        <input type="text" 
                               name="titre_offre" 
                               value="{{ old('titre_offre') }}"
                               placeholder="Ex: Développeur Web Junior, Stage Marketing, etc."
                               class="sp-form-control"
                               required>
                        @error('titre_offre')
                            <div class="text-danger mt-1" style="font-size:.8rem">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label class="sp-form-label">Description de l'offre *</label>
                        <textarea name="desc_offre" 
                                  rows="8"
                                  placeholder="Décrivez les détails de l'offre: missions, compétences requises, durée, etc."
                                  class="sp-form-control"
                                  required>{{ old('desc_offre') }}</textarea>
                        @error('desc_offre')
                            <div class="text-danger mt-1" style="font-size:.8rem">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Upload image (optionnel) --}}
                    <div class="mb-4">
                        <label class="sp-form-label">Affiche / Image (optionnel)</label>
                        <div id="dropZone" 
                             style="border:2px dashed var(--sp-border);border-radius:var(--sp-radius);
                                    padding:2rem;text-align:center;cursor:pointer;
                                    transition:all .2s;background:#fff">
                            <div style="font-size:2rem;margin-bottom:.5rem;color:var(--sp-primary)">
                                <i class="bi bi-image"></i>
                            </div>
                            <p style="font-weight:600;color:var(--sp-text);margin-bottom:.2rem">
                                Déposez votre affiche ici
                            </p>
                            <p style="font-size:.85rem;color:var(--sp-text-soft);margin-bottom:1rem">
                                ou cliquez pour sélectionner
                            </p>
                            <input type="file" 
                                   id="affiche" 
                                   name="affiche_file" 
                                   accept="image/*"
                                   style="display:none">
                            <button type="button" 
                                    class="sp-btn sp-btn-primary sp-btn-sm"
                                    onclick="document.getElementById('affiche').click()">
                                <i class="bi bi-upload"></i> Sélectionner une image
                            </button>
                            <p style="font-size:.75rem;color:var(--sp-text-muted);margin-top:.8rem">
                                JPG, PNG, WebP — Max 5 Mo
                            </p>
                        </div>
                        <div id="filePreview" style="display:none;margin-top:1.5rem">
                            <div style="font-size:.85rem;font-weight:600;color:var(--sp-text);margin-bottom:.6rem">
                                Aperçu:
                            </div>
                            <img id="previewImg" src="" alt="Aperçu" 
                                 style="max-width:100%;max-height:300px;border-radius:var(--sp-radius);
                                        border:1.5px solid var(--sp-border)">
                        </div>
                        @error('affiche')
                            <div class="text-danger mt-1" style="font-size:.8rem">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Boutons action --}}
                    <div class="d-flex gap-2 pt-3" style="border-top:1px solid var(--sp-border)">
                        <button type="submit" class="sp-btn sp-btn-orange flex-grow-1">
                            <i class="bi bi-check-circle-fill"></i> Publier l'offre
                        </button>
                        <a href="{{ route('entreprise.offres') }}" class="sp-btn sp-btn-ghost flex-grow-1 text-center">
                            <i class="bi bi-x-circle"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('page-scripts')
<script>
// Drag & drop + file preview
const fileInput = document.getElementById('affiche');
const dropZone = document.getElementById('dropZone');
const filePreview = document.getElementById('filePreview');
const previewImg = document.getElementById('previewImg');

// Handle file selection
function handleFile(file) {
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        previewImg.src = e.target.result;
        filePreview.style.display = 'block';
    };
    reader.readAsDataURL(file);
}

fileInput.addEventListener('change', (e) => {
    if (e.target.files[0]) handleFile(e.target.files[0]);
});

// Drag & drop
dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropZone.style.borderColor = 'var(--sp-primary)';
    dropZone.style.background = 'var(--sp-primary-lt)';
});

dropZone.addEventListener('dragleave', () => {
    dropZone.style.borderColor = 'var(--sp-border)';
    dropZone.style.background = '#fff';
});

dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.style.borderColor = 'var(--sp-border)';
    dropZone.style.background = '#fff';
    if (e.dataTransfer.files[0]) {
        fileInput.files = e.dataTransfer.files;
        handleFile(e.dataTransfer.files[0]);
    }
});

dropZone.addEventListener('click', () => fileInput.click());
</script>
@endsection
