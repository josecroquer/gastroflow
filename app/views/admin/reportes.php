<?php
// app/views/admin/reportes.php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/db.php';

verificarAcceso([1]); // Solo Administrador

// 1. Indicadores KPI
$kpiCerradas = $pdo->query("SELECT COUNT(*) AS total_comandas, COALESCE(SUM(total), 0) AS ingresos FROM comandas WHERE estado = 'Cerrada'")->fetch();
$kpiAbiertas = $pdo->query("SELECT COUNT(*) AS abiertas, COALESCE(SUM(total), 0) AS monto_abierto FROM comandas WHERE estado != 'Cerrada'")->fetch();
$kpiMermas   = $pdo->query("SELECT COALESCE(SUM(cantidad), 0) AS total_mermas FROM mermas")->fetch();

// 2. Top productos más vendidos
$topProductos = $pdo->query("
    SELECT p.nombre, SUM(dc.cantidad) AS unidades, SUM(dc.cantidad * dc.precio_unitario) AS recaudado
    FROM detalle_comanda dc
    INNER JOIN productos p ON dc.id_producto = p.id_producto
    GROUP BY p.id_producto, p.nombre
    ORDER BY unidades DESC
    LIMIT 6
")->fetchAll();

// 3. Historial de últimas 30 comandas cerradas
$historial = $pdo->query("
    SELECT c.id_comanda, m.numero_mesa, u.nombre AS garzon, c.total, c.estado, c.fecha_hora
    FROM comandas c
    INNER JOIN mesas m ON c.id_mesa = m.id_mesa
    INNER JOIN usuarios u ON c.id_usuario = u.id_usuario
    WHERE c.estado = 'Cerrada'
    ORDER BY c.fecha_hora DESC
    LIMIT 30
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes y Ventas - GastroFlow</title>
    <style>
        :root { --dark: #1d3557; --primary: #e63946; --success: #2a9d8f; --warning: #f4a261; --bg: #f1faee; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: var(--bg); margin: 0; color: var(--dark); }
        .navbar { background: var(--dark); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; background: var(--primary); padding: 8px 14px; border-radius: 6px; font-weight: bold; font-size: 14px; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 25px; }
        .kpi-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); border-left: 5px solid var(--dark); }
        .kpi-card.verde { border-left-color: var(--success); }
        .kpi-card.naranja { border-left-color: var(--warning); }
        .kpi-card.rojo { border-left-color: var(--primary); }
        .kpi-titulo { font-size: 13px; color: #666; text-transform: uppercase; font-weight: bold; }
        .kpi-valor { font-size: 28px; font-weight: bold; margin-top: 8px; }
        .card { background: white; border-radius: 10px; padding: 25px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); margin-bottom: 25px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; font-size: 14px; }
        .badge-cerrada { background: #d4edda; color: #155724; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2 style="margin:0;">GastroFlow - Reportes y Ventas</h2>
        <a href="dashboard.php">← Volver al Panel</a>
    </div>

    <div class="container">
        <!-- Tarjetas KPI -->
        <div class="kpi-grid">
            <div class="kpi-card verde">
                <div class="kpi-titulo">Ingresos Cobrados</div>
                <div class="kpi-valor">$<?php echo number_format($kpiCerradas['ingresos'], 0, ',', '.'); ?></div>
            </div>
            <div class="kpi-card">
                <div class="kpi-titulo">Comandas Cerradas</div>
                <div class="kpi-valor"><?php echo $kpiCerradas['total_comandas']; ?></div>
            </div>
            <div class="kpi-card naranja">
                <div class="kpi-titulo">En Mesas Abiertas</div>
                <div class="kpi-valor">$<?php echo number_format($kpiAbiertas['monto_abierto'], 0, ',', '.'); ?></div>
            </div>
            <div class="kpi-card rojo">
                <div class="kpi-titulo">Unidades en Merma</div>
                <div class="kpi-valor"><?php echo $kpiMermas['total_mermas']; ?></div>
            </div>
        </div>

        <!-- Productos más vendidos -->
        <div class="card">
            <h3 style="margin-top:0;">Top Productos Más Vendidos</h3>
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Unidades Vendidas</th>
                        <th>Total Recaudado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($topProductos as $tp): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($tp['nombre']); ?></strong></td>
                            <td><?php echo $tp['unidades']; ?> u.</td>
                            <td>$<?php echo number_format($tp['recaudado'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Historial de Comandas Cerradas -->
        <div class="card">
            <h3 style="margin-top:0;">Últimas Comandas Cerradas</h3>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th># Comanda</th>
                            <th>Fecha y Hora</th>
                            <th>Mesa</th>
                            <th>Garzón</th>
                            <th>Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($historial as $h): ?>
                            <tr>
                                <td>#<?php echo $h['id_comanda']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($h['fecha_hora'])); ?></td>
                                <td>Mesa <?php echo $h['numero_mesa']; ?></td>
                                <td><?php echo htmlspecialchars($h['garzon']); ?></td>
                                <td><strong>$<?php echo number_format($h['total'], 0, ',', '.'); ?></strong></td>
                                <td><span class="badge-cerrada"><?php echo htmlspecialchars($h['estado']); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>