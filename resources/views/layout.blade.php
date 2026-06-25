<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InnoFaso - Surveillance Microbiologique</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar p-3">
        <div class="mb-4">
            <span class="badge bg-success fs-6">I</span>
            <strong class="ms-2">InnoFaso</strong>
            <div class="text-muted small ms-4">Surveillance Micro</div>
        </div>
       <nav class="nav flex-column gap-1">
    <a href="/" class="nav-link rounded {{ request()->is('/') ? 'active' : '' }}">
        <i class="bi bi-grid me-2"></i>Tableau de bord
    </a>
    <a href="/cartographie" class="nav-link rounded {{ request()->is('cartographie') ? 'active' : '' }}">
        <i class="bi bi-map me-2"></i>Cartographie
    </a>
    <a href="/historique" class="nav-link rounded {{ request()->is('historique') ? 'active' : '' }}">
        <i class="bi bi-clock-history me-2"></i>Historique
    </a>
    <a href="/alertes" class="nav-link rounded {{ request()->is('alertes') ? 'active' : '' }}">
        <i class="bi bi-bell me-2"></i>Alertes
    </a>
    <a href="/administration" class="nav-link rounded {{ request()->is('administration') ? 'active' : '' }}">
        <i class="bi bi-gear me-2"></i>Administration
    </a>
</nav>
        
        <div class="position-absolute bottom-0 p-3 text-muted small">
            © 2026 InnoFaso
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="main-content w-100">
        @yield('content')
    </div>
</div>
@yield('scripts')
</body>
</html>
