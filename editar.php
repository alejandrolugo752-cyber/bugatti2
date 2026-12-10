<?php
require_once "conexion.php";

$id = isset($_REQUEST["id"]) ? filter_var($_REQUEST["id"], FILTER_VALIDATE_INT) : false;
if ($id === false || $id <= 0) {
    exit("ID de registro no válido.");
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $modelo = isset($_POST["modelo"]) ? trim($_POST["modelo"]) : "";
    $motor = isset($_POST["motor"]) ? trim($_POST["motor"]) : "";
    $categoria = isset($_POST["categoria"]) ? trim($_POST["categoria"]) : "";
    $transmision = isset($_POST["transmision"]) ? trim($_POST["transmision"]) : "";
    $color = isset($_POST["color"]) ? trim($_POST["color"]) : "";
    $extras = isset($_POST["extras"]) ? trim($_POST["extras"]) : "Ninguno";
    $precio = isset($_POST["precio"]) ? filter_var($_POST["precio"], FILTER_VALIDATE_FLOAT) : 0;

    if ($modelo !== "" && $motor !== "" && $categoria !== "" && $transmision !== "" && $color !== "" && $precio > 0) {
        $sql = "UPDATE modelos_bugatti
                SET modelo = :modelo,
                    motor = :motor,
                    categoria = :categoria,
                    transmision = :transmision,
                    color = :color,
                    extras = :extras,
                    precio = :precio
                WHERE id = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->execute(array(
            ":modelo" => $modelo,
            ":motor" => $motor,
            ":categoria" => $categoria,
            ":transmision" => $transmision,
            ":color" => $color,
            ":extras" => $extras,
            ":precio" => $precio,
            ":id" => $id
        ));
        header("Location: index.php#inventario-seccion");
        exit;
    } else {
        $mensaje = "Completa todos los campos correctamente.";
    }
}

$stmt = $conexion->prepare("SELECT * FROM modelos_bugatti WHERE id = :id");
$stmt->execute(array(":id" => $id));
$auto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$auto) {
    exit("Registro no encontrado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Modelo Bugatti</title>
    <style>
        body { background: #07090e; color: #f8fafc; font-family: Arial, sans-serif; padding: 30px; }
        .caja { max-width: 620px; margin: 0 auto; background: #111623; border: 1px solid #0055ff; border-radius: 10px; padding: 24px; }
        h2 { color: #60a5fa; margin-bottom: 16px; }
        label { display: block; margin-top: 12px; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2b364d; background: #090d16; color: #fff; }
        .btn { margin-top: 18px; padding: 11px 18px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block; }
        .btn-save { background: #0055ff; color: #fff; }
        .btn-back { background: #1e293b; color: #fff; margin-left: 8px; }
    </style>
</head>
<body>
<div class="caja">
    <h2>Editar Modelo #<?php echo $auto["id"]; ?></h2>
    <?php if ($mensaje !== ""): ?>
        <p style="color: #f87171; margin-bottom: 10px;"><?php echo htmlspecialchars($mensaje, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>

    <form method="POST" action="editar.php?id=<?php echo $auto['id']; ?>">
        <label for="modelo">Modelo:</label>
        <input type="text" id="modelo" name="modelo" value="<?php echo htmlspecialchars($auto['modelo'], ENT_QUOTES, 'UTF-8'); ?>" required>

        <label for="motor">Motor:</label>
        <select id="motor" name="motor" required>
            <option value="W16 8.0L Quad-Turbo" <?php if ($auto["motor"] === "W16 8.0L Quad-Turbo") echo "selected"; ?>>W16 8.0L Quad-Turbo</option>
            <option value="V16 8.3L Híbrido" <?php if ($auto["motor"] === "V16 8.3L Híbrido") echo "selected"; ?>>V16 8.3L Híbrido</option>
            <option value="W16 8.0L Circuito" <?php if ($auto["motor"] === "W16 8.0L Circuito") echo "selected"; ?>>W16 8.0L Circuito</option>
        </select>

        <label for="categoria">Categoría:</label>
        <input type="text" id="categoria" name="categoria" value="<?php echo htmlspecialchars($auto['categoria'], ENT_QUOTES, 'UTF-8'); ?>" required>

        <label for="transmision">Transmisión:</label>
        <input type="text" id="transmision" name="transmision" value="<?php echo htmlspecialchars($auto['transmision'], ENT_QUOTES, 'UTF-8'); ?>" required>

        <label for="color">Color:</label>
        <input type="text" id="color" name="color" value="<?php echo htmlspecialchars($auto['color'], ENT_QUOTES, 'UTF-8'); ?>" required>

        <label for="extras">Extras:</label>
        <input type="text" id="extras" name="extras" value="<?php echo htmlspecialchars($auto['extras'], ENT_QUOTES, 'UTF-8'); ?>">

        <label for="precio">Precio (USD):</label>
        <input type="number" id="precio" name="precio" step="0.01" min="1000" value="<?php echo htmlspecialchars($auto['precio'], ENT_QUOTES, 'UTF-8'); ?>" required>

        <button type="submit" class="btn btn-save">Guardar Cambios</button>
        <a href="index.php#inventario-seccion" class="btn btn-back">Cancelar</a>
    </form>
</div>
</body>
</html>