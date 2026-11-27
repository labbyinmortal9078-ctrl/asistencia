<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
<div class="container">
    <a class="navbar-brand fw-bold" href="index.php">🏫 EPET 10</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php?action=dashboard">Asistencia</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?action=carga">Carga de Datos</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?action=reportes">Reportes</a></li>
    </ul>
    <ul class="navbar-nav">
        <li class="nav-item"><span class="nav-link text-warning fw-bold">👤 <?= htmlspecialchars($_SESSION['user_nombre']) ?></span></li>
        <li class="nav-item"><a class="nav-link text-danger fw-bold" href="index.php?action=logout">Salir</a></li>
    </ul>
    </div>
</div>
</nav>