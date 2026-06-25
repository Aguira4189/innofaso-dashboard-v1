@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Alertes</h2>
        <p class="text-muted">Liste des alertes et notifications</p>
    </div>
    <span class="badge bg-success">🟢 Capteurs actifs | Temps réel</span>
</div>

<!-- Résumé alertes -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-danger">
            <div class="card-body text-center">
                <h1 class="text-danger">1</h1>
                <p class="text-muted mb-0">Alerte critique</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-warning">
            <div class="card-body text-center">
                <h1 class="text-warning">2</h1>
                <p class="text-muted mb-0">En surveillance</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body text-center">
                <h1 class="text-success">2</h1>
                <p class="text-muted mb-0">Conformes</p>
            </div>
        </div>
    </div>
</div>

<!-- Liste alertes -->
<div class="card">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Alertes actives</h5>

        <!-- Alerte critique -->
        <div class="p-3 mb-3 rounded" style="background:#ffebee;border-left:4px solid #e57373">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-danger mb-1">⚠️ CRITIQUE</span>
                    <h6 class="fw-bold mb-1">Zone Production — 78 UFC/cm²</h6>
                    <p class="text-muted small mb-0">Seuil limite dépassé (50 UFC/cm²) — Action immédiate requise</p>
                    <small class="text-muted">📅 26/04/2026 09:30</small>
                </div>
                <div class="text-end">
                    <button class="btn btn-sm btn-danger">Traiter</button>
                </div>
            </div>
        </div>

        <!-- Surveillance 1 -->
        <div class="p-3 mb-3 rounded" style="background:#fff8e1;border-left:4px solid #ffb74d">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-warning mb-1">👁️ SURVEILLANCE</span>
                    <h6 class="fw-bold mb-1">Zone Préparation — 42 UFC/cm²</h6>
                    <p class="text-muted small mb-0">Niveau en hausse — Surveiller de près</p>
                    <small class="text-muted">📅 26/04/2026 09:15</small>
                </div>
                <div class="text-end">
                    <button class="btn btn-sm btn-warning">Surveiller</button>
                </div>
            </div>
        </div>

        <!-- Surveillance 2 -->
        <div class="p-3 mb-3 rounded" style="background:#fff8e1;border-left:4px solid #ffb74d">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-warning mb-1">👁️ SURVEILLANCE</span>
                    <h6 class="fw-bold mb-1">Zone Conditionnement — 45 UFC/cm²</h6>
                    <p class="text-muted small mb-0">Proche du seuil limite — Attention requise</p>
                    <small class="text-muted">📅 26/04/2026 09:00</small>
                </div>
                <div class="text-end">
                    <button class="btn btn-sm btn-warning">Surveiller</button>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-3 mt-4">Zones conformes</h5>

        <!-- Conforme 1 -->
        <div class="p-3 mb-3 rounded" style="background:#e8f5e9;border-left:4px solid #66bb6a">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-success mb-1">✅ CONFORME</span>
                    <h6 class="fw-bold mb-1">Zone Stockage — 15 UFC/cm²</h6>
                    <p class="text-muted small mb-0">Niveau normal — Aucune action requise</p>
                    <small class="text-muted">📅 26/04/2026 08:45</small>
                </div>
            </div>
        </div>

        <!-- Conforme 2 -->
        <div class="p-3 mb-3 rounded" style="background:#e8f5e9;border-left:4px solid #66bb6a">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-success mb-1">✅ CONFORME</span>
                    <h6 class="fw-bold mb-1">Zone Expédition — 12 UFC/cm²</h6>
                    <p class="text-muted small mb-0">Niveau normal — Aucune action requise</p>
                    <small class="text-muted">📅 26/04/2026 08:30</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection