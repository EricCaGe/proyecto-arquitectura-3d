<?php
session_start();
require_once '../conexion/conexion.php';

// 1. Validar sesión
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

// 2. Capturar el ID del proyecto por URL
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: proyectos.php');
    exit;
}

$id_proyecto = (int) $_GET['id'];
$id_usuario  = (int) $_SESSION['id_usuario'];

// 3. Obtener el proyecto y comprobar que pertenece al usuario logueado
$stmt = $pdo->prepare(
    'SELECT id_proyecto, nombre
       FROM proyectos
      WHERE id_proyecto = :id_proyecto
        AND id_usuario  = :id_usuario
      LIMIT 1'
);
$stmt->execute([
    ':id_proyecto' => $id_proyecto,
    ':id_usuario'  => $id_usuario,
]);
$proyecto = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no existe o no es del usuario, regresar al panel
if (!$proyecto) {
    header('Location: proyectos.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editor 3D - <?= htmlspecialchars($proyecto['nombre']) ?> | Arquitectura</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../styles/index.css">
    <link rel="stylesheet" href="../styles/editor.css">
    <link rel="stylesheet" href="../styles/header.css">
    <script type="importmap">
        {
            "imports": {
                "three": "https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js"
            }
        }
    </script>
</head>
<body class="pagina-editor">

    <?php include __DIR__ . '/header.php'; ?>

    <main class="editor-app">

        <!-- Panel izquierdo: herramientas -->
        <aside class="panel-herramientas" aria-label="Herramientas">
            <button type="button" class="btn-herramienta activa" data-herramienta="seleccionar" title="Seleccionar">
                <i class="fa-solid fa-arrow-pointer"></i>
                <span>Seleccionar</span>
            </button>
            <button type="button" class="btn-herramienta" data-herramienta="terreno" title="Terreno">
                <i class="fa-solid fa-mountain-sun"></i>
                <span>Terreno</span>
            </button>
            <button type="button" class="btn-herramienta" data-herramienta="cimentacion" title="Cimentación">
                <i class="fa-solid fa-layer-group"></i>
                <span>Cimentación</span>
            </button>
            <button type="button" class="btn-herramienta" data-herramienta="muros" title="Muros">
                <i class="fa-solid fa-border-all"></i>
                <span>Muros</span>
            </button>
            <button type="button" class="btn-herramienta" data-herramienta="capas"
                    aria-controls="panel-capas" aria-expanded="false" title="Capas">
                <i class="fa-solid fa-layer-group"></i>
                <span>Capas</span>
            </button>
            <button type="button" class="btn-herramienta" data-herramienta="calculadora" title="Calculadora">
                <i class="fa-solid fa-calculator"></i>
                <span>Calculadora</span>
            </button>
        </aside>

        <aside class="panel-capas" id="panel-capas" aria-label="Gestor de Capas">
            <div class="panel-capas__cabecera">
                <h2 class="panel-capas__titulo">Gestor de Capas</h2>
                <button type="button" class="panel-capas__cerrar" data-cerrar-capas aria-label="Cerrar gestor de capas">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>
            <button type="button" class="panel-capas__nueva">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                Nueva Capa
            </button>
            <ul class="lista-capas" aria-label="Capas del proyecto">
                <li class="lista-capas__vacia">Todavía no hay capas.</li>
            </ul>
        </aside>

        <!-- Área central: renderizado 3D -->
        <section class="area-central">
            <div id="lienzo-editor" data-id-proyecto="<?= $id_proyecto ?>"></div>
        </section>

        <!-- Panel derecho: propiedades -->
        <aside class="panel-propiedades" id="panel-propiedades" aria-label="Propiedades">
            <h2 class="panel-titulo">Propiedades</h2>
            <div id="contenido-propiedades" aria-live="polite"></div>
        </aside>

    </main>

    <script type="module" src="../3d/main.js"></script>
    <script type="module" src="../3d/ui.js"></script>
</body>
</html>
