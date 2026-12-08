<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$headerRutaBase = isset($proyectos) || isset($proyecto) ? '../' : '';
$headerEnProyectos = isset($proyectos);
?>
<header class="cabecera">
  <div class="cabecera__interior">
    <a class="marca" href="<?= $headerRutaBase ?>index.php" aria-label="Arquitectura, ir al inicio">
      <svg class="marca__logo" viewBox="0 0 32 32" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
        <path d="M16 3 28 9.5v13L16 29 4 22.5v-13z"/>
        <path d="M4 9.5 16 16l12-6.5M16 16v13"/>
      </svg>
      <span class="marca__nombre">Arquitectura</span>
    </a>

    <nav class="nav" aria-label="Principal">
      <a class="nav__enlace<?= $headerEnProyectos ? ' activo' : '' ?>"
         href="<?= $headerRutaBase ?>logica/proyectos_logica.php"
         <?= $headerEnProyectos ? 'aria-current="page"' : '' ?>>Mis Proyectos</a>
      <a class="nav__enlace" href="<?= $headerRutaBase ?>index.php#premium">Premium</a>
    </nav>

    <div class="acciones">
      <?php if (isset($_SESSION['id_usuario'])): ?>
        <span class="usuario">
          <i class="fa-regular fa-circle-user" aria-hidden="true"></i>
          <?= htmlspecialchars(mb_strtoupper($_SESSION['nombre'] ?? 'Usuario', 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>
        </span>
        <a class="btn btn--contorno btn--sm" href="<?= $headerRutaBase ?>logica/logout_logica.php">
          <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
          Cerrar sesión
        </a>
      <?php else: ?>
        <a class="btn btn--contorno btn--sm" href="<?= $headerRutaBase ?>vistas/login.php">Iniciar sesión</a>
        <a class="btn btn--primario btn--sm" href="<?= $headerRutaBase ?>vistas/registro.php">Crear cuenta</a>
      <?php endif; ?>
    </div>
  </div>
</header>
