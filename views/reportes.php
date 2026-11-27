<?php
include 'includes/nav.php';

// Total general por estado
$total = $pdo->query("
SELECT estado, COUNT(*) AS total FROM asistencia GROUP BY estado
")->fetchAll();

// Informe por alumno
$porAlumno = $pdo->query("
SELECT a.dni, a.nombre, a.apellido,
        SUM(CASE WHEN s.estado='Presente' THEN 1 ELSE 0 END) AS presentes,
        SUM(CASE WHEN s.estado='Tarde' THEN 1 ELSE 0 END) AS tardes,
        SUM(CASE WHEN s.estado='Falta' THEN 1 ELSE 0 END) AS faltas,
        a.limite_faltas
FROM alumnos a
LEFT JOIN asistencia s ON a.id = s.alumno_id
GROUP BY a.id
ORDER BY faltas DESC
")->fetchAll();
?>
<div class="container mt-4">
<h2>📊 Reportes de Asistencia</h2>

<h4 class="mt-4">Total General</h4>
<div class="row">
    <?php foreach ($total as $t): ?>
    <div class="col-md-3">
        <div class="card text-center p-3 shadow-sm border-0 bg-light">
        <h5><?= $t['estado'] ?></h5>
        <h3 class="text-primary"><?= $t['total'] ?></h3>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<h4 class="mt-5">Informe por Alumno</h4>
<div class="table-responsive">
    <table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr><th>DNI</th><th>Alumno</th><th>Presentes</th><th>Tardes</th><th>Faltas</th><th>Límite</th><th>Estado</th></tr>
    </thead>
    <tbody>
    <?php foreach ($porAlumno as $a): ?>
        <tr>
        <td><?= htmlspecialchars($a['dni']) ?></td>
        <td><?= htmlspecialchars($a['apellido'].', '.$a['nombre']) ?></td>
        <td><?= $a['presentes'] ?></td>
        <td><?= $a['tardes'] ?></td>
        <td><?= $a['faltas'] ?></td>
        <td><?= $a['limite_faltas'] ?></td>
        <td>
            <?php if ($a['faltas'] > $a['limite_faltas']): ?>
            <span class="badge bg-danger">Superado</span>
            <?php else: ?>
            <span class="badge bg-success">OK</span>
            <?php endif; ?>
        </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    </table>
</div>
</div>