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

/* ── Bloquear baja si no es admin ── */
if (!$es_admin && $accion === 'baja') {
    $mensaje  = "No tienes permisos para realizar esta acción.";
    $tipo_msg = 'error';
    $accion   = '';
}

/* ── Registrar libro (SQL empotrado) — admin y empleados ── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
    $stmt = $pdo->prepare(
        "INSERT INTO Libro
           (isbn, titulo, autores, editorial, anio_pub, num_ejemplar)
         VALUES
           (:isbn, :titulo, :autores, :editorial, :anio, :ejemplar)"
    );
    $stmt->execute([
        ':isbn'      => $_POST['isbn'],
        ':titulo'    => $_POST['titulo'],
        ':autores'   => $_POST['autores'],
        ':editorial' => $_POST['editorial'],
        ':anio'      => $_POST['anio_pub'],
        ':ejemplar'  => $_POST['num_ejemplar'],
    ]);
    $mensaje = "Libro registrado correctamente.";
    $accion  = 'consulta_general';
}

/* ── Dar de baja libro (SQL empotrado) — solo admin ── */
if ($es_admin && isset($_GET['baja_isbn'], $_GET['baja_ej'])) {
    $stmt = $pdo->prepare(
        "DELETE FROM Libro WHERE isbn = :isbn AND num_ejemplar = :ej"
    );
    $stmt->execute([
        ':isbn' => $_GET['baja_isbn'],
        ':ej'   => $_GET['baja_ej'],
    ]);
    $mensaje = "Ejemplar dado de baja correctamente.";
    $accion  = 'consulta_general';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Biblioteca - Libros</title>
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
  <a href="profesores.php">Profesores</a>
  <a href="libros.php" class="activo">Libros</a>
</nav>

<!-- CONTENIDO -->
<main>
  <h2 class="titulo-seccion">Gestión de libros</h2>
  <p class="subtitulo-seccion">Catálogo de libros de la biblioteca</p>

  <!-- Submenú -->
  <div style="display:flex;gap:10px;margin-bottom:1.5rem;flex-wrap:wrap;align-items:center">
    <a href="?accion=registrar"
       class="btn <?= $accion==='registrar' ? 'btn-primario' : 'btn-secundario' ?>">
      Registrar
    </a>
    <a href="?accion=consulta_general"
       class="btn <?= $accion==='consulta_general' ? 'btn-primario' : 'btn-secundario' ?>">
      Consulta general
    </a>
    <a href="dashboard.php" class="btn btn-secundario">← Volver</a>
  </div>

  <?php if ($mensaje): ?>
    <div class="alerta alerta-<?= $tipo_msg ?>"><?= htmlspecialchars($mensaje) ?></div>
  <?php endif; ?>

  <!-- FORMULARIO REGISTRAR (admin y empleados) -->
  <?php if ($accion === 'registrar'): ?>
  <div class="card">
    <div class="card-titulo">Registrar nuevo libro</div>
    <form method="POST">
      <div class="form-grid">
        <div class="form-grupo">
          <label>ISBN</label>
          <input type="text" name="isbn" required>
        </div>
        <div class="form-grupo">
          <label>Número de ejemplar</label>
          <input type="number" name="num_ejemplar" min="1" required>
        </div>
        <div class="form-grupo" style="grid-column: span 2">
          <label>Título</label>
          <input type="text" name="titulo" required>
        </div>
        <div class="form-grupo" style="grid-column: span 2">
          <label>Autor(es)</label>
          <input type="text" name="autores">
        </div>
        <div class="form-grupo">
          <label>Editorial</label>
          <input type="text" name="editorial">
        </div>
        <div class="form-grupo">
          <label>Año de publicación</label>
          <input type="number" name="anio_pub" min="1900" max="2100">
        </div>
      </div>
      <button type="submit" name="registrar" class="btn btn-primario">Guardar libro</button>
    </form>
  </div>
  <?php endif; ?>

  <!-- CONSULTA GENERAL -->
  <?php if ($accion === 'consulta_general'): ?>
  <div class="tabla-contenedor">
    <table class="tabla">
      <thead>
        <tr>
          <th>ISBN</th>
          <th>Título</th>
          <th>Autor(es)</th>
          <th>Editorial</th>
          <th>Año</th>
          <th>Ejemplar</th>
          <?php if ($es_admin): ?><th>Acciones</th><?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php
        $stmt = $pdo->query("SELECT * FROM Libro ORDER BY isbn, num_ejemplar");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
        ?>
        <tr>
          <td><?= htmlspecialchars($row['isbn']) ?></td>
          <td><?= htmlspecialchars($row['titulo']) ?></td>
          <td><?= htmlspecialchars($row['autores']) ?></td>
          <td><?= htmlspecialchars($row['editorial']) ?></td>
          <td><?= $row['anio_pub'] ?></td>
          <td style="text-align:center"><?= $row['num_ejemplar'] ?></td>
          <?php if ($es_admin): ?>
          <td>
            <a href="?accion=consulta_general&baja_isbn=<?= urlencode($row['isbn']) ?>&baja_ej=<?= $row['num_ejemplar'] ?>"
               class="btn btn-secundario"
               style="font-size:12px;padding:5px 12px;color:var(--error);border-color:var(--error);"
               onclick="return confirm('¿Dar de baja ejemplar <?= $row['num_ejemplar'] ?> de este libro?')">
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