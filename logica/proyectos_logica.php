<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header('Location: ../vistas/login.php');
    exit;
}

require_once __DIR__ . '/../conexion/conexion.php';

$idUsuario = (int) $_SESSION['id_usuario'];
$nombreUsuario = $_SESSION['nombre'] ?? 'Usuario';
$errorModal = '';
$nombreProyecto = '';
$proyectoCreado = isset($_GET['creado']);

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreProyecto = trim($_POST['nombre_proyecto'] ?? '');

    if (!hash_equals($csrf, $_POST['csrf'] ?? '')) {
        $errorModal = 'El formulario expiró. Recarga la página e inténtalo de nuevo.';
    } elseif (mb_strlen($nombreProyecto) < 1 || mb_strlen($nombreProyecto) > 120) {
        $errorModal = 'Escribe un nombre para el proyecto (máximo 120 caracteres).';
    } else {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO proyectos (id_usuario, nombre) VALUES (:id_usuario, :nombre)'
            );
            $stmt->execute([
                ':id_usuario' => $idUsuario,
                ':nombre' => $nombreProyecto,
            ]);

            header('Location: proyectos_logica.php?creado=1');
            exit;
        } catch (PDOException $ex) {
            error_log('Proyectos (insert): ' . $ex->getMessage());
            $errorModal = 'No pudimos crear el proyecto. Inténtalo de nuevo.';
        }
    }

    if ($errorModal !== '') {
        $_SESSION['proyectos_flash'] = [
            'error_modal' => $errorModal,
            'nombre_proyecto' => $nombreProyecto,
        ];
        header('Location: proyectos_logica.php');
        exit;
    }
}

$flash = $_SESSION['proyectos_flash'] ?? [];
unset($_SESSION['proyectos_flash']);
$errorModal = $flash['error_modal'] ?? '';
$nombreProyecto = $flash['nombre_proyecto'] ?? '';

$proyectos = [];
$errorCarga = '';

try {
    $stmt = $pdo->prepare(
        'SELECT * FROM proyectos WHERE id_usuario = :id ORDER BY fecha_creacion DESC'
    );
    $stmt->execute([':id' => $idUsuario]);
    $proyectos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    error_log('Proyectos (select): ' . $ex->getMessage());
    $errorCarga = 'No pudimos cargar tus proyectos. Recarga la página.';
}

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function formatear_fecha(string $fecha): string
{
    $meses = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    $timestamp = strtotime($fecha);

    return $timestamp
        ? date('j', $timestamp) . ' ' . $meses[(int) date('n', $timestamp) - 1] . ' ' . date('Y', $timestamp)
        : '';
}

require __DIR__ . '/../vistas/proyectos.php';
