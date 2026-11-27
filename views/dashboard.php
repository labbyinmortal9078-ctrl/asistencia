<?php
// Traer alumnos con su curso
$alumnos = $pdo->query("
SELECT a.*, c.nombre AS curso
FROM alumnos a LEFT JOIN cursos c ON a.curso_id = c.id
ORDER BY a.apellido, a.nombre
")->fetchAll();

// Asistencia de hoy
$hoy = date('Y-m-d');
$asistHoy = [];
$stmt = $pdo->prepare("SELECT alumno_id, estado FROM asistencia WHERE fecha = ?");
$stmt->execute([$hoy]);
foreach ($stmt->fetchAll() as $r) { $asistHoy[$r['alumno_id']] = $r['estado']; }
?>
<div class="container pb-5">
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>✅ Asistencia de Hoy</h2>
    <span class="badge bg-secondary fs-6"><?= date('d/m/Y') ?></span>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle">
    <thead class="table-warning">
        <tr>
        <th>DNI</th><th>Alumno</th><th>Género</th><th>Curso</th><th>Estado Actual</th><th>Marcar</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($alumnos as $a): ?>
        <tr>
        <td><?= htmlspecialchars($a['dni']) ?></td>
        <td class="fw-bold"><?= htmlspecialchars($a['apellido'] . ', ' . $a['nombre']) ?></td>
        <td><?= $a['genero'] === 'M' ? 'Hombre' : ($a['genero'] === 'F' ? 'Mujer' : 'X') ?></td>
        <td><?= htmlspecialchars($a['curso'] ?? '-') ?></td>
        <td>
            <?php if (isset($asistHoy[$a['id']])): ?>
            <?php $e = $asistHoy[$a['id']]; ?>
            <span class="badge bg-<?= $e==='Presente'?'success':($e==='Tarde'?'warning':($e==='Falta'?'danger':'secondary')) ?>">
                <?= $e ?>
            </span>
            <?php else: ?>
            <span class="badge bg-light text-dark border">Sin registrar</span>
            <?php endif; ?>
        </td>
        <td>
            <select class="form-select form-select-sm w-auto" onchange="marcar(<?= $a['id'] ?>, this.value)">
            <option value="">Elegir...</option>
            <option value="Presente">Presente</option>
            <option value="Tarde">Tarde</option>
            <option value="Falta">Falta</option>
            <option value="Justificado">Justificado</option>
            </select>
        </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    </table>
</div>
</div>

<script>
function marcar(alumnoId, estado) {
if (!estado) return;
fetch('api/guardar_asistencia.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `alumno_id=${alumnoId}&estado=${estado}`
})
.then(r => r.json())
.then(data => {
    if (data.ok) location.reload();
    else alert(data.msg);
});
}
</script>