<?php
session_start();
$usuario = $_SESSION['usuario'] ?? 'Usuario';
session_destroy();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="refresh" content="3;url=login.php">
  <title>Biblioteca - Sesión cerrada</title>
  <link rel="stylesheet" href="public/css/style.css">
  <style>
    .logout-wrapper {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--azul-oscuro);
      background-image:
        radial-gradient(ellipse at 20% 50%, rgba(45,125,210,0.12) 0%, transparent 60%),
        radial-gradient(ellipse at 80% 20%, rgba(201,168,76,0.07) 0%, transparent 50%);
    }
    .logout-card {
      background: var(--blanco);
      border-radius: 14px;
      padding: 3rem 2.5rem;
      width: 100%;
      max-width: 400px;
      text-align: center;
      border-top: 4px solid var(--dorado);
    }
    .icono-check {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: var(--azul-suave);
      border: 2px solid var(--azul-claro);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 28px;
    }
    .logout-card h2 {
      font-family: 'Playfair Display', serif;
      font-size: 22px;
      color: var(--azul-oscuro);
      margin-bottom: 8px;
    }
    .logout-card p {
      font-size: 14px;
      color: var(--texto-suave);
      margin-bottom: 6px;
    }
    .barra-progreso {
      height: 3px;
      background: var(--gris-borde);
      border-radius: 2px;
      margin: 20px 0 16px;
      overflow: hidden;
    }
    .barra-fill {
      height: 100%;
      background: var(--azul-claro);
      border-radius: 2px;
      animation: avanzar 3s linear forwards;
    }
    @keyframes avanzar { from { width: 0%; } to { width: 100%; } }
  </style>
</head>
<body>

<div class="logout-wrapper">
  <div class="logout-card">
    <div class="icono-check">✓</div>
    <h2>Sesión cerrada</h2>
    <p>Has salido correctamente, <strong><?= htmlspecialchars($usuario) ?></strong>.</p>
    <p>Redirigiendo al inicio de sesión...</p>

    <div class="barra-progreso">
      <div class="barra-fill"></div>
    </div>

    <a href="login.php" class="btn btn-primario" style="display:inline-block">
      Ir al login ahora
    </a>
  </div>
</div>

</body>
</html>