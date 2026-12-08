<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#080C12">
  <title>Mis proyectos · Arquitectura</title>

  <!-- Tipografía: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

  <!-- Iconos: Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <link rel="stylesheet" href="../styles/proyectos.css">
  <link rel="stylesheet" href="../styles/header.css">
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>

  <main class="contenedor">

    <!-- Avisos -->
    <?php if ($proyectoCreado): ?>
      <p class="aviso aviso--ok" role="status">
        <i class="fa-solid fa-circle-check" aria-hidden="true"></i> Proyecto creado.
      </p>
    <?php endif; ?>

    <?php if ($errorCarga !== ''): ?>
      <p class="aviso aviso--error" role="alert"><?= e($errorCarga) ?></p>
    <?php endif; ?>

    <!-- ============ BARRA DE HERRAMIENTAS ============ -->
    <section class="herramientas" aria-labelledby="titulo-proyectos">
      <h1 id="titulo-proyectos" class="herramientas__titulo">Tus diseños</h1>

      <div class="herramientas__controles">

        <!-- Filtros (funcionan en el navegador con js/proyectos.js) -->
        <div class="filtros" role="group" aria-label="Filtrar por tipo">
          <button class="filtro" type="button" data-filtro="todos" aria-pressed="true">Todos</button>
          <button class="filtro" type="button" data-filtro="3d" aria-pressed="false">3D</button>
          <button class="filtro" type="button" data-filtro="2d" aria-pressed="false">2D</button>
        </div>

        <!-- Búsqueda -->
        <div class="buscador">
          <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
          <input type="search" id="buscador" placeholder="Buscar proyecto" aria-label="Buscar proyecto" autocomplete="off">
        </div>

        <button class="btn btn--primario" type="button" data-abrir-modal>
          <i class="fa-solid fa-plus" aria-hidden="true"></i>
          Nuevo proyecto
        </button>
      </div>
    </section>

    <!-- ============ GRID DE PROYECTOS ============ -->
    <?php if (empty($proyectos)): ?>

      <!-- Estado vacío -->
      <section class="vacio">
        <i class="fa-solid fa-cube vacio__icono" aria-hidden="true"></i>
        <p class="vacio__titulo">Aún no tienes proyectos. ¡Crea el primero!</p>
        <p class="vacio__texto">Tus diseños aparecerán aquí.</p>
        <button class="btn btn--primario" type="button" data-abrir-modal>
          <i class="fa-solid fa-plus" aria-hidden="true"></i>
          Nuevo proyecto
        </button>
      </section>

    <?php else: ?>

      <section class="grid" aria-label="Lista de proyectos">
        <?php foreach ($proyectos as $p): ?>
          <?php
            // Si la tabla aún no tiene la columna "tipo", se asume 3D
            $tipo = strtolower($p['tipo'] ?? '3d');
            $tipo = in_array($tipo, ['2d', '3d'], true) ? $tipo : '3d';
          ?>
          <article class="proyecto"
                   style="cursor:pointer"
                   onclick="window.location.href='../vistas/editor.php?id=<?= (int) $p['id_proyecto'] ?>'"
                   data-tipo="<?= e($tipo) ?>"
                   data-nombre="<?= e(mb_strtolower($p['nombre'])) ?>">

            <!-- Miniatura (usa la columna "miniatura" si existe; si no, un marcador) -->
            <a class="proyecto__miniatura" href="../vistas/editor.php?id=<?= (int) $p['id_proyecto'] ?>" tabindex="-1" aria-hidden="true">
              <?php if (!empty($p['miniatura'])): ?>
                <img src="../<?= e($p['miniatura']) ?>" alt="" loading="lazy">
              <?php else: ?>
                <i class="fa-solid fa-cube" aria-hidden="true"></i>
              <?php endif; ?>
            </a>

            <div class="proyecto__cuerpo">
              <h2 class="proyecto__nombre">
                <!-- editor.php: pantalla del editor 3D (aún por crear) -->
                <a href="../vistas/editor.php?id=<?= (int) $p['id_proyecto'] ?>"><?= e($p['nombre']) ?></a>
              </h2>

              <p class="proyecto__meta">
                <span><i class="fa-regular fa-calendar" aria-hidden="true"></i> <?= e(formatear_fecha($p['fecha_creacion'])) ?></span>
                <span class="etiqueta"><i class="fa-solid fa-lock" aria-hidden="true"></i> Privado</span>
              </p>
            </div>

            <div class="proyecto__acciones">
              <button type="button" class="icono" onclick="event.stopPropagation();" aria-label="Configuración de <?= e($p['nombre']) ?>" title="Configuración">
                <i class="fa-solid fa-gear" aria-hidden="true"></i>
              </button>
              <button type="button" class="icono" onclick="event.stopPropagation();" aria-label="Marcar <?= e($p['nombre']) ?> como favorito" title="Favorito">
                <i class="fa-regular fa-heart" aria-hidden="true"></i>
              </button>
              <button type="button" class="icono" onclick="event.stopPropagation();" aria-label="Compartir <?= e($p['nombre']) ?>" title="Compartir">
                <i class="fa-solid fa-share-nodes" aria-hidden="true"></i>
              </button>
            </div>
          </article>
        <?php endforeach; ?>
      </section>

      <!-- Lo muestra el JS cuando filtros o búsqueda no devuelven nada -->
      <p class="sin-resultados" id="sin-resultados" hidden>No hay proyectos que coincidan con tu búsqueda.</p>

    <?php endif; ?>

  </main>

  <!-- ============ MODAL: NUEVO PROYECTO ============ -->
  <dialog id="modal-nuevo" class="modal" aria-labelledby="modal-titulo"
          <?= $errorModal !== '' ? 'data-abrir="1"' : '' ?>>
    <div class="modal__contenido">
      <h2 id="modal-titulo" class="modal__titulo">Nuevo proyecto</h2>
      <p class="modal__texto">Ponle un nombre a tu diseño. Podrás cambiarlo después.</p>

      <?php if ($errorModal !== ''): ?>
        <p class="aviso aviso--error" role="alert"><?= e($errorModal) ?></p>
      <?php endif; ?>

      <!-- El controlador valida y guarda el proyecto -->
      <form class="formulario" action="../logica/proyectos_logica.php" method="post">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

        <div class="campo">
          <label for="nombre_proyecto">Nombre del proyecto</label>
          <input type="text" id="nombre_proyecto" name="nombre_proyecto" value="<?= e($nombreProyecto) ?>" maxlength="120" required autofocus>
        </div>

        <div class="modal__botones">
          <button class="btn btn--fantasma" type="button" data-cerrar-modal>Cancelar</button>
          <button class="btn btn--primario" type="submit">Crear proyecto</button>
        </div>
      </form>
    </div>
  </dialog>

  <script src="../js/proyectos.js" defer></script>
</body>
</html>
