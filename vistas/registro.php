<?php
session_start();
$flash = $_SESSION['registro_flash'] ?? [];
unset($_SESSION['registro_flash']);

$errores = $flash['errores'] ?? [];
$nombre = $flash['nombre'] ?? '';
$correo = $flash['correo'] ?? '';

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#080C12">
  <title>Crear cuenta · Arquitectura</title>

  <!-- Tipografía: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="../styles/registro.css">
</head>
<body>

  <main class="registro">
    <section class="tarjeta" aria-labelledby="registro-titulo">

      <!-- Marca -->
      <a class="marca" href="../index.php" aria-label="Arquitectura, ir al inicio">
        <svg viewBox="0 0 32 32" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
          <path d="M16 3 28 9.5v13L16 29 4 22.5v-13z"/>
          <path d="M4 9.5 16 16l12-6.5M16 16v13"/>
        </svg>
        <span>Arquitectura</span>
      </a>

      <h1 id="registro-titulo" class="tarjeta__titulo">Crea tu cuenta</h1>
      <p class="tarjeta__subtitulo">Empieza a diseñar en 3D con Arquitectura.</p>

      <!-- Errores del servidor (PHP) -->
      <?php if (!empty($errores)): ?>
        <div class="alerta" role="alert">
          <ul>
            <?php foreach ($errores as $error): ?>
              <li><?= e($error) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <!-- El procesamiento del formulario está en logica/registro_logica.php -->
      <form class="formulario" action="../logica/registro_logica.php" method="post">

        <div class="campo">
          <label for="nombre">Nombre completo</label>
          <input type="text" id="nombre" name="nombre" value="<?= e($nombre) ?>"
                 autocomplete="name" maxlength="100" required>
        </div>

        <div class="campo">
          <label for="correo">Correo electrónico</label>
          <input type="email" id="correo" name="correo" value="<?= e($correo) ?>"
                 autocomplete="email" maxlength="150" required>
        </div>

        <div class="campo">
          <label for="contrasena">Contraseña</label>
          <input type="password" id="contrasena" name="contrasena"
                 autocomplete="new-password" minlength="8" maxlength="72"
                 aria-describedby="ayuda-contrasena" required>
          <p class="campo__ayuda" id="ayuda-contrasena">Mínimo 8 caracteres.</p>
        </div>

        <div class="campo">
          <label for="confirmar">Confirmar contraseña</label>
          <input type="password" id="confirmar" name="confirmar"
                 autocomplete="new-password" minlength="8" maxlength="72" required>
        </div>

        <button class="btn-primario" type="submit">Crear cuenta</button>
      </form>

      <p class="tarjeta__pie">
        ¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>
      </p>

    </section>
  </main>

</body>
</html>
