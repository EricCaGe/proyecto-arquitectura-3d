<?php
session_start();

if (isset($_SESSION['id_usuario'])) {
    header('Location: proyectos_logica.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../vistas/login.php');
    exit;
}

$correo = mb_strtolower(trim($_POST['correo'] ?? ''));
$contrasena = $_POST['contrasena'] ?? '';
$errores = [];

if ($correo === '' || $contrasena === '') {
    $errores[] = 'Escribe tu correo y tu contraseña.';
} else {
    require_once __DIR__ . '/../conexion/conexion.php';

    try {
        $stmt = $pdo->prepare(
            'SELECT id_usuario, nombre, contrasena_hash, activo
             FROM usuarios
             WHERE correo = :correo
             LIMIT 1'
        );
        $stmt->execute([':correo' => $correo]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        $hashAComparar = $usuario['contrasena_hash']
            ?? '$2y$10$un4cdYzko7bB9trGlO7h6eXChZQ/M.j8XAlb9HT.GRYqLxW4sx7uu';
        $contrasenaCorrecta = password_verify($contrasena, $hashAComparar);

        if ($usuario && $contrasenaCorrecta && (int) $usuario['activo'] === 1) {
            session_regenerate_id(true);
            $_SESSION['id_usuario'] = (int) $usuario['id_usuario'];
            $_SESSION['nombre'] = $usuario['nombre'];

            try {
                $pdo->prepare('UPDATE usuarios SET ultimo_acceso = NOW() WHERE id_usuario = :id')
                    ->execute([':id' => $usuario['id_usuario']]);
            } catch (PDOException $ex) {
                error_log('Login (ultimo_acceso): ' . $ex->getMessage());
            }

            header('Location: proyectos_logica.php');
            exit;
        }

        $errores[] = 'Correo o contraseña incorrectos.';
    } catch (PDOException $ex) {
        error_log('Login: ' . $ex->getMessage());
        $errores[] = 'No pudimos iniciar tu sesión. Inténtalo de nuevo en unos minutos.';
    }
}

$_SESSION['login_flash'] = [
    'errores' => $errores,
    'correo' => $correo,
];
header('Location: ../vistas/login.php');
exit;
