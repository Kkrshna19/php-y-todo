<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
require_once 'config/db.php';

$usuario_actual = $_SESSION['usuario'];
$es_admin       = ($usuario_actual === 'administrador');
$mensaje        = '';
$tipo_msg       = 'exito';
$accion         = $_GET['accion'] ?? '';

/* ── Bloquear acciones restringidas si no es admin ── */
if (!$es_admin && in_array($accion, ['registrar', 'baja'])) {
    $mensaje  = "No tienes permisos para realizar esta acción.";
    $tipo_msg = 'error';
    $accion   = '';
}

/* ── Registrar profesor (SQL empotrado) ── */
if ($es_admin && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
    $stmt = $pdo->prepare(
        "INSERT INTO Profesor
           (codigo, nombre, departamento, correo, direccion, telefono, sexo, fecha_nac)
         VALUES
           (:codigo, :nombre, :depto, :correo, :dir, :tel, :sexo, :fnac)"
    );
    $stmt->execute([
        ':codigo'  => $_POST['codigo'],
        ':nombre'  => $_POST['nombre'],
        ':depto'   => $_POST['departamento'],
        ':correo'  => $_POST['correo'],
        ':dir'     => $_POST['direccion'],
        ':tel'     => $_POST['telefono'],
        ':sexo'    => $_POST['sexo'],
        ':fnac'    => $_POST['fecha_nac'],
    ]);
    $mensaje = "Profesor registrado correctamente.";
    $accion  = 'consulta_general';
}

/* ── Dar de baja profesor (SQL empotrado) ── */
if ($es_admin && isset($_GET['baja']) && !empty($_GET['baja'])) {
    $stmt = $pdo->prepare("DELETE FROM Profesor WHERE codigo = :codigo");
    $stmt->execute([':codigo' => $_GET['baja']]);
    $mensaje = "Profesor dado de baja correctamente.";
    $accion  = 'consulta_general';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Biblioteca - Profesores</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<!-- HEADER -->
<header>
  <div class="header-brand">
    <h1>Biblioteca <span>Leer para aprender</span></h1>
  </div>
  <div class="header-usuario">
    <div class="avatar <?= $es_admin ? 'avatar-admin' : 'avatar-empleado' ?>"
         title="<?= $es_admin ? 'Administrador' : 'Empleado' ?>">
      <?= strtoupper(substr($usuario_actual, 0, 1)) ?>
    </div>
    <div style="line-height:1.3">
      <span style="display:block;font-size:14px"><?= htmlspecialchars($usuario_actual) ?></span>
      <span style="display:block;font-size:11px;opacity:0.65">
        <?= $es_admin ? 'Administrador' : 'Empleado' ?>
      </span>
    </div>
    <a href="logout.php" class="btn-salir">Cerrar sesión</a>
  </div>
</header>

<!-- MENÚ -->
<nav class="menu-principal">
  <a href="dashboard.php">Inicio</a>
  <a href="empleados.php">Empleados</a>
  <a href="alumnos.php">Alumnos</a>
  <a href="profesores.php" class="activo">Profesores</a>
  <a href="libros.php">Libros</a>
</nav>

<!-- CONTENIDO -->
<main>
  <h2 class="titulo-seccion">Gestión de profesores</h2>
  <p class="subtitulo-seccion">Administra el registro de profesores de la biblioteca</p>

  <!-- Submenú -->
  <div style="display:flex;gap:10px;margin-bottom:1.5rem;flex-wrap:wrap;align-items:center">
    <?php if ($es_admin): ?>
      <a href="?accion=registrar"
         class="btn <?= $accion==='registrar' ? 'btn-primario' : 'btn-secundario' ?>">
        Registrar
      </a>
    <?php endif; ?>
    <a href="?accion=consulta_general"
       class="btn <?= $accion==='consulta_general' ? 'btn-primario' : 'btn-secundario' ?>">
      Consulta general
    </a>
    <a href="dashboard.php" class="btn btn-secundario">← Volver</a>
    <?php if (!$es_admin): ?>
      <span style="font-size:12px;color:var(--texto-suave);margin-left:8px;">
        Solo consulta — las modificaciones requieren rol de administrador.
      </span>
    <?php endif; ?>
  </div>

  <?php if ($mensaje): ?>
    <div class="alerta alerta-<?= $tipo_msg ?>"><?= htmlspecialchars($mensaje) ?></div>
  <?php endif; ?>

  <!-- FORMULARIO REGISTRAR -->
  <?php if ($accion === 'registrar' && $es_admin): ?>
  <div class="card">
    <div class="card-titulo">Registrar nuevo profesor</div>
    <form method="POST">
      <div class="form-grid">
        <div class="form-grupo">
          <label>Código</label>
          <input type="text" name="codigo" required>
        </div>
        <div class="form-grupo">
          <label>Nombre completo</label>
          <input type="text" name="nombre" required>
        </div>
        <div class="form-grupo">
          <label>Departamento</label>
          <input type="text" name="departamento">
        </div>
        <div class="form-grupo">
          <label>Correo</label>
          <input type="email" name="correo">
        </div>
        <div class="form-grupo">
          <label>Dirección</label>
          <input type="text" name="direccion">
        </div>
        <div class="form-grupo">
          <label>Teléfono</label>
          <input type="text" name="telefono">
        </div>
        <div class="form-grupo">
          <label>Sexo</label>
          <select name="sexo">
            <option value="M">Masculino</option>
            <option value="F">Femenino</option>
          </select>
        </div>
        <div class="form-grupo">
          <label>Fecha de nacimiento</label>
          <input type="date" name="fecha_nac">
        </div>
      </div>
      <button type="submit" name="registrar" class="btn btn-primario">Guardar profesor</button>
    </form>
  </div>
  <?php endif; ?>

  <!-- CONSULTA GENERAL -->
  <?php if ($accion === 'consulta_general'): ?>
  <div class="tabla-contenedor">
    <table class="tabla">
      <thead>
        <tr>
          <th>Código</th>
          <th>Nombre</th>
          <th>Departamento</th>
          <th>Correo</th>
          <th>Dirección</th>
          <th>Teléfono</th>
          <th>Sexo</th>
          <th>Fecha nac.</th>
          <?php if ($es_admin): ?><th>Acciones</th><?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php
        $stmt = $pdo->query("SELECT * FROM Profesor ORDER BY codigo");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
        ?>
        <tr>
          <td><?= htmlspecialchars($row['codigo']) ?></td>
          <td><?= htmlspecialchars($row['nombre']) ?></td>
          <td><?= htmlspecialchars($row['departamento']) ?></td>
          <td><?= htmlspecialchars($row['correo']) ?></td>
          <td><?= htmlspecialchars($row['direccion']) ?></td>
          <td><?= htmlspecialchars($row['telefono']) ?></td>
          <td><?= $row['sexo'] === 'F' ? 'Femenino' : 'Masculino' ?></td>
          <td><?= $row['fecha_nac'] ?></td>
          <?php if ($es_admin): ?>
          <td>
            <a href="?accion=consulta_general&baja=<?= urlencode($row['codigo']) ?>"
               class="btn btn-secundario"
               style="font-size:12px;padding:5px 12px;color:var(--error);border-color:var(--error);"
               onclick="return confirm('¿Confirmas dar de baja a <?= htmlspecialchars($row['nombre']) ?>?')">
              Dar de baja
            </a>
          </td>
          <?php endif; ?>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

</main>
</body>
</html>