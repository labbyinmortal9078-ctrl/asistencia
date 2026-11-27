<?php
require '../db.php';
require '../auth.php';
requireLogin();

$alumnoId = intval($_POST['alumno_id'] ?? 0);
$estado   = $_POST['estado'] ?? '';
$hoy      = date('Y-m-d');

if (!$alumnoId || !in_array($estado, ['Presente','Tarde','Falta','Justificado'])) {
    echo json_encode(['ok'=>false, 'msg'=>'Datos inválidos']); exit;
}

// Datos del alumno
$stmt = $pdo->prepare("SELECT limite_faltas FROM alumnos WHERE id = ?");
$stmt->execute([$alumnoId]);
$alumno = $stmt->fetch();

// Contar faltas actuales
$stmt = $pdo->prepare("SELECT COUNT(*) FROM asistencia WHERE alumno_id = ? AND estado = 'Falta'");
$stmt->execute([$alumnoId]);
$faltasActuales = (int)$stmt->fetchColumn();

// Validar límite si se intenta registrar Falta
if ($estado === 'Falta' && ($faltasActuales + 1) > $alumno['limite_faltas']) {
    echo json_encode(['ok'=>false, 'msg'=>'⚠️ El alumno superó el límite de faltas permitido']); exit;
}

// Insertar o actualizar asistencia de hoy
$stmt = $pdo->prepare("
INSERT INTO asistencia (alumno_id, fecha, estado)
VALUES (?, ?, ?)
ON DUPLICATE KEY UPDATE estado = VALUES(estado)
");
$stmt->execute([$alumnoId, $hoy, $estado]);

echo json_encode(['ok'=>true]);