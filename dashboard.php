<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
$usuario_actual = $_SESSION['usuario'];
$es_admin       = ($usuario_actual === 'administrador');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Biblioteca - Panel principal</title>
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
  <a href="dashboard.php" class="activo">Inicio</a>
  <a href="empleados.php">Empleados</a>
  <a href="alumnos.php">Alumnos</a>
  <a href="profesores.php">Profesores</a>
  <a href="libros.php">Libros</a>
</nav>

<!-- CONTENIDO -->
<main>
  <h2 class="titulo-seccion">Panel principal</h2>
  <p class="subtitulo-seccion">
    Bienvenido — usuario activo: <strong><?= htmlspecialchars($usuario_actual) ?></strong>
    <?php if ($es_admin): ?>
      <span style="margin-left:10px;background:var(--dorado);color:var(--azul-oscuro);
                   font-size:11px;font-weight:600;padding:2px 10px;border-radius:20px;
                   letter-spacing:0.5px;">ADMINISTRADOR</span>
    <?php endif; ?>
  </p>

  <div class="card">
    <div class="bienvenida">
      <img src="gatinhoestudinho.jpg" alt="Biblioteca universitaria">
      <div class="bienvenida-texto">
        <h2>Sistema de Biblioteca Universitaria</h2>
        <p>
          Este sistema permite gestionar de manera eficiente los recursos de la biblioteca:
          registro de empleados, alumnos, profesores, catálogo de libros y préstamos.
        </p>
        <?php if ($es_admin): ?>
          <p style="margin-top:12px">
            Como <strong>administrador</strong> tienes acceso completo: puedes registrar,
            modificar y dar de baja en todos los módulos del sistema.
          </p>
        <?php else: ?>
          <p style="margin-top:12px">
            Tu rol de <strong>empleado</strong> te permite registrar libros y consultar
            la información del sistema. Las altas y bajas de personal solo las puede
            realizar el administrador.
          </p>
        <?php endif; ?>
      </div>
    </div>
  </div>

</main>
</body>
</html>