<?php
// app/views/garzon/comanda.php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../models/ProductoModel.php';

verificarAcceso([2]); // Solo Garzón

// Si no se recibe el ID de la mesa, lo devolvemos al mapa
if (!isset($_GET['id_mesa'])) {
    header("Location: mesas.php");
    exit;
}
$id_mesa = intval($_GET['id_mesa']);

$productoModel = new ProductoModel($pdo);
$menu = $productoModel->obtenerMenu();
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
            --bg: #f1faee;
            --dark: #1d3557;
            --light: #ffffff;
        }
        body { font-family: sans-serif; background: var(--bg); margin: 0; padding: 20px; display: flex; gap: 20px; height: 90vh; }
        
        .panel-menu { flex: 2; background: var(--light); padding: 20px; border-radius: 8px; overflow-y: auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .panel-pedido { flex: 1; background: var(--light); padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); display: flex; flex-direction: column; }
        
        .header-layout { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-volver { background: var(--dark); color: white; padding: 8px 12px; text-decoration: none; border-radius: 5px; }
        
        .grid-productos { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 15px; }
        .producto-card { border: 1px solid #ccc; padding: 15px; border-radius: 8px; text-align: center; cursor: pointer; transition: 0.2s; }
        .producto-card:hover { border-color: var(--primary); transform: translateY(-3px); }
        .precio { color: var(--primary); font-weight: bold; font-size: 18px; margin: 10px 0; }
        .stock { font-size: 12px; color: #666; }
        .categoria-titulo { width: 100%; border-bottom: 2px solid var(--dark); margin-top: 20px; padding-bottom: 5px; color: var(--dark); }
        
        .lista-pedido { flex-grow: 1; border: 1px dashed #ccc; margin-bottom: 20px; padding: 10px; border-radius: 5px; }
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
                // Separador visual por categorías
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

    <!-- Lado Derecho: Resumen del Pedido -->
    <div class="panel-pedido">
        <h2 style="margin-top:0; color: var(--dark);">Comanda Mesa <?php echo $id_mesa; ?></h2>
        
        <div class="lista-pedido" id="contenedor-pedido">
            <p style="text-align:center; color:#999; margin-top:50%;">Selecciona productos del menú para agregarlos aquí...</p>
        </div>
        
        <div style="display:flex; justify-content:space-between; font-size:20px; font-weight:bold; margin-bottom:15px;">
            <span>Total:</span>
            <span id="total-pedido">$0</span>
        </div>
        
        <button class="btn-enviar" onclick="enviarComanda()">Enviar a Cocina</button>
    </div>

    <script>
        // Arreglo en memoria para almacenar los items del pedido actual
        let pedidoItems = [];

        function agregarAlPedido(id, nombre, precio) {
            // Verificamos si el producto ya existe en el pedido
            let itemExistente = pedidoItems.find(item => item.id === id);
            
            if (itemExistente) {
                itemExistente.cantidad++;
            } else {
                pedidoItems.push({
                    id: id,
                    nombre: nombre,
                    precio: precio,
                    cantidad: 1
                });
            }
            
            renderizarPedido();
        }

        function cambiarCantidad(id, delta) {
            let item = pedidoItems.find(item => item.id === id);
            if (item) {
                item.cantidad += delta;
                if (item.cantidad <= 0) {
                    // Si llega a 0 o menos, lo removemos del arreglo
                    pedidoItems = pedidoItems.filter(item => item.id !== id);
                }
            }
            renderizarPedido();
        }

        function renderizarPedido() {
            const contenedor = document.getElementById('contenedor-pedido');
            const totalSpan = document.getElementById('total-pedido');
            
            if (pedidoItems.length === 0) {
                contenedor.innerHTML = '<p style="text-align:center; color:#999; margin-top:50%;">Selecciona productos del menú para agregarlos aquí...</p>';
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
            const datosComanda = {
                id_mesa: idMesa,
                items: pedidoItems
            };

            fetch('/gastroflow/app/controllers/GuardarComandaController.php', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json' 
                },
                body: JSON.stringify(datosComanda)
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
                    window.location.href = 'mesas.php';
                } else {
                    alert("Error del sistema: " + data.message);
                }
            })
            .catch(error => {
                console.error('Error detallado:', error);
                alert("Fallo al procesar: " + error.message);
            });
        }
    </script>
</body>
</html>