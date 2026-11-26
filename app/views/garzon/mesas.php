<?php
// app/views/garzon/mesas.php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../models/MesaModel.php';

verificarAcceso([2]); // Solo Garzón

// Instanciamos el modelo y obtenemos las mesas
$mesaModel = new MesaModel($pdo);
$mesas = $mesaModel->obtenerTodas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa de Mesas - GastroFlow</title>
    <style>
        :root {
            --bg-color: #f1faee;
            --libre: #2a9d8f;
            --ocupada: #e63946;
            --cuenta: #f4a261;
            --text-dark: #1d3557;
        }
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background-color: var(--bg-color);
            margin: 0;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: var(--text-dark);
            margin: 0;
        }
        .btn-logout {
            background-color: var(--text-dark);
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }
        /* CSS Grid Nativo (Requerimiento del proyecto) */
        .grid-mesas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
        }
        .mesa-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: transform 0.2s;
            text-decoration: none;
            color: var(--text-dark);
            display: block;
        }
        .mesa-card:hover {
            transform: translateY(-5px);
        }
        .mesa-numero {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .mesa-capacidad {
            font-size: 12px;
            color: #666;
            margin-bottom: 15px;
        }
        .mesa-estado {
            padding: 6px 12px;
            border-radius: 20px;
            color: white;
            font-size: 14px;
            font-weight: bold;
            display: inline-block;
        }
        /* Colores dinámicos según estado */
        .estado-Libre { background-color: var(--libre); }
        .estado-Ocupada { background-color: var(--ocupada); }
        .estado-Cuenta { background-color: var(--cuenta); }
    </style>
</head>
<body>

    <div class="header">
        <h1>Salón principal</h1>
        <div>
            <span style="margin-right: 15px; font-weight: bold; color: var(--text-dark);">
                Garzón: <?php echo htmlspecialchars($_SESSION['nombre']); ?>
            </span>
            <a href="../../controllers/LogoutController.php" class="btn-logout">Salir</a>
        </div>
    </div>

    <div class="grid-mesas">
        <?php foreach ($mesas as $mesa): ?>
            <!-- Al hacer clic, enviará el ID de la mesa a la futura pantalla de comanda -->
            <a href="comanda.php?id_mesa=<?php echo $mesa['id_mesa']; ?>" class="mesa-card">
                <div class="mesa-numero">Mesa <?php echo htmlspecialchars($mesa['numero_mesa']); ?></div>
                <div class="mesa-capacidad">👤 <?php echo htmlspecialchars($mesa['capacidad']); ?> pax</div>
                <div class="mesa-estado estado-<?php echo htmlspecialchars($mesa['estado']); ?>">
                    <?php echo htmlspecialchars($mesa['estado']); ?>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

</body>
</html>