@extends('layouts.entreprise')

@section('title', 'Gestion des entretiens')

@section('content')
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.45rem;color:#0f172a;margin-bottom:.25rem">
            Gestion des entretiens
        </h4>
        <p style="color:#64748b;font-size:.9rem;margin:0">
            Planifiez et suivez vos entretiens avec les stagiaires
        </p>
    </div>
    <button class="sp-btn sp-btn-primary flex-shrink-0" onclick="document.getElementById('modalEntretien').style.display='flex'">
        <i class="bi bi-plus-circle"></i> Planifier un entretien
    </button>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible" role="alert">
    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-1"></i>
    @foreach($errors->all() as $error)
    <div>{{ $error }}</div>
    @endforeach
</div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="sp-card">
            <div class="sp-card-header">
                <h5 class="sp-card-title">Entretiens à venir</h5>
            </div>
            <div class="sp-card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Stagiaire</th>
                                <th>Poste</th>
                                <th>Date & Heure</th>
                                <th>Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($entretiensAVenir as $e)
                            <tr>
                                <td>{{ $e->stagiaire->name ?? '—' }}</td>
                                <td>{{ $e->poste }}</td>
                                <td>{{ \Carbon\Carbon::parse($e->date_entretien)->format('d/m/Y') }} à {{ \Carbon\Carbon::parse($e->heure_entretien)->format('H:i') }}</td>
                                <td>
                                    @php
                                        $typeLabels = ['presentiel' => 'Présentiel', 'visio' => 'Visio', 'telephone' => 'Téléphone'];
                                        $typeIcons = ['presentiel' => 'bi-geo-alt-fill', 'visio' => 'bi-camera-video-fill', 'telephone' => 'bi-telephone-fill'];
                                    @endphp
                                    <span class="badge bg-light text-dark">
                                        <i class="bi {{ $typeIcons[$e->type] ?? 'bi-calendar' }}"></i>
                                        {{ $typeLabels[$e->type] ?? $e->type }}
                                    </span>
                                </td>
                                <td>
                                    @if($e->lieu)
                                    <span class="badge bg-info" title="{{ $e->lieu }}"><i class="bi bi-geo-alt"></i> {{ $e->lieu }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-calendar-x" style="font-size:1.5rem"></i>
                                    <p class="mt-2 mb-0">Aucun entretien programmé pour le moment</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="sp-card mt-4">
            <div class="sp-card-header">
                <h5 class="sp-card-title">Entretiens passés</h5>
            </div>
            <div class="sp-card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Stagiaire</th>
                                <th>Poste</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>Feedback</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($entretiensPasses as $e)
                            <tr>
                                <td>{{ $e->stagiaire->name ?? '—' }}</td>
                                <td>{{ $e->poste }}</td>
                                <td>{{ \Carbon\Carbon::parse($e->date_entretien)->format('d/m/Y') }}</td>
                                <td>
                                    @if($e->statut === 'effectue')
                                    <span class="badge bg-success"><i class="bi bi-check-circle"></i> Effectué</span>
                                    @elseif($e->statut === 'annule')
                                    <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Annulé</span>
                                    @endif
                                </td>
                                <td>{{ $e->notes ? Str::limit($e->notes, 50) : '—' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-clock-history" style="font-size:1.5rem"></i>
                                    <p class="mt-2 mb-0">Aucun entretien passé</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="sp-card">
            <div class="sp-card-header">
                <h5 class="sp-card-title">Statistiques</h5>
            </div>
            <div class="sp-card-body">
                <div class="text-center mb-4">
                    <div style="width:120px;height:120px;margin:0 auto;background:#f1f5f9;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;color:#1447e6;font-weight:700">
                        {{ $stats['a_venir'] }}
                    </div>
                    <p class="mt-2 mb-0">Entretiens planifiés</p>
                </div>
                
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>À venir cette semaine</span>
                        <span class="badge bg-primary rounded-pill">{{ $stats['cette_semaine'] }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Effectués</span>
                        <span class="badge bg-success rounded-pill">{{ $stats['effectues'] }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Taux d'annulation</span>
                        <span class="badge bg-secondary rounded-pill">{{ $stats['taux_annul'] }}%</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="sp-card mt-4">
            <div class="sp-card-header">
                <h5 class="sp-card-title">Conseils</h5>
            </div>
            <div class="sp-card-body">
                <div class="alert alert-info mb-3">
                    <i class="bi bi-lightbulb"></i>
                    <strong>Astuce :</strong> Planifiez vos entretiens après avoir accepté une candidature.
                </div>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Rappel :</strong> Confirmez les entretiens 24h à l'avance avec les candidats.
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══ MODAL : Planifier un entretien ═════════════════════════════════ --}}
<div id="modalEntretien" style="display:none;position:fixed;inset:0;z-index:9999;align-items:center;justify-content:center;background:rgba(0,0,0,.5);backdrop-filter:blur(4px)">
    <div style="background:#fff;border-radius:20px;width:100%;max-width:520px;max-height:90vh;overflow-y:auto;padding:2rem;box-shadow:0 24px 64px rgba(0,0,0,.3)">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h5 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.2rem;color:#0f172a;margin:0">
                <i class="bi bi-calendar-plus-fill me-2" style="color:#1447e6"></i>Planifier un entretien
            </h5>
            <button type="button" onclick="document.getElementById('modalEntretien').style.display='none'"
                    style="background:none;border:none;font-size:1.4rem;color:#94a3b8;cursor:pointer;padding:.25rem .5rem">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        @if($candidaturesAcceptees->isEmpty())
        <div class="alert alert-warning" role="alert">
            <i class="bi bi-info-circle-fill me-1"></i>
            Vous n'avez aucune candidature acceptée. Acceptez d'abord une candidature pour pouvoir planifier un entretien.
        </div>
        @else
        <form method="POST" action="{{ route('entreprise.entretiens.store') }}">
            @csrf

            {{-- Stagiaire / Candidature --}}
            <div class="mb-3">
                <label class="sp-form-label">Stagiaire (candidature acceptée) *</label>
                <select name="stagiaire_id" id="stagiaireSelect" class="sp-form-control" required
                        onchange="updatePosteFromCandidature()">
                    <option value="">— Sélectionnez un stagiaire —</option>
                    @foreach($candidaturesAcceptees as $c)
                    <option value="{{ $c->stagiaire_id }}"
                            data-poste="{{ $c->offre->titre_offre ?? '' }}"
                            data-candidature="{{ $c->id }}">
                        {{ $c->stagiaire->name ?? 'Stagiaire' }} — {{ $c->offre->titre_offre ?? 'Offre' }}
                    </option>
                    @endforeach
                </select>
                <input type="hidden" name="candidature_id" id="candidatureId">
            </div>

            {{-- Poste --}}
            <div class="mb-3">
                <label class="sp-form-label">Poste / Titre du stage *</label>
                <input type="text" name="poste" id="posteInput" class="sp-form-control"
                       placeholder="Ex : Stage en développement web" required>
            </div>

            {{-- Date + Heure --}}
            <div class="row g-2 mb-3">
                <div class="col-7">
                    <label class="sp-form-label">Date *</label>
                    <input type="date" name="date_entretien" class="sp-form-control"
                           min="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-5">
                    <label class="sp-form-label">Heure *</label>
                    <input type="time" name="heure_entretien" class="sp-form-control" required>
                </div>
            </div>

            {{-- Type --}}
            <div class="mb-3">
                <label class="sp-form-label">Type d'entretien *</label>
                <select name="type" class="sp-form-control" required
                        onchange="toggleLieuField(this.value)">
                    <option value="presentiel">Présentiel</option>
                    <option value="visio">Visioconférence</option>
                    <option value="telephone">Téléphone</option>
                </select>
            </div>

            {{-- Lieu --}}
            <div class="mb-3" id="lieuField">
                <label class="sp-form-label">Lieu / Lien</label>
                <input type="text" name="lieu" class="sp-form-control"
                       placeholder="Adresse ou lien de la réunion">
            </div>

            {{-- Notes --}}
            <div class="mb-4">
                <label class="sp-form-label">Notes (optionnel)</label>
                <textarea name="notes" class="sp-form-control" rows="2"
                          placeholder="Instructions, consignes..."></textarea>
            </div>

            {{-- Boutons --}}
            <div class="d-flex gap-2 justify-content-end">
                <button type="button" class="sp-btn sp-btn-ghost"
                        onclick="document.getElementById('modalEntretien').style.display='none'">
                    Annuler
                </button>
                <button type="submit" class="sp-btn sp-btn-primary">
                    <i class="bi bi-calendar-check-fill"></i> Planifier
                </button>
            </div>
        </form>
        @endif
    </div>
</div>

@endsection

@section('page-scripts')
<script>
function updatePosteFromCandidature() {
    const select = document.getElementById('stagiaireSelect');
    const opt = select.options[select.selectedIndex];
    if (opt && opt.dataset.poste) {
        document.getElementById('posteInput').value = opt.dataset.poste;
        document.getElementById('candidatureId').value = opt.dataset.candidature || '';
    }
}

function toggleLieuField(type) {
    const field = document.getElementById('lieuField');
    const input = field.querySelector('input');
    if (type === 'visio') {
        input.placeholder = 'Lien de la visio (Google Meet, Zoom...)';
    } else if (type === 'telephone') {
        input.placeholder = 'Numéro de téléphone';
    } else {
        input.placeholder = 'Adresse du lieu';
    }
}

// Fermer le modal en cliquant en dehors
document.getElementById('modalEntretien').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>
@endsection
