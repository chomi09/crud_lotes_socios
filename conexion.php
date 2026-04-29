<?php
$host = "localhost";
$db   = "cooperativa_db";
$user = "root"; // Usuario por defecto en XAMPP
$pass = "";     // Contraseña vacía por defecto

try {
    // Usamos PDO por seguridad (evita inyecciones SQL)
    $conexion = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>