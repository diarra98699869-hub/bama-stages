@extends('layouts.entreprise')

@section('title', 'Recherche stagiaires')

@section('content')
<div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
    <div>
        <h4 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.45rem;color:#0f172a;margin-bottom:.25rem">
            Recherche de stagiaires
        </h4>
        <p style="color:#64748b;font-size:.9rem;margin:0">
            Trouvez des stagiaires correspondant à vos besoins
        </p>
    </div>
</div>

<div class="sp-card">
    <div class="sp-card-header">
        <h5 class="sp-card-title">Filtres de recherche</h5>
    </div>
    <div class="sp-card-body">
        <form method="GET" action="{{ route('entreprise.stagiaires') }}" class="row g-3">
            <div class="col-md-6">
                <label for="search" class="form-label">Nom ou compétences</label>
                <input type="text" class="form-control" id="search" name="q" 
                       value="{{ request('q') }}" placeholder="Rechercher par nom ou compétences...">
            </div>
            <div class="col-md-3">
                <label for="sort" class="form-label">Trier par</label>
                <select class="form-select" id="sort" name="sort">
                    <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Plus récents</option>
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nom A-Z</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i> Rechercher
                </button>
            </div>
        </form>
    </div>
</div>

@if($stagiaires->count() > 0)
<div class="row mt-4">
    @foreach($stagiaires as $stagiaire)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="sp-card h-100">
            <div class="sp-card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width:60px;height:60px;background:#1447e6;border-radius:12px;display:flex;align-items:center;justify-content:center;font-family:'Poppins',sans-serif;font-weight:900;font-size:1.2rem;color:#fff">
                        {{ strtoupper(substr($stagiaire->name, 0, 2)) }}
                    </div>
                    <div>
                        <h6 class="mb-1" style="font-weight:700">{{ $stagiaire->name }}</h6>
                        <p class="text-muted small mb-0">{{ $stagiaire->email }}</p>
                    </div>
                </div>
                
                <div class="mb-3">
                    <span class="badge bg-primary me-2">Stagiaire</span>
                    <span class="badge bg-secondary">Inscrit le {{ $stagiaire->created_at->format('d/m/Y') }}</span>
                </div>
                
                <div class="d-flex justify-content-end">
                    <a href="#" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-eye me-1"></i> Voir profil
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-4">
    {{ $stagiaires->links() }}
</div>
@else
<div class="text-center py-5">
    <i class="bi bi-person-x" style="font-size:3rem;color:#64748b"></i>
    <h5 class="mt-3">Aucun stagiaire trouvé</h5>
    <p class="text-muted">Aucun stagiaire ne correspond à vos critères de recherche.</p>
</div>
@endif
@endsection