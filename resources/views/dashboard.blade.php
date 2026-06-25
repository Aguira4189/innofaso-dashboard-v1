@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Surveillance Microbiologique</h2>
        <p class="text-muted">Tableau de bord temps réel - Usine Agroalimentaire</p>
    </div>
    <div class="text-end">
        <span class="badge bg-success">🟢 Capteurs actifs | Temps réel</span>
        <div class="text-muted small mt-1">Dernière mise à jour : {{ now()->format('d/m/Y H:i') }}</div>
    </div>
</div>

<!-- KPIs -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-danger">
            <div class="card-body">
                <p class="text-muted">Alertes critiques</p>
                <h2 class="text-danger">1</h2>
                <small class="text-muted">E3 — Zone Grise</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-body">
                <p class="text-muted">Zones en surveillance</p>
                <h2 class="text-warning">1</h2>
                <small class="text-muted">E2 — Zone Intermédiaire</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-success">
            <div class="card-body">
                <p class="text-muted">Zones conformes</p>
                <h2 class="text-success">2</h2>
                <small class="text-muted">E1 et E4</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <p class="text-muted">Semaine en cours</p>
                <h2>S17</h2>
                <small class="text-muted">2026</small>
            </div>
        </div>
    </div>
</div>

<!-- Cartographie -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Cartographie de l'usine</h5>
        <div class="row g-3">
            <!-- Environnement 1 -->
            <div class="col-md-3">
                <div class="p-4 rounded text-white text-center"
                     style="background:#66bb6a;cursor:pointer;min-height:130px"
                     onclick="afficherDetail('Environnement 1 — Zone Blanche', '5', 'conforme', 'Couteaux pesée:3, Trémie mélange:5, Mains opérateur:4')">
                    <h6 class="fw-bold">Environnement 1</h6>
                    <small>Zone Blanche</small>
                    <h3>5 UFC/cm²</h3>
                    <span class="badge bg-light text-success">✅ Conforme</span>
                    <div class="mt-1"><small>Seuil : &lt;10 UFC/cm²</small></div>
                </div>
            </div>
            <!-- Environnement 2 -->
            <div class="col-md-3">
                <div class="p-4 rounded text-white text-center"
                     style="background:#ffb74d;cursor:pointer;min-height:130px"
                     onclick="afficherDetail('Environnement 2 — Zone Intermédiaire', '38', 'surveillance', 'Dust-collector:35, Plateau balance:40, Extérieur mélangeur:38')">
                    <h6 class="fw-bold">Environnement 2</h6>
                    <small>Zone Intermédiaire</small>
                    <h3>38 UFC/cm²</h3>
                    <span class="badge bg-light text-warning">👁️ Surveillance</span>
                    <div class="mt-1"><small>Seuil : &lt;50 UFC/cm²</small></div>
                </div>
            </div>
            <!-- Environnement 3 -->
            <div class="col-md-3">
                <div class="p-4 rounded text-white text-center"
                     style="background:#e57373;cursor:pointer;min-height:130px"
                     onclick="afficherDetail('Environnement 3 — Zone Grise', '112', 'critique', 'Sol production:120, Mur production:108, Uniforme opérateur:115')">
                    <h6 class="fw-bold">Environnement 3</h6>
                    <small>Zone Grise</small>
                    <h3>112 UFC/cm²</h3>
                    <span class="badge bg-light text-danger">⚠️ Critique</span>
                    <div class="mt-1"><small>Seuil : &lt;100 UFC/cm²</small></div>
                </div>
            </div>
            <!-- Environnement 4 -->
            <div class="col-md-3">
                <div class="p-4 rounded text-white text-center"
                     style="background:#66bb6a;cursor:pointer;min-height:130px"
                     onclick="afficherDetail('Environnement 4 — Zone Rouge', '210', 'conforme', 'Sol laverie:200, Vestiaire hommes:220, Vestiaire femmes:210')">
                    <h6 class="fw-bold">Environnement 4</h6>
                    <small>Zone Rouge (Vestiaires)</small>
                    <h3>210 UFC/cm²</h3>
                    <span class="badge bg-light text-success">✅ Conforme</span>
                    <div class="mt-1"><small>Seuil : &lt;500 UFC/cm²</small></div>
                </div>
            </div>
        </div>
        <div class="d-flex gap-3 mt-3">
            <span><span class="badge bg-success">●</span> Conforme</span>
            <span><span class="badge bg-warning">●</span> Surveillance</span>
            <span><span class="badge bg-danger">●</span> Critique</span>
        </div>
    </div>
</div>

<!-- Fiche détail -->
<div id="ficheDetail" class="mb-4">
    <div class="card">
        <div class="card-body text-center text-muted">
            Cliquez sur une zone pour voir les détails
        </div>
    </div>
</div>

<!-- Graphique -->
<div class="card">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Évolution de la contamination (7 derniers jours)</h5>
        <canvas id="evolutionChart" height="100"></canvas>
    </div>
</div>
@endsection