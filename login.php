<?php
session_start();
require_once 'config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'];
    $pass    = $_POST['password'];

    $stmt = $pdo->prepare(
        "SELECT * FROM Usuario WHERE nombre_del_usuario = :u AND contrasena = :p"
    );
    $stmt->execute([':u' => $usuario, ':p' => $pass]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['usuario'] = $usuario;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Biblioteca - Iniciar sesión</title>
  <link rel="stylesheet" href="public/css/style.css">
  <style>
    /* Fondo con canvas de red */
    .login-wrapper { position: relative; overflow: hidden; }
    #red-canvas    { position: absolute; inset: 0; z-index: 0; opacity: 0.5; }
    .login-card    { position: relative; z-index: 1; }

    /* Logo UDG horizontal */
    .logo-udg {
      display: block;
      width: 100%;
      max-width: 350px;
      height: auto;
      margin: 0 auto 20px;
      /* Inversion de color del logo */
      filter: invert(1);
      /*opacity: 0.9;*/
    }

    /* Separador entre logo y título */
    .login-divider {
      width: 40px;
      height: 2px;
      background: var(--dorado);
      margin: 0 auto 14px;
      border-radius: 2px;
    }
  </style>
</head>
<body>

<div class="login-wrapper">
  <canvas id="red-canvas"></canvas>

  <div class="login-card">
    <div class="login-logo">

      <img
        src="logo_udg.png"
        alt="Universidad de Guadalajara"
        class="logo-udg"
      >

      <div class="login-divider"></div>

      <h1>Biblioteca</h1>
      <p>Leer para aprender</p>
    </div>

    <?php if ($error): ?>
      <div class="alerta alerta-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-grupo">
        <label>Usuario</label>
        <input type="text" name="usuario" placeholder="Ingresa tu usuario" required>
      </div>
      <div class="form-grupo">
        <label>Contraseña</label>
        <input type="password" name="password" placeholder="*****" required>
      </div>
      <button type="submit" class="btn btn-primario" style="width:100%;margin-top:8px">
        Ingresar
      </button>
    </form>
  </div>
</div>

<script>
const canvas = document.getElementById('red-canvas');
const ctx    = canvas.getContext('2d');
let W, H, nodos;

function init() {
  W = canvas.width  = window.innerWidth;
  H = canvas.height = window.innerHeight;
  nodos = Array.from({ length: 65 }, () => ({
    x:  Math.random() * W,
    y:  Math.random() * H,
    vx: (Math.random() - 0.5) * 0.45,
    vy: (Math.random() - 0.5) * 0.45,
    r:  Math.random() * 1.8 + 0.8,
  }));
}

function animar() {
  ctx.clearRect(0, 0, W, H);
  const MAX_DIST = 140;

  for (let i = 0; i < nodos.length; i++) {
    const a = nodos[i];
    a.x += a.vx;
    a.y += a.vy;
    if (a.x < 0 || a.x > W) a.vx *= -1;
    if (a.y < 0 || a.y > H) a.vy *= -1;

    ctx.beginPath();
    ctx.arc(a.x, a.y, a.r, 0, Math.PI * 2);
    ctx.fillStyle = 'rgba(201,168,76,0.75)';
    ctx.fill();

    for (let j = i + 1; j < nodos.length; j++) {
      const b    = nodos[j];
      const dx   = a.x - b.x;
      const dy   = a.y - b.y;
      const dist = Math.sqrt(dx * dx + dy * dy);
      if (dist < MAX_DIST) {
        const alpha = (1 - dist / MAX_DIST) * 0.3;
        ctx.beginPath();
        ctx.moveTo(a.x, a.y);
        ctx.lineTo(b.x, b.y);
        ctx.strokeStyle = `rgba(45,125,210,${alpha})`;
        ctx.lineWidth   = 0.7;
        ctx.stroke();
      }
    }
  }
  requestAnimationFrame(animar);
}

window.addEventListener('resize', init);
init();
animar();
</script>

</body>
</html>