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
    <button class="sp-btn sp-btn-primary flex-shrink-0">
        <i class="bi bi-plus-circle"></i> Planifier un entretien
    </button>
</div>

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
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-calendar-x" style="font-size:1.5rem"></i>
                                    <p class="mt-2 mb-0">Aucun entretien programmé pour le moment</p>
                                </td>
                            </tr>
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
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-clock-history" style="font-size:1.5rem"></i>
                                    <p class="mt-2 mb-0">Aucun entretien passé</p>
                                </td>
                            </tr>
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
                        0
                    </div>
                    <p class="mt-2 mb-0">Entretiens planifiés</p>
                </div>
                
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>À venir cette semaine</span>
                        <span class="badge bg-primary rounded-pill">0</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Effectués ce mois</span>
                        <span class="badge bg-success rounded-pill">0</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Taux d'annulation</span>
                        <span class="badge bg-secondary rounded-pill">0%</span>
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
@endsection