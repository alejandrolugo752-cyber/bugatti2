<?php
require_once "conexion.php";

$id = isset($_GET["id"]) ? filter_var($_GET["id"], FILTER_VALIDATE_INT) : false;

if ($id === false || $id <= 0) {
    exit("ID no válido para eliminar.");
}

try {
    $stmt = $conexion->prepare("DELETE FROM modelos_bugatti WHERE id = :id");
    $stmt->execute(array(":id" => $id));
    header("Location: index.php#inventario-seccion");
    exit;
} catch (PDOException $e) {
    exit("Error al eliminar el registro: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8"));
}