@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Cartographie de l'usine</h2>
        <p class="text-muted">Vue complète des zones de production</p>
    </div>
    <span class="badge bg-success">🟢 Capteurs actifs | Temps réel</span>
</div>

<div class="card">
    <div class="card-body p-0">
        <iframe 
            src="http://localhost:3000" 
            width="100%" 
            height="800px" 
            frameborder="0"
            style="border-radius: 8px;">
        </iframe>
    </div>
</div>
@endsection