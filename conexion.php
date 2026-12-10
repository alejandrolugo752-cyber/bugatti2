<?php
$servidor = "localhost";
$baseDatos = "BugattiAlejandroLugo507"; 
$usuario = "root";
$contrasena = "";

try {
    $conexion = new PDO(
        "mysql:host=$servidor;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $contrasena
    );

    $conexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );
} catch (PDOException $error) {
    error_log($error->getMessage());
    exit("No se pudo conectar con la base de datos.");
}
?>