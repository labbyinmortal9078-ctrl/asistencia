<?php
// Procesar POSTs
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tipo'])) {
    if ($_POST['tipo'] === 'alumno') {
        $stmt = $pdo->prepare("INSERT INTO alumnos (dni,nombre,apellido,genero,curso_id,limite_faltas) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$_POST['dni'], $_POST['nombre'], $_POST['apellido'], $_POST['genero'], $_POST['curso_id'] ?: null, $_POST['limite_faltas']]);
        echo "<div class='alert alert-success'>Alumno cargado correctamente.</div>";
    }
    if ($_POST['tipo'] === 'docente') {
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre,email,password_hash,rol) VALUES (?,?,?,?)");
        $stmt->execute([$_POST['nombre'], $_POST['email'], password_hash($_POST['password'], PASSWORD_DEFAULT), $_POST['rol']]);
        echo "<div class='alert alert-success'>Docente cargado correctamente.</div>";
    }
    if ($_POST['tipo'] === 'curso') {
        $stmt = $pdo->prepare("INSERT INTO cursos (nombre,turno) VALUES (?,?)");
        $stmt->execute([$_POST['nombre'], $_POST['turno']]);
        echo "<div class='alert alert-success'>Curso cargado correctamente.</div>";
    }
    if ($_POST['tipo'] === 'horario') {
        $stmt = $pdo->prepare("INSERT INTO horarios (curso_id,dia_semana,hora_inicio,hora_fin,materia,docente_id) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$_POST['curso_id'], $_POST['dia_semana'], $_POST['hora_inicio'], $_POST['hora_fin'], $_POST['materia'], $_POST['docente_id'] ?: null]);
        echo "<div class='alert alert-success'>Horario cargado correctamente.</div>";
    }
}

$cursos  = $pdo->query("SELECT * FROM cursos")->fetchAll();
$docentes = $pdo->query("SELECT id,nombre FROM usuarios WHERE rol='docente'")->fetchAll();
?>
<div class="container pb-5">
<div class="card p-4">
    <h2 class="mb-4">📋 Carga de Datos</h2>
    
    <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
    <li class="nav-item"><a class="nav-link active" data-bs-toggle="pill" href="#tab-alumno">Alumno</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#tab-docente">Docente</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#tab-curso">Curso</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#tab-horario">Horario</a></li>
    </ul>

    <div class="tab-content" id="pills-tabContent">
    <!-- TAB ALUMNO -->
    <div class="tab-pane fade show active" id="tab-alumno">
        <form method="POST" class="row g-3">
        <input type="hidden" name="tipo" value="alumno">
        <div class="col-md-3"><input name="dni" class="form-control" placeholder="DNI" required></div>
        <div class="col-md-3"><input name="nombre" class="form-control" placeholder="Nombre" required></div>
        <div class="col-md-3"><input name="apellido" class="form-control" placeholder="Apellido" required></div>
        <div class="col-md-3">
            <select name="genero" class="form-select" required>
            <option value="">Género</option>
            <option value="M">Hombre</option><option value="F">Mujer</option><option value="X">X</option>
            </select>
        </div>
        <div class="col-md-4">
            <select name="curso_id" class="form-select">
            <option value="">Curso</option>
            <?php foreach ($cursos as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3"><input type="number" name="limite_faltas" class="form-control" value="15" required title="Límite de faltas"></div>
        <div class="col-md-3"><button class="btn btn-warning w-100">Guardar Alumno</button></div>
        </form>
    </div>

    <!-- TAB DOCENTE -->
    <div class="tab-pane fade" id="tab-docente">
        <form method="POST" class="row g-3">
        <input type="hidden" name="tipo" value="docente">
        <div class="col-md-4"><input name="nombre" class="form-control" placeholder="Nombre completo" required></div>
        <div class="col-md-4"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
        <div class="col-md-4"><input type="password" name="password" class="form-control" placeholder="Contraseña" required></div>
        <div class="col-md-4">
            <select name="rol" class="form-select">
            <option value="docente">Docente</option><option value="admin">Admin</option>
            </select>
        </div>
        <div class="col-md-4"><button class="btn btn-warning w-100">Guardar Docente</button></div>
        </form>
    </div>

    <!-- TAB CURSO -->
    <div class="tab-pane fade" id="tab-curso">
        <form method="POST" class="row g-3">
        <input type="hidden" name="tipo" value="curso">
        <div class="col-md-6"><input name="nombre" class="form-control" placeholder="Ej: 4to Año Electromecánica" required></div>
        <div class="col-md-4">
            <select name="turno" class="form-select" required>
            <option value="">Turno</option>
            <option>Mañana</option><option>Tarde</option><option>Noche</option>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-warning w-100">Guardar</button></div>
        </form>
    </div>

    <!-- TAB HORARIO -->
    <div class="tab-pane fade" id="tab-horario">
        <form method="POST" class="row g-3">
        <input type="hidden" name="tipo" value="horario">
        <div class="col-md-3">
            <select name="curso_id" class="form-select" required>
            <option value="">Curso</option>
            <?php foreach ($cursos as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="dia_semana" class="form-select" required>
            <option value="">Día</option>
            <option>Lunes</option><option>Martes</option><option>Miércoles</option><option>Jueves</option><option>Viernes</option>
            </select>
        </div>
        <div class="col-md-2"><input type="time" name="hora_inicio" class="form-control" required></div>
        <div class="col-md-2"><input type="time" name="hora_fin" class="form-control" required></div>
        <div class="col-md-3"><input name="materia" class="form-control" placeholder="Materia" required></div>
        <div class="col-md-4">
            <select name="docente_id" class="form-select">
            <option value="">Docente (Opcional)</option>
            <?php foreach ($docentes as $d): ?><option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nombre']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4"><button class="btn btn-warning w-100">Guardar Horario</button></div>
        </form>
    </div>
    </div>
</div>
</div>