<?php
// ==========================================
// CONEXIÓN A LA BASE DE DATOS - ARQUITECTURA
// ==========================================

$host = "localhost";
$dbname = "arquitectura"; // El nombre exacto que creaste en phpMyAdmin
$username = "root";       // Usuario por defecto de XAMPP
$password = "";           // Contraseña por defecto de XAMPP (vacía)

try {
    // Creamos la conexión usando PDO (es más seguro y moderno que mysqli)
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Configuramos PDO para que lance excepciones si hay errores (útil para depurar)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Configuramos para que los datos se devuelvan como arreglos asociativos
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Si quieres probar que funciona, descomenta la siguiente línea y recarga la página:
    // echo "¡Conexión exitosa a la base de datos arquitectura!";

} catch (PDOException $e) {
    // Si hay un error, detenemos todo y mostramos el mensaje
    die("Error de conexión: " . $e->getMessage());
}
?>