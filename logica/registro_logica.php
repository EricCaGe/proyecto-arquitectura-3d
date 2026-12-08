<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../vistas/registro.php');
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$correo = mb_strtolower(trim($_POST['correo'] ?? ''));
$contrasena = $_POST['contrasena'] ?? '';
$confirmar = $_POST['confirmar'] ?? '';
$errores = [];

if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 100) {
    $errores[] = 'Escribe tu nombre completo (entre 2 y 100 caracteres).';
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || mb_strlen($correo) > 150) {
    $errores[] = 'Escribe un correo electrónico válido.';
}

if (strlen($contrasena) < 8) {
    $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
} elseif (strlen($contrasena) > 72) {
    $errores[] = 'La contraseña no puede superar los 72 caracteres.';
}

if ($contrasena !== $confirmar) {
    $errores[] = 'Las contraseñas no coinciden.';
}

if (empty($errores)) {
    require_once __DIR__ . '/../conexion/conexion.php';
    $hash = password_hash($contrasena, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare(
            'INSERT INTO usuarios (nombre, correo, contrasena_hash)
             VALUES (:nombre, :correo, :hash)'
        );
        $stmt->execute([
            ':nombre' => $nombre,
            ':correo' => $correo,
            ':hash' => $hash,
        ]);
    } catch (PDOException $ex) {
        if (($ex->errorInfo[1] ?? 0) === 1062) {
            $errores[] = 'Ese correo ya está registrado. Inicia sesión o usa otro correo.';
        } else {
            error_log('Registro: ' . $ex->getMessage());
            $errores[] = 'No pudimos crear tu cuenta. Inténtalo de nuevo en unos minutos.';
        }
    }
}

if (!empty($errores)) {
    $_SESSION['registro_flash'] = [
        'errores' => $errores,
        'nombre' => $nombre,
        'correo' => $correo,
    ];
    header('Location: ../vistas/registro.php');
    exit;
}

header('Location: ../vistas/login.php');
exit;
