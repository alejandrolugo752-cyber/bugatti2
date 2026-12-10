<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "conexion.php";

$modelo = isset($_POST["modelo"]) ? trim($_POST["modelo"]) : "";
$motor = isset($_POST["motor"]) ? trim($_POST["motor"]) : "";
$categoria = isset($_POST["categoria"]) ? trim($_POST["categoria"]) : "";
$transmision = isset($_POST["transmision"]) ? trim($_POST["transmision"]) : "";
$color = isset($_POST["color"]) ? trim($_POST["color"]) : "";
$precio = isset($_POST["precio"]) ? filter_var($_POST["precio"], FILTER_VALIDATE_FLOAT) : false;
$extrasArr = isset($_POST["extras"]) && is_array($_POST["extras"]) ? $_POST["extras"] : array();
$extras = count($extrasArr) > 0 ? implode(", ", $extrasArr) : "Ninguno";

$errores = array();

if (empty($modelo)) { $errores[] = "El modelo es obligatorio."; }
if (empty($motor)) { $errores[] = "El motor es obligatorio."; }
if (empty($categoria)) { $errores[] = "La categoría es obligatoria."; }
if (empty($transmision)) { $errores[] = "La transmisión es obligatoria."; }
if (empty($color)) { $errores[] = "El color es obligatorio."; }
if ($precio === false || $precio <= 0) { $errores[] = "Ingresa un precio válido mayor a 0."; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de Registro - Bugatti</title>
    <style>
        body {
            background: #07090e;
            color: #f8fafc;
            font-family: Arial, sans-serif;
            padding: 35px;
            line-height: 1.6;
        }
        .caja {
            max-width: 650px;
            margin: 0 auto;
            background: #111623;
            border: 1px solid #0055ff;
            border-radius: 10px;
            padding: 25px;
        }
        .exito { color: #60a5fa; font-weight: bold; margin-bottom: 14px; }
        .error { color: #f87171; margin-bottom: 14px; }
        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 18px;
            background: #0055ff;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="caja">
<?php
if (empty($errores)) {
    try {
        $sql = "INSERT INTO modelos_bugatti (modelo, motor, categoria, transmision, color, extras, precio)
                VALUES (:modelo, :motor, :categoria, :transmision, :color, :extras, :precio)";
        $consulta = $conexion->prepare($sql);
        $resultado = $consulta->execute(array(
            ":modelo" => $modelo,
            ":motor" => $motor,
            ":categoria" => $categoria,
            ":transmision" => $transmision,
            ":color" => $color,
            ":extras" => $extras,
            ":precio" => $precio
        ));

        if ($resultado) {
            echo "<div class='exito'>REGISTRO GUARDADO CORRECTAMENTE EN BUGATTI</div>";
            echo "<p><strong>Modelo:</strong> " . htmlspecialchars($modelo, ENT_QUOTES, "UTF-8") . "</p>";
            echo "<p><strong>Motor:</strong> " . htmlspecialchars($motor, ENT_QUOTES, "UTF-8") . "</p>";
            echo "<p><strong>Categoría:</strong> " . htmlspecialchars($categoria, ENT_QUOTES, "UTF-8") . "</p>";
            echo "<p><strong>Transmisión:</strong> " . htmlspecialchars($transmision, ENT_QUOTES, "UTF-8") . "</p>";
            echo "<p><strong>Color:</strong> " . htmlspecialchars($color, ENT_QUOTES, "UTF-8") . "</p>";
            echo "<p><strong>Extras:</strong> " . htmlspecialchars($extras, ENT_QUOTES, "UTF-8") . "</p>";
            echo "<p><strong>Precio:</strong> $" . number_format($precio, 2) . " USD</p>";
        }
    } catch (PDOException $e) {
        echo "<div class='error'>Error al guardar: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8") . "</div>";
    }
} else {
    echo "<div class='error'>Corrige lo siguiente:</div><ul>";
    foreach ($errores as $err) {
        echo "<li>" . htmlspecialchars($err, ENT_QUOTES, "UTF-8") . "</li>";
    }
    echo "</ul>";
}
?>
    <a href="index.php" class="btn">Regresar al Panel Bugatti</a>
</div>
</body>
</html>