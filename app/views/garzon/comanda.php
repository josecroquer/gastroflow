<?php
// app/views/garzon/comanda.php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../models/ProductoModel.php';

verificarAcceso([2]); // Solo Garzón

if (!isset($_GET['id_mesa'])) {
    header("Location: mesas.php");
    exit;
}
$id_mesa = intval($_GET['id_mesa']);

$productoModel = new ProductoModel($pdo);
$menu = $productoModel->obtenerMenu();

// Consultar el consumo acumulado (comandas abiertas de esta mesa)
$stmtConsumo = $pdo->prepare("
    SELECT p.nombre, SUM(dc.cantidad) AS cantidad_total, dc.precio_unitario,
           SUM(dc.cantidad * dc.precio_unitario) AS subtotal
    FROM comandas c
    INNER JOIN detalle_comanda dc ON c.id_comanda = dc.id_comanda
    INNER JOIN productos p ON dc.id_producto = p.id_producto
    WHERE c.id_mesa = ? AND c.estado != 'Cerrada'
    GROUP BY p.id_producto, p.nombre, dc.precio_unitario
");
$stmtConsumo->execute([$id_mesa]);
$consumoActual = $stmtConsumo->fetchAll();

$totalAcumulado = 0;
foreach ($consumoActual as $item) {
    $totalAcumulado += $item['subtotal'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comanda Mesa <?php echo $id_mesa; ?> - GastroFlow</title>
    <style>
        :root {
            --primary: #e63946;
            --success: #2a9d8f;
            --bg: #f1faee;
            --dark: #1d3557;
            --light: #ffffff;
        }
        body { font-family: sans-serif; background: var(--bg); margin: 0; padding: 20px; display: flex; gap: 20px; height: 90vh; }
        
        .panel-menu { flex: 2; background: var(--light); padding: 20px; border-radius: 8px; overflow-y: auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .panel-pedido { flex: 1; background: var(--light); padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); display: flex; flex-direction: column; overflow-y: auto; }
        
        .header-layout { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-volver { background: var(--dark); color: white; padding: 8px 12px; text-decoration: none; border-radius: 5px; }
        
        .grid-productos { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 15px; }
        .producto-card { border: 1px solid #ccc; padding: 15px; border-radius: 8px; text-align: center; cursor: pointer; transition: 0.2s; }
        .producto-card:hover { border-color: var(--primary); transform: translateY(-3px); }
        .precio { color: var(--primary); font-weight: bold; font-size: 18px; margin: 10px 0; }
        .stock { font-size: 12px; color: #666; }
        .categoria-titulo { width: 100%; border-bottom: 2px solid var(--dark); margin-top: 20px; padding-bottom: 5px; color: var(--dark); }
        
        .cuenta-abierta { background: #f8f9fa; border: 1px solid #dee2e6; border-left: 4px solid var(--success); border-radius: 6px; padding: 12px; margin-bottom: 15px; }
        .cuenta-abierta h3 { margin: 0 0 10px 0; font-size: 15px; color: var(--dark); }
        .item-acumulado { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 5px; color: #333; }
        .total-acumulado { display: flex; justify-content: space-between; font-weight: bold; font-size: 16px; border-top: 1px solid #ccc; padding-top: 8px; margin-top: 8px; color: var(--dark); }
        .btn-cobrar { width: 100%; background: var(--success); color: white; border: none; padding: 10px; font-size: 14px; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 10px; }

        .lista-pedido { flex-grow: 1; border: 1px dashed #ccc; margin-bottom: 15px; padding: 10px; border-radius: 5px; min-height: 150px; }
        .btn-enviar { background: var(--primary); color: white; border: none; padding: 15px; font-size: 16px; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>

    <!-- Lado Izquierdo: Menú Nikkei/Sushi -->
    <div class="panel-menu">
        <div class="header-layout">
            <h2>Menú Disponible</h2>
            <a href="mesas.php" class="btn-volver">← Volver al Salón</a>
        </div>
        
        <div class="grid-productos">
            <?php 
            $categoriaActual = '';
            foreach ($menu as $plato): 
                if ($categoriaActual != $plato['categoria']) {
                    echo "<h3 class='categoria-titulo' style='grid-column: 1 / -1;'>" . htmlspecialchars($plato['categoria']) . "</h3>";
                    $categoriaActual = $plato['categoria'];
                }
            ?>
                <div class="producto-card" onclick="agregarAlPedido(<?php echo $plato['id_producto']; ?>, '<?php echo htmlspecialchars(addslashes($plato['nombre'])); ?>', <?php echo $plato['precio']; ?>)">
                    <div><?php echo htmlspecialchars($plato['nombre']); ?></div>
                    <div class="precio">$<?php echo number_format($plato['precio'], 0, ',', '.'); ?></div>
                    <div class="stock">Disp: <?php echo $plato['stock_actual']; ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Lado Derecho: Cuenta Abierta + Nuevo Pedido -->
    <div class="panel-pedido">
        <h2 style="margin-top:0; color: var(--dark);">Mesa <?php echo $id_mesa; ?></h2>

        <!-- Bloque de Cuenta Abierta (solo aparece si la mesa ya tiene comandas enviadas) -->
        <?php if (!empty($consumoActual)): ?>
            <div class="cuenta-abierta">
                <h3>Cuenta Abierta (Enviado a cocina)</h3>
                <?php foreach ($consumoActual as $item): ?>
                    <div class="item-acumulado">
                        <span><?php echo $item['cantidad_total']; ?>x <?php echo htmlspecialchars($item['nombre']); ?></span>
                        <span>$<?php echo number_format($item['subtotal'], 0, ',', '.'); ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="total-acumulado">
                    <span>Total Cuenta:</span>
                    <span>$<?php echo number_format($totalAcumulado, 0, ',', '.'); ?></span>
                </div>
                <button class="btn-cobrar" onclick="cobrarMesa()">Cobrar y Liberar Mesa</button>
            </div>
        <?php endif; ?>

        <h3 style="margin: 0 0 8px 0; font-size: 15px; color: var(--dark);">Nuevo Pedido</h3>
        <div class="lista-pedido" id="contenedor-pedido">
            <p style="text-align:center; color:#999; margin-top:30%;">Selecciona productos del menú para agregarlos aquí...</p>
        </div>
        
        <div style="display:flex; justify-content:space-between; font-size:18px; font-weight:bold; margin-bottom:15px;">
            <span>Subtotal Nuevo:</span>
            <span id="total-pedido">$0</span>
        </div>
        
        <button class="btn-enviar" onclick="enviarComanda()">Enviar a Cocina</button>
    </div>

    <script>
        let pedidoItems = [];

        function agregarAlPedido(id, nombre, precio) {
            let itemExistente = pedidoItems.find(item => item.id === id);
            if (itemExistente) {
                itemExistente.cantidad++;
            } else {
                pedidoItems.push({ id: id, nombre: nombre, precio: precio, cantidad: 1 });
            }
            renderizarPedido();
        }

        function cambiarCantidad(id, delta) {
            let item = pedidoItems.find(item => item.id === id);
            if (item) {
                item.cantidad += delta;
                if (item.cantidad <= 0) {
                    pedidoItems = pedidoItems.filter(item => item.id !== id);
                }
            }
            renderizarPedido();
        }

        function renderizarPedido() {
            const contenedor = document.getElementById('contenedor-pedido');
            const totalSpan = document.getElementById('total-pedido');
            
            if (pedidoItems.length === 0) {
                contenedor.innerHTML = '<p style="text-align:center; color:#999; margin-top:30%;">Selecciona productos del menú para agregarlos aquí...</p>';
                totalSpan.innerText = '$0';
                return;
            }

            let html = '';
            let totalGeneral = 0;

            pedidoItems.forEach(item => {
                let subtotal = item.precio * item.cantidad;
                totalGeneral += subtotal;

                html += `
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 8px;">
                        <div>
                            <div style="font-weight: bold; font-size: 14px; color: #1d3557;">${item.nombre}</div>
                            <div style="font-size: 12px; color: #666;">$${item.precio.toLocaleString('es-CL')} x ${item.cantidad}</div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 5px;">
                            <button onclick="cambiarCantidad(${item.id}, -1)" style="background: #ccc; border: none; padding: 2px 8px; cursor: pointer; border-radius: 4px; font-weight: bold;">-</button>
                            <span style="font-weight: bold; font-size: 14px; min-width: 20px; text-align: center;">${item.cantidad}</span>
                            <button onclick="cambiarCantidad(${item.id}, 1)" style="background: #2a9d8f; color: white; border: none; padding: 2px 8px; cursor: pointer; border-radius: 4px; font-weight: bold;">+</button>
                        </div>
                    </div>
                `;
            });

            contenedor.innerHTML = html;
            totalSpan.innerText = '$' + totalGeneral.toLocaleString('es-CL');
        }

        function enviarComanda() {
            if (pedidoItems.length === 0) {
                alert("La comanda está vacía. Selecciona al menos un producto.");
                return;
            }

            const idMesa = <?php echo $id_mesa; ?>;
            fetch('/app/controllers/GuardarComandaController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id_mesa: idMesa, items: pedidoItems })
            })
            .then(async response => {
                const textoCrudo = await response.text();
                try {
                    return JSON.parse(textoCrudo);
                } catch (e) {
                    throw new Error("El servidor no devolvió un JSON válido. Respuesta: " + (textoCrudo || "VACÍA"));
                }
            })
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload(); // Recarga la mesa para ver el pedido sumado en "Cuenta Abierta"
                } else {
                    alert("Error del sistema: " + data.message);
                }
            })
            .catch(error => {
                console.error('Error detallado:', error);
                alert("Fallo al procesar: " + error.message);
            });
        }

        function cobrarMesa() {
            if (!confirm("¿Confirmas el cobro total de $<?php echo number_format($totalAcumulado, 0, ',', '.'); ?> y liberar la Mesa <?php echo $id_mesa; ?>?")) {
                return;
            }

            const idMesa = <?php echo $id_mesa; ?>;
            fetch('/app/controllers/CobrarMesaController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id_mesa: idMesa })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.href = 'mesas.php';
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert("No se pudo procesar el cobro.");
            });
        }
    </script>
</body>
</html>