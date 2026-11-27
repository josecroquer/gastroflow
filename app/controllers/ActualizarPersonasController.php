<?php
// app/views/garzon/mesas.php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../models/MesaModel.php';

verificarAcceso([2]); // Solo Garzón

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
        .header h1 { color: var(--text-dark); margin: 0; }
        .btn-logout {
            background-color: var(--text-dark);
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }
        .grid-mesas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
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
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
        }
        .mesa-card:hover { transform: translateY(-5px); }
        .mesa-numero { font-size: 24px; font-weight: bold; margin-bottom: 8px; }
        .mesa-capacidad { font-size: 13px; color: #555; margin-bottom: 12px; }
        .mesa-estado {
            padding: 6px 12px;
            border-radius: 20px;
            color: white;
            font-size: 14px;
            font-weight: bold;
            display: inline-block;
        }
        .estado-Libre { background-color: var(--libre); }
        .estado-Ocupada { background-color: var(--ocupada); }
        .estado-Cuenta { background-color: var(--cuenta); }
        .btn-pax {
            margin-top: 10px;
            background: #e9ecef;
            color: var(--text-dark);
            border: none;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-pax:hover { background: #dee2e6; }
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
        <?php foreach ($mesas as $mesa): 
            $actuales = intval($mesa['personas_actuales'] ?? 0);
            $capacidad = intval($mesa['capacidad']);
        ?>
            <div class="mesa-card" onclick="abrirMesa(<?php echo $mesa['id_mesa']; ?>, <?php echo $mesa['numero_mesa']; ?>, '<?php echo $mesa['estado']; ?>', <?php echo $actuales; ?>, <?php echo $capacidad; ?>)">
                <div class="mesa-numero">Mesa <?php echo htmlspecialchars($mesa['numero_mesa']); ?></div>
                
                <div class="mesa-capacidad">
                    <?php if ($actuales > 0): ?>
                        <strong>👤 <?php echo $actuales; ?></strong> / <?php echo $capacidad; ?> pax
                    <?php else: ?>
                        👤 Capacidad: <?php echo $capacidad; ?> pax
                    <?php endif; ?>
                </div>

                <div class="mesa-estado estado-<?php echo htmlspecialchars($mesa['estado']); ?>">
                    <?php echo htmlspecialchars($mesa['estado']); ?>
                </div>

                <?php if ($actuales > 0): ?>
                    <button class="btn-pax" onclick="event.stopPropagation(); editarPersonas(<?php echo $mesa['id_mesa']; ?>, <?php echo $mesa['numero_mesa']; ?>, <?php echo $actuales; ?>)">
                        ✏️ Cambiar pax
                    </button>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
        function abrirMesa(idMesa, numMesa, estado, actuales, capacidad) {
            // Si la mesa está libre o no tiene personas asignadas, preguntamos primero
            if (estado === 'Libre' || actuales === 0) {
                let entrada = prompt(`Mesa ${numMesa} (Capacidad máx: ${capacidad}).\n¿Cuántas personas se van a atender?`, "2");
                if (entrada === null) return; // Canceló

                let personas = parseInt(entrada);
                if (isNaN(personas) || personas < 1) {
                    alert("Por favor ingresa un número válido (mínimo 1).");
                    return;
                }

                guardarPersonas(idMesa, personas, true);
            } else {
                // Si ya está ocupada, entra directo a la comanda
                window.location.href = `comanda.php?id_mesa=${idMesa}`;
            }
        }

        function editarPersonas(idMesa, numMesa, actuales) {
            let entrada = prompt(`Mesa ${numMesa}: ¿Cuántas personas hay ahora en la mesa?`, actuales);
            if (entrada === null) return;

            let personas = parseInt(entrada);
            if (isNaN(personas) || personas < 1) {
                alert("Por favor ingresa un número válido (mínimo 1).");
                return;
            }

            guardarPersonas(idMesa, personas, false);
        }

        function guardarPersonas(idMesa, personas, irAComanda) {
            fetch('/app/controllers/ActualizarPersonasController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id_mesa: idMesa, personas: personas })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (irAComanda) {
                        window.location.href = `comanda.php?id_mesa=${idMesa}`;
                    } else {
                        location.reload();
                    }
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(() => alert("No se pudo actualizar la cantidad de personas."));
        }
    </script>
</body>
</html>