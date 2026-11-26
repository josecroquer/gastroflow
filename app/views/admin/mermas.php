<?php
// app/views/admin/mermas.php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../models/ProductoModel.php';
require_once __DIR__ . '/../../models/MermaModel.php';

verificarAcceso([1]); // Solo Administrador

$productoModel = new ProductoModel($pdo);
$mermaModel = new MermaModel($pdo);

$productos = $productoModel->obtenerMenu(); // Listado de productos para el select
$historialMermas = $mermaModel->obtenerHistorial();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Mermas - GastroFlow</title>
    <style>
        :root {
            --primary: #e63946;
            --bg: #f1faee;
            --dark: #1d3557;
            --light: #ffffff;
            --success: #2a9d8f;
        }
        body { font-family: sans-serif; background: var(--bg); margin: 0; padding: 20px; color: var(--dark); }
        .container { max-width: 1000px; margin: 0 auto; background: var(--light); padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        
        .header-layout { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 2px solid #eee; padding-bottom: 15px; }
        .btn-volver { background: var(--dark); color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        
        .form-grid { display: grid; grid-template-columns: 2fr 1fr 2fr 1fr; gap: 15px; align-items: end; background: #f8f9fa; padding: 20px; border-radius: 6px; margin-bottom: 30px; border: 1px solid #ddd; }
        .form-group { display: flex; flex-direction: column; }
        .form-group label { font-weight: bold; margin-bottom: 5px; font-size: 14px; }
        .form-group select, .form-group input { padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        .btn-registrar { background: var(--primary); color: white; border: none; padding: 10px; font-size: 15px; border-radius: 4px; cursor: pointer; font-weight: bold; height: 42px; }
        .btn-registrar:hover { background: #d90429; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        th { background: var(--dark); color: white; }
        tr:hover { background: #f1f1f1; }
    </style>
</head>
<body>

    <div class="container">
        <div class="header-layout">
            <h2>Control de Mermas y Pérdidas de Inventario</h2>
            <a href="dashboard.php" class="btn-volver">← Volver al Panel</a>
        </div>

        <!-- Formulario de Registro -->
        <div class="form-grid">
            <div class="form-group">
                <label for="producto">Producto:</label>
                <select id="producto">
                    <option value="">Seleccione un producto...</option>
                    <?php foreach ($productos as $p): ?>
                        <option value="<?php echo $p['id_producto']; ?>">
                            <?php echo htmlspecialchars($p['nombre']); ?> (Disp: <?php echo $p['stock_actual']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="cantidad">Cantidad:</label>
                <input type="number" id="cantidad" min="1" value="1">
            </div>

            <div class="form-group">
                <label for="motivo">Motivo de Merma:</label>
                <input type="text" id="motivo" placeholder="Ej: Producto vencido, caída, etc.">
            </div>

            <button class="btn-registrar" onclick="registrarMerma()">Registrar Merma</button>
        </div>

        <!-- Historial de Mermas -->
        <h3>Historial de Mermas Registradas</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha y Hora</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Motivo</th>
                    <th>Registrado por</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($historialMermas)): ?>
                    <tr><td colspan="6" style="text-align:center; color:#777;">No hay mermas registradas en el sistema.</td></tr>
                <?php else: ?>
                    <?php foreach ($historialMermas as $m): ?>
                        <tr>
                            <td><?php echo $m['id_merma']; ?></td>
                            <td><?php echo $m['fecha_hora']; ?></td>
                            <td><strong><?php echo htmlspecialchars($m['producto']); ?></strong></td>
                            <td><span style="color: var(--primary); font-weight: bold;"><?php echo $m['cantidad']; ?></span></td>
                            <td><?php echo htmlspecialchars($m['motivo']); ?></td>
                            <td><?php echo htmlspecialchars($m['usuario']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        function registrarMerma() {
            const id_producto = document.getElementById('producto').value;
            const cantidad = document.getElementById('cantidad').value;
            const motivo = document.getElementById('motivo').value.trim();

            if (!id_producto || !cantidad || !motivo) {
                alert("Por favor completa todos los campos del formulario.");
                return;
            }

            const datos = {
                id_producto: parseInt(id_producto),
                cantidad: parseInt(cantidad),
                motivo: motivo
            };

            fetch('/gastroflow/app/controllers/GuardarMermaController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(datos)
            })
            .then(async response => {
                const textoCrudo = await response.text();
                try {
                    return JSON.parse(textoCrudo);
                } catch (e) {
                    throw new Error("Respuesta no válida del servidor: " + textoCrudo);
                }
            })
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.reload(); // Recargamos para ver la tabla actualizada y el stock descontado
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(error => {
                alert("Error de red o procesamiento: " + error.message);
            });
        }
    </script>
</body>
</html>