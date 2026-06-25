@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Administration</h2>
        <p class="text-muted">Gestion des zones et des données de prélèvement</p>
    </div>
    <span class="badge bg-success">🟢 Capteurs actifs | Temps réel</span>
</div>

<!-- Onglets -->
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link active" id="tab-zones" href="#" onclick="showTab('zones')">
            <i class="bi bi-map me-1"></i>Zones
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="tab-mesures" href="#" onclick="showTab('mesures')">
            <i class="bi bi-clipboard-data me-1"></i>Mesures
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="tab-capteurs" href="#" onclick="showTab('capteurs')">
            <i class="bi bi-wifi me-1"></i>Capteurs
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="tab-seuils" href="#" onclick="showTab('seuils')">
            <i class="bi bi-sliders me-1"></i>Seuils
        </a>
    </li>
</ul>

<!-- Tab Zones -->
<div id="content-zones">
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Liste des zones</h5>
                <button class="btn btn-success btn-sm" onclick="showForm('formZone')">
                    <i class="bi bi-plus me-1"></i>Ajouter une zone
                </button>
            </div>

            <!-- Formulaire ajout zone -->
            <div id="formZone" style="display:none" class="p-3 mb-3 rounded" style="background:#f5f5f5">
                <h6 class="fw-bold mb-3">Nouvelle zone</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small text-muted">Nom de la zone</label>
                        <input type="text" class="form-control" placeholder="Ex: Zone Thermisation">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted">Type de zone</label>
                        <select class="form-select">
                            <option>Zone Blanche (haut risque)</option>
                            <option>Zone Grise (faible risque)</option>
                            <option>Zone Rouge (vestiaires)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted">Seuil limite UFC/cm²</label>
                        <input type="number" class="form-control" placeholder="50">
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-success btn-sm me-2">Enregistrer</button>
                    <button class="btn btn-secondary btn-sm" onclick="showForm('formZone')">Annuler</button>
                </div>
            </div>

            <!-- Tableau zones -->
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Zone</th>
                        <th>Type</th>
                        <th>Seuil UFC/cm²</th>
                        <th>Statut actuel</th>
                        <th>Capteur</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Zone Production</strong></td>
                        <td><span class="badge" style="background:#e3f2fd;color:#1565c0">Zone Blanche</span></td>
                        <td>50</td>
                        <td><span class="badge bg-danger">Critique — 78</span></td>
                        <td><span class="badge bg-success">🟢 Actif</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Zone Préparation</strong></td>
                        <td><span class="badge" style="background:#e3f2fd;color:#1565c0">Zone Blanche</span></td>
                        <td>50</td>
                        <td><span class="badge bg-warning">Surveillance — 42</span></td>
                        <td><span class="badge bg-success">🟢 Actif</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Zone Stockage</strong></td>
                        <td><span class="badge" style="background:#e8f5e9;color:#2e7d32">Zone Grise</span></td>
                        <td>50</td>
                        <td><span class="badge bg-success">Conforme — 15</span></td>
                        <td><span class="badge bg-success">🟢 Actif</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Zone Conditionnement</strong></td>
                        <td><span class="badge" style="background:#e3f2fd;color:#1565c0">Zone Blanche</span></td>
                        <td>50</td>
                        <td><span class="badge bg-warning">Surveillance — 45</span></td>
                        <td><span class="badge bg-warning">🟡 Inactif</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Zone Expédition</strong></td>
                        <td><span class="badge" style="background:#e8f5e9;color:#2e7d32">Zone Grise</span></td>
                        <td>50</td>
                        <td><span class="badge bg-success">Conforme — 12</span></td>
                        <td><span class="badge bg-success">🟢 Actif</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tab Mesures -->
<div id="content-mesures" style="display:none">
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Ajouter une mesure</h5>
            </div>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Zone</label>
                    <select class="form-select">
                        <option>Zone Production</option>
                        <option>Zone Préparation</option>
                        <option>Zone Stockage</option>
                        <option>Zone Conditionnement</option>
                        <option>Zone Expédition</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Point de prélèvement</label>
                    <input type="text" class="form-control" placeholder="Ex: Couteaux">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Valeur UFC/cm²</label>
                    <input type="number" class="form-control" placeholder="Ex: 78">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Date</label>
                    <input type="date" class="form-control" value="{{ now()->format('Y-m-d') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Responsable</label>
                    <input type="text" class="form-control" placeholder="Nom">
                </div>
            </div>
            <div class="mt-3">
                <button class="btn btn-success">
                    <i class="bi bi-plus me-1"></i>Enregistrer la mesure
                </button>
            </div>
        </div>
    </div>

    <!-- Dernières mesures -->
    <div class="card">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Dernières mesures enregistrées</h5>
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Zone</th>
                        <th>Point</th>
                        <th>UFC/cm²</th>
                        <th>Statut</th>
                        <th>Responsable</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>26/04/2026 09:30</td>
                        <td>Zone Production</td>
                        <td>Couteaux</td>
                        <td class="text-danger fw-bold">82</td>
                        <td><span class="badge bg-danger">Critique</span></td>
                        <td>Sylviane</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>26/04/2026 09:15</td>
                        <td>Zone Préparation</td>
                        <td>Surface A</td>
                        <td class="text-warning fw-bold">40</td>
                        <td><span class="badge bg-warning">Surveillance</span></td>
                        <td>Aguiratou</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tab Capteurs -->
<div id="content-capteurs" style="display:none">
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Gestion des capteurs</h5>
                <button class="btn btn-success btn-sm">
                    <i class="bi bi-plus me-1"></i>Ajouter un capteur
                </button>
            </div>
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID Capteur</th>
                        <th>Zone</th>
                        <th>Dernière mesure</th>
                        <th>Fréquence</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>CPT-001</code></td>
                        <td>Zone Production</td>
                        <td>26/04/2026 09:30 — <strong class="text-danger">78 UFC/cm²</strong></td>
                        <td>Toutes les 30 min</td>
                        <td><span class="badge bg-success">🟢 Actif</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-warning me-1">Désactiver</button>
                            <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                        </td>
                    </tr>
                    <tr>
                        <td><code>CPT-002</code></td>
                        <td>Zone Préparation</td>
                        <td>26/04/2026 09:15 — <strong class="text-warning">42 UFC/cm²</strong></td>
                        <td>Toutes les 30 min</td>
                        <td><span class="badge bg-success">🟢 Actif</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-warning me-1">Désactiver</button>
                            <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                        </td>
                    </tr>
                    <tr>
                        <td><code>CPT-003</code></td>
                        <td>Zone Stockage</td>
                        <td>26/04/2026 08:45 — <strong class="text-success">15 UFC/cm²</strong></td>
                        <td>Toutes les heures</td>
                        <td><span class="badge bg-success">🟢 Actif</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-warning me-1">Désactiver</button>
                            <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                        </td>
                    </tr>
                    <tr>
                        <td><code>CPT-004</code></td>
                        <td>Zone Conditionnement</td>
                        <td>26/04/2026 08:00 — <strong class="text-warning">45 UFC/cm²</strong></td>
                        <td>Toutes les 30 min</td>
                        <td><span class="badge bg-warning">🟡 Inactif</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-success me-1">Activer</button>
                            <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tab Seuils -->
<div id="content-seuils" style="display:none">
    <div class="card">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Configuration des seuils de contamination</h5>
            <p class="text-muted small mb-4">Ces seuils déterminent le statut Conforme / Surveillance / Critique de chaque zone.</p>
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Zone</th>
                        <th>Seuil Surveillance (UFC/cm²)</th>
                        <th>Seuil Critique (UFC/cm²)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Zone Production</strong></td>
                        <td><input type="number" class="form-control form-control-sm" value="30" style="width:100px"></td>
                        <td><input type="number" class="form-control form-control-sm" value="50" style="width:100px"></td>
                        <td><button class="btn btn-sm btn-success">Enregistrer</button></td>
                    </tr>
                    <tr>
                        <td><strong>Zone Préparation</strong></td>
                        <td><input type="number" class="form-control form-control-sm" value="30" style="width:100px"></td>
                        <td><input type="number" class="form-control form-control-sm" value="50" style="width:100px"></td>
                        <td><button class="btn btn-sm btn-success">Enregistrer</button></td>
                    </tr>
                    <tr>
                        <td><strong>Zone Stockage</strong></td>
                        <td><input type="number" class="form-control form-control-sm" value="20" style="width:100px"></td>
                        <td><input type="number" class="form-control form-control-sm" value="40" style="width:100px"></td>
                        <td><button class="btn btn-sm btn-success">Enregistrer</button></td>
                    </tr>
                    <tr>
                        <td><strong>Zone Conditionnement</strong></td>
                        <td><input type="number" class="form-control form-control-sm" value="30" style="width:100px"></td>
                        <td><input type="number" class="form-control form-control-sm" value="50" style="width:100px"></td>
                        <td><button class="btn btn-sm btn-success">Enregistrer</button></td>
                    </tr>
                    <tr>
                        <td><strong>Zone Expédition</strong></td>
                        <td><input type="number" class="form-control form-control-sm" value="20" style="width:100px"></td>
                        <td><input type="number" class="form-control form-control-sm" value="40" style="width:100px"></td>
                        <td><button class="btn btn-sm btn-success">Enregistrer</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function showTab(tab) {
    ['zones','mesures','capteurs','seuils'].forEach(t => {
        document.getElementById('content-' + t).style.display = 'none';
        document.getElementById('tab-' + t).classList.remove('active');
    });
    document.getElementById('content-' + tab).style.display = 'block';
    document.getElementById('tab-' + tab).classList.add('active');
}

function showForm(id) {
    const el = document.getElementById(id);
    el.style.display = el.style.display === 'none' ? 'block' : 'none';
}
</script>
@endsection