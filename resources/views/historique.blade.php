@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Historique</h2>
        <p class="text-muted">Évolution de la contamination par zone</p>
    </div>
    <span class="badge bg-success">🟢 Capteurs actifs | Temps réel</span>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label text-muted small">Zone</label>
                <select class="form-select">
                    <option>Toutes les zones</option>
                    <option>Zone Production</option>
                    <option>Zone Préparation</option>
                    <option>Zone Stockage</option>
                    <option>Zone Conditionnement</option>
                    <option>Zone Expédition</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label text-muted small">Période</label>
                <select class="form-select">
                    <option>7 derniers jours</option>
                    <option>30 derniers jours</option>
                    <option>3 derniers mois</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-success w-100">Filtrer</button>
            </div>
        </div>
    </div>
</div>

<!-- Graphique historique -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Évolution de la contamination (7 derniers jours)</h5>
        <canvas id="historiqueChart" height="80"></canvas>
    </div>
</div>

<!-- Tableau historique -->
<div class="card">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Détail des mesures</h5>
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Zone</th>
                    <th>Valeur UFC/cm²</th>
                    <th>Seuil</th>
                    <th>Statut</th>
                    <th>Responsable</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>26/04/2026 09:30</td>
                    <td>Zone Production</td>
                    <td class="text-danger fw-bold">78</td>
                    <td>50</td>
                    <td><span class="badge bg-danger">Critique</span></td>
                    <td>Sylviane</td>
                </tr>
                <tr>
                    <td>26/04/2026 09:15</td>
                    <td>Zone Préparation</td>
                    <td class="text-warning fw-bold">42</td>
                    <td>50</td>
                    <td><span class="badge bg-warning">Surveillance</span></td>
                    <td>Aguiratou</td>
                </tr>
                <tr>
                    <td>26/04/2026 09:00</td>
                    <td>Zone Conditionnement</td>
                    <td class="text-warning fw-bold">45</td>
                    <td>50</td>
                    <td><span class="badge bg-warning">Surveillance</span></td>
                    <td>Grâce</td>
                </tr>
                <tr>
                    <td>26/04/2026 08:45</td>
                    <td>Zone Stockage</td>
                    <td class="text-success fw-bold">15</td>
                    <td>50</td>
                    <td><span class="badge bg-success">Conforme</span></td>
                    <td>Vinoria</td>
                </tr>
                <tr>
                    <td>26/04/2026 08:30</td>
                    <td>Zone Expédition</td>
                    <td class="text-success fw-bold">12</td>
                    <td>50</td>
                    <td><span class="badge bg-success">Conforme</span></td>
                    <td>Judicaël</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
@endsection