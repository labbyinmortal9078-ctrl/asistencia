<div class="container d-flex justify-content-center align-items-center" style="min-height: 85vh;">
<div class="card p-5" style="width: 100%; max-width: 420px;">
    <div class="text-center mb-4">
    <h1 class="display-6">🏫</h1>
    <h3 class="fw-bold">EPET N°10</h3>
    <p class="text-muted">Sistema de Asistencia Escolar</p>
    </div>
    
    <?php if (!empty($error)): ?>
    <div class="alert alert-danger text-center fw-bold"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <form method="POST" action="index.php">
    <div class="mb-3">
        <label class="form-label fw-bold">Correo Electrónico</label>
        <input type="email" name="email" class="form-control form-control-lg" required autocomplete="email" placeholder="admin@epet10.edu.ar">
    </div>
    <div class="mb-4">
        <label class="form-label fw-bold">Contraseña</label>
        <input type="password" name="password" class="form-control form-control-lg" required autocomplete="current-password" placeholder="••••••••">
    </div>
    <button type="submit" class="btn btn-warning btn-lg w-100">Ingresar al Sistema</button>
    </form>
</div>
</div>