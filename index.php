<?php
require_once "conexion.php";

$buscar = isset($_GET["buscar"]) ? trim($_GET["buscar"]) : "";
$estadoBD = "Conectado a MySQL (" . htmlspecialchars($baseDatos, ENT_QUOTES, "UTF-8") . ")";

try {
    if ($buscar !== "") {
        $stmt = $conexion->prepare(
            "SELECT id, modelo, motor, categoria, transmision, color, extras, precio
             FROM modelos_bugatti
             WHERE modelo LIKE :buscar OR motor LIKE :buscar OR categoria LIKE :buscar OR color LIKE :buscar
             ORDER BY id ASC"
        );
        $stmt->execute(array(":buscar" => "%" . $buscar . "%"));
    } else {
        $stmt = $conexion->query(
            "SELECT id, modelo, motor, categoria, transmision, color, extras, precio
             FROM modelos_bugatti
             ORDER BY id ASC"
        );
    }
    $autos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $autos = array();
    $estadoBD = "Error en consulta: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BUGATTI | Atelier y Gestión de Modelos</title>
    <style>
        :root {
            --bg-main: #07090e;
            --bg-card: #111623;
            --bg-panel: #0d111a;
            --blue: #0055ff;
            --blue-light: #60a5fa;
            --text: #f8fafc;
            --muted: #94a3b8;
            --border: rgba(255, 255, 255, 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }

        body {
            background-color: var(--bg-main);
            background-image: radial-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 0);
            background-size: 24px 24px;
            color: var(--text);
            padding-bottom: 55px;
        }

        .contenedor {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 18px;
        }

        /* MENÚ SUPERIOR */
        header.menu-principal {
            background: rgba(13, 17, 26, 0.95);
            border-bottom: 1px solid var(--border);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .marca {
            font-size: 1.35rem;
            font-weight: bold;
            letter-spacing: 3px;
            color: #fff;
            text-decoration: none;
        }

        .marca {
  display: inline-flex;       
  align-items: center;        
  gap: 10px;                  
}

        .marca span { color: var(--blue); }

        nav a {
            color: var(--muted);
            text-decoration: none;
            margin-left: 18px;
            font-size: 0.9rem;
            font-weight: bold;
        }

        nav a:hover { color: var(--blue-light); }

        /* BARRA DE HERRAMIENTAS */
        .barra-herramientas {
            background: var(--bg-panel);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px 16px;
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .herramientas-izq {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .btn-tool {
            background: #172033;
            color: #fff;
            border: 1px solid rgba(0, 85, 255, 0.45);
            padding: 8px 13px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.85rem;
            text-decoration: none;
        }

        .btn-tool:hover { background: var(--blue); }

        /* HERO VISUAL */
        .hero {
            background: linear-gradient(135deg, #0b1324, #11192e);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 28px;
            margin-top: 18px;
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 24px;
            align-items: center;
        }

        .hero-foto {
            width: 100%;
            max-width: 360px;
            height: 190px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            display: block;
            margin: 0 auto;
        }

        .hero h1 { font-size: 2rem; margin-bottom: 10px; }
        .hero h1 span { color: var(--blue); }
        .hero p { color: var(--muted); font-size: 0.95rem; margin-bottom: 14px; }

        /* CATÁLOGO DE MODELOS (TARJETAS) */
        .models-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 22px;
        }

        .car-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 22px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.3s ease, border-color 0.3s ease;
        }

        .car-card:hover {
            transform: translateY(-5px);
            border-color: var(--blue);
        }

        .car-badge {
            display: inline-block;
            align-self: flex-start;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 4px;
            background: rgba(0, 85, 255, 0.18);
            color: var(--blue-light);
            margin-bottom: 12px;
        }

        .badge-new {
            background: rgba(56, 189, 248, 0.18);
            color: #7dd3fc;
        }

        .badge-track {
            background: rgba(239, 68, 68, 0.18);
            color: #fca5a5;
        }

        .car-art svg {
            width: 100%;
            height: 125px;
        }

        .car-body h3 {
            font-size: 1.08rem;
            margin: 10px 0 8px;
            color: #fff;
        }

        .car-tagline {
            color: var(--muted);
            font-size: 0.85rem;
            min-height: 42px;
            margin-bottom: 16px;
        }

        .car-specs-mini {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            background: rgba(0, 0, 0, 0.35);
            padding: 10px 6px;
            border-radius: 6px;
            text-align: center;
            margin-bottom: 16px;
        }

        .car-specs-mini span {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: #fff;
        }

        .car-specs-mini small {
            font-size: 0.7rem;
            color: var(--muted);
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 0.82rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #fff;
        }

        .btn-outline:hover {
            border-color: var(--blue);
            background: rgba(0, 85, 255, 0.18);
        }

        .full-width {
            width: 100%;
            text-align: center;
        }

        /* TARJETAS Y FORMULARIO */
        .seccion {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px;
            margin-top: 22px;
        }

        .seccion h2 {
            color: var(--blue-light);
            margin-bottom: 16px;
            font-size: 1.25rem;
        }

        .grid-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        label.campo-titulo {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            font-size: 0.9rem;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #2b364d;
            background: #090d16;
            color: #fff;
            font-size: 0.92rem;
        }

        select[size] {
            height: 82px;
        }

        .grupo-opciones {
            background: #090d16;
            border: 1px solid #2b364d;
            border-radius: 6px;
            padding: 10px 12px;
        }

        .grupo-opciones label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-right: 16px;
            margin-bottom: 6px;
            font-size: 0.9rem;
            cursor: pointer;
        }

        .acciones-form {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-primario {
            background: var(--blue);
            color: #fff;
            border: none;
            padding: 11px 20px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-primario:hover { background: #0042c7; }

        .btn-secundario {
            background: #1e293b;
            color: #fff;
            border: 1px solid #334155;
            padding: 11px 18px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
        }

        /* BUSCADOR Y TABLA */
        .barra-busqueda {
            display: flex;
            gap: 10px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .barra-busqueda input {
            flex: 1;
            min-width: 220px;
        }

        .tabla-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th, td {
            border: 1px solid var(--border);
            padding: 10px 12px;
            text-align: left;
            font-size: 0.88rem;
        }

        th {
            background: #0038a8;
            color: #fff;
        }

        tr:nth-child(even) { background: rgba(255, 255, 255, 0.02); }

        .btn-editar {
            background: #0284c7;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.8rem;
            margin-right: 4px;
            display: inline-block;
        }

        .btn-eliminar {
            background: #dc2626;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.8rem;
            display: inline-block;
        }

        /* BARRA DE ESTADO */
        .barra-estado {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #05070c;
            border-top: 1px solid var(--blue);
            padding: 8px 20px;
            font-size: 0.82rem;
            color: var(--blue-light);
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            z-index: 99;
        }
        .car-foto {
    width: 100%;
    height: 135px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.12);
    display: block;
}

.logo-foto {
    width: 45%;
    height: 35px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid rgba(255, 255, 255, 0.12);
    display: block;
}

        @media (max-width: 800px) {
            .hero, .grid-form { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- MENÚ PRINCIPAL -->
    <header class="menu-principal">
        <div class="contenedor nav-wrap">
            <a href="index.php" class="marca">BUGATTI <img src="images.jpg" alt="Bugatti Bolide" class="logo-foto">
            <nav>
                <a href="#inicio">Inicio</a>
                <a href="#formulario-seccion">Registrar</a>
                <a href="#inventario-seccion">Inventario (CRUD)</a>
            </nav>
        </div>
    </header>

    <div class="contenedor" id="inicio">
      

        <!-- HERO CON FOTO DEL CARRO -->
        <section class="hero">
            <div>
                <h1>INGENIERÍA &amp; <span>VELOCIDAD</span></h1>
                <p>
                    Donde la alta relojería mecánica se encuentra con la aerodinámica extrema. Descubre la cúspide de la ingeniería automotriz francesa.
                </p>
                <p style="font-size: 0.85rem; color: var(--blue-light);">
                    Chiron Super Sport • Tourbillon • Bolide • Veyron 16.4
                </p>
            </div>
            <div>
                <img src="bugattiss.jpg" alt="Bugatti" class="hero-foto">
            </div>
        </section>

        <!-- TARJETAS DE MODELOS -->
        <div class="models-grid" id="modelsGrid">
            <!-- Card 1: Chiron Super Sport -->
<article class="car-card" data-category="w16">
    <div class="car-badge">ERA W16</div>
    <div class="car-art">
        <img src="bugatti1.jpg" alt="Chiron Super Sport" class="car-foto">
    </div>
    <div class="car-body">
        <h3>CHIRON SUPER SPORT</h3>
        <p class="car-tagline">La máxima expresión de velocidad y gran turismo.</p>
        <div class="car-specs-mini">
            <div><span>1,600 HP</span><small>Potencia</small></div>
            <div><span>440 km/h</span><small>Vel. Máx</small></div>
            <div><span>2.4 s</span><small>0-100 km/h</small></div>
        
</article>

<!-- Card 2: Tourbillon -->
<article class="car-card" data-category="v16">
    <div class="car-badge badge-new">ERA V16 HÍBRIDA</div>
    <div class="car-art">
        <img src="bugatti2.jpg" alt="Bugatti Tourbillon" class="car-foto">
    </div>
    <div class="car-body">
        <h3>BUGATTI TOURBILLON</h3>
        <p class="car-tagline">V16 atmosférico de 9,000 RPM asistido por tres motores eléctricos.</p>
        <div class="car-specs-mini">
            <div><span>1,800 HP</span><small>Potencia</small></div>
            <div><span>445 km/h</span><small>Vel. Máx</small></div>
            <div><span>2.0 s</span><small>0-100 km/h</small></div>
        
</article>

<!-- Card 3: Bolide -->
<article class="car-card" data-category="track">
    <div class="car-badge badge-track">SOLO CIRCUITO</div>
    <div class="car-art">
        <img src="bolide.jpg" alt="Bugatti Bolide" class="car-foto">
    </div>
    <div class="car-body">
        <h3>BUGATTI BOLIDE</h3>
        <p class="car-tagline">Relación peso-potencia extrema de 0.67 kg por caballo.</p>
        <div class="car-specs-mini">
            <div><span>1,600 HP</span><small>Potencia</small></div>
            <div><span>380 km/h</span><small>Vel. Máx</small></div>
            <div><span>2.17 s</span><small>0-100 km/h</small></div>
       
</article>
        </div>

        <!-- FORMULARIO (INSERT) -->
        <section class="seccion" id="formulario-seccion">
            <h2>Registrar Nuevo Modelo Bugatti</h2>

            <form action="guardar.php" method="POST" id="formularioBugatti">
                <div class="grid-form">
                    <div>
                        <label class="campo-titulo" for="modelo">Modelo del auto:</label>
                        <input type="text" id="modelo" name="modelo" maxlength="100" placeholder="Ej. Bugatti Tourbillon" required>
                    </div>

                    <div>
                        <label class="campo-titulo" for="motor">Motorización:</label>
                        <select id="motor" name="motor" required>
                            <option value="">-- Selecciona un motor --</option>
                            <option value="4 cilindros en línea 1.5L Atmosférico">4 cilindros en línea 1.5L Atmosférico</option>
                            <option value="8 cilindros en línea 3.3L Supercargado">8 cilindros en línea 3.3L Supercargado</option>
                            <option value="V12 3.5L Quad_Trubo">V12 3.5L Quad_Trubo</option>
                            <option value="W16 8.0L Quad-Turbo">W16 8.0L Quad-Turbo</option>
                            <option value="W16 8.0L Circuito">W16 8.0L Circuito</option>
                            <option value="V16 8.3L Híbrido">V16 8.3L Híbrido</option>
                        </select>
                    </div>

                    <div>
                        <label class="campo-titulo" for="categoria">Categoría:</label>
                        <select id="categoria" name="categoria" size="3" required>
                            <option value="Hiperdeportivo">Hiperdeportivo</option>
                            <option value="Gran Turismo">Gran Turismo</option>
                            <option value="Edición Circuito">Edición Circuito</option>
                            <option value="Clasico/Histórico">Clasico/Histórico</option>
                            <option value="Competición/Carreras">Competición/Carreras</option>
                            <option value="Deportivo/Supercar">Deportivo/Supercar</option>
                            <option value="Prototipo/Concept">Prototipo/Concept</option>
                        </select>
                    </div>

                    <div>
                        <label class="campo-titulo">Transmisión:</label>
                        <div class="grupo-opciones">
                            <label>
                                <input type="radio" name="transmision" value="Automática DSG 7 vel." checked>
                                Automática DSG 7 vel.
                            </label>
                            <label>
                                <input type="radio" name="transmision" value="Híbrida Directa 8 vel.">
                                Híbrida Directa 8 vel.
                            </label>
                            <label>
                                <input type="radio" name="transmision" value="Manual de 4 velocidades.">
                                Manual de 4 velocidades.
                            </label>
                            <label>
                                <input type="radio" name="transmision" value="Manual de 6 velocidades.">
                                Manual de 6 velocidades.
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="campo-titulo" for="color">Color de carrocería:</label>
                        <input type="text" id="color" name="color" maxlength="50" placeholder="Ej. Azul Francia / Carbono" required>
                    </div>

                    <div>
                        <label class="campo-titulo" for="precio">Precio estimado (USD):</label>
                        <input type="number" id="precio" name="precio" step="0.01" min="1000" placeholder="Ej. 3900000" required>
                    </div>
                </div>

                <div style="margin-top: 16px;">
                    <label class="campo-titulo">Equipamiento extra:</label>
                    <div class="grupo-opciones">
                        <label><input type="checkbox" name="extras[]" value="Fibra de Carbono Expuesta"> Fibra de Carbono Expuesta</label>
                        <label><input type="checkbox" name="extras[]" value="Rines Forjados"> Rines Forjados</label>
                        <label><input type="checkbox" name="extras[]" value="Paquete Sur Mesure"> Paquete Sur Mesure</label>
                        <label><input type="checkbox" name="extras[]" value="Techo Panorámico Sky View"> Techo Panorámico Sky View</label>
                        <label><input type="checkbox" name="extras[]" value="Frenos Carbonocerámicos"> Frenos Carbonocerámicos</label>
                        <label><input type="checkbox" name="extras[]" value="Escape Deportivo de Titanio"> Escape Deportivo de Titanio</label>
                        <label><input type="checkbox" name="extras[]" value="Interior de Cuero y Alcántara"> Interior de Cuero y Alcántara</label>
                        <label><input type="checkbox" name="extras[]" value="Aleron Trasero Activo/Aerodinámico"> Aleron Trasero Activo/Aerodinámico</label>
                        <label><input type="checkbox" name="extras[]" value="Sistema de Sonido Accuton de Alta Fidelidad"> Sistema de Sonido Accuton de Alta Fidelidad</label>
                        <label><input type="checkbox" name="extras[]" value="Pintura Bitono Personalizada"> Pintura Bitono Personalizada</label>
                    </div>
                </div>

                <div class="acciones-form">
                    <button type="submit" class="btn-primario">Guardar en Base de Datos</button>
                    <button type="reset" class="btn-secundario">Limpiar Campos</button>
                </div>
            </form>
        </section>

        <!-- BÚSQUEDA (SELECT) Y TABLA (UPDATE / DELETE) -->
        <section class="seccion" id="inventario-seccion">
            <h2>Inventario de Modelos Registrados</h2>

            <form action="index.php#inventario-seccion" method="GET" class="barra-busqueda">
                <input type="text" name="buscar" value="<?php echo htmlspecialchars($buscar, ENT_QUOTES, 'UTF-8'); ?>"
                       placeholder="Buscar por modelo, motor, categoría o color...">
                <button type="submit" class="btn-primario">Buscar</button>
                <?php if ($buscar !== ""): ?>
                    <a href="index.php#inventario-seccion" class="btn-secundario">Ver Todos</a>
                <?php endif; ?>
            </form>

            <div class="tabla-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Modelo</th>
                            <th>Motor</th>
                            <th>Categoría</th>
                            <th>Transmisión</th>
                            <th>Color</th>
                            <th>Extras</th>
                            <th>Precio (USD)</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($autos) > 0): ?>
                            <?php foreach ($autos as $fila): ?>
                                <tr>
                                    <td><?php echo $fila["id"]; ?></td>
                                    <td><?php echo htmlspecialchars($fila["modelo"], ENT_QUOTES, "UTF-8"); ?></td>
                                    <td><?php echo htmlspecialchars($fila["motor"], ENT_QUOTES, "UTF-8"); ?></td>
                                    <td><?php echo htmlspecialchars($fila["categoria"], ENT_QUOTES, "UTF-8"); ?></td>
                                    <td><?php echo htmlspecialchars($fila["transmision"], ENT_QUOTES, "UTF-8"); ?></td>
                                    <td><?php echo htmlspecialchars($fila["color"], ENT_QUOTES, "UTF-8"); ?></td>
                                    <td><?php echo htmlspecialchars($fila["extras"], ENT_QUOTES, "UTF-8"); ?></td>
                                    <td>$<?php echo number_format((float)$fila["precio"], 2); ?></td>
                                    <td>
                                        <a href="editar.php?id=<?php echo $fila['id']; ?>" class="btn-editar">Editar</a>
                                        <a href="eliminar.php?id=<?php echo $fila['id']; ?>"
                                           class="btn-eliminar"
                                           onclick="return confirmarEliminacion('<?php echo htmlspecialchars($fila['modelo'], ENT_QUOTES, 'UTF-8'); ?>');">
                                            Eliminar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" style="text-align: center; color: var(--muted);">
                                    No hay registros que coincidan con la búsqueda.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- BARRA DE ESTADO -->
    <div class="barra-estado">
       
        <span>Registros mostrados: <?php echo count($autos); ?></span>
         <span>Alumno: Alejandro Lugo Reyna 507</span>
    </div>

    <script>
        function confirmarEliminacion(modelo) {
            return confirm("¿Seguro que deseas eliminar el modelo '" + modelo + "'?");
        }
    </script>
</body>
</html>
