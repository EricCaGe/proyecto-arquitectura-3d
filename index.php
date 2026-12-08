<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#080C12">
  <meta name="description" content="Arquitectura: herramienta profesional para modelado paramétrico y construcción en 3D.">
  <title>Arquitectura · Diseña arquitectura en 3D, sin fricción</title>

  <!-- Tipografía: Inter (pesos 300 para H1, 400 texto, 500 microcopy) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

  <!-- Iconos: Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link rel="stylesheet" href="./styles/index.css">
<link rel="stylesheet" href="./styles/header.css">
<script type="importmap">
{
  "imports": {
    "three": "https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js",
    "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.160.0/examples/jsm/"
  }
}
</script>
</head>

<body class="<?= isset($_SESSION['id_usuario']) ? 'sesion-iniciada' : 'sesion-cerrada' ?>">
  <?php include __DIR__ . '/vistas/header.php'; ?>

  <div class="sitio">

    <!-- ============ CONTENIDO ============ -->
    <main>
      <section class="hero" aria-labelledby="hero-titulo">
        <div id="lienzo-3d" style="position:absolute; inset:0;"></div>
        <div class="hero__contenido">
          <h1 id="hero-titulo" class="hero__titulo">Diseña arquitectura en 3D, sin fricción.</h1>
          <p class="hero__subtitulo">Herramienta profesional para modelado paramétrico y construcción.</p>
          <div class="hero__acciones">
            <a class="btn btn--primario" href="vistas/registro.php">Crear proyecto gratis</a>
            <a class="btn btn--fantasma" href="#demo">Ver demo</a>
          </div>
        </div>

        <!-- Tarjeta flotante OPCIONAL: preview del editor 3D (elimina este bloque para quitarla) -->
        <a class="editor" href="#demo" aria-label="Abrir la demo del editor 3D">
          <div class="editor__barra">
            <span class="editor__puntos" aria-hidden="true"><i></i><i></i><i></i></span>
            <span class="editor__titulo">Casa Lago · Editor 3D</span>
          </div>
          <div class="editor__cuerpo">
            <div class="editor__herramientas" aria-hidden="true">
              <i class="fa-solid fa-arrow-pointer"></i>
              <i class="fa-solid fa-cube"></i>
              <i class="fa-solid fa-ruler-combined"></i>
              <i class="fa-solid fa-layer-group"></i>
              <i class="fa-solid fa-sun"></i>
            </div>
            <div class="editor__vista" aria-hidden="true"></div>
            <div class="editor__panel" aria-hidden="true">
              <span style="--c:#E8E2D6"></span><span style="--c:#9AA5B1"></span><span style="--c:#4A5568"></span>
              <span style="--c:#C9A27A"></span><span style="--c:#7A5C43"></span><span style="--c:#2B3340"></span>
              <span style="--c:#4AFDC6"></span><span style="--c:#5CE1E6"></span><span style="--c:#F2A65A"></span>
              <span style="--c:#B8C4CE"></span><span style="--c:#6B7B6C"></span><span style="--c:#D9D4CA"></span>
            </div>
          </div>
        </a>

        <span class="hero__bajar" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
      </section>
    </main>

  </div>
<!-- Botón flotante: modo día / noche -->
<button id="btn-modo" class="btn-modo" type="button" aria-label="Cambiar a modo día">
  <i class="fa-solid fa-sun" aria-hidden="true"></i>
  <span>Modo día</span>
</button>
  <script type="module" src="js/main.js"></script>
</body>
</html>