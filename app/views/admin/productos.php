<?php
// app/views/admin/productos.php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/db.php';

verificarAcceso([1]); // Solo Administrador

$mensaje = '';
$tipoMensaje = '';

// Procesar formularios (Crear o Actualizar producto)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    try {
        if ($accion === 'crear') {
            $id_categoria = intval($_POST['id_categoria']);
            $nombre       = trim($_POST['nombre']);
            $precio       = intval($_POST['precio']);
            $stock        = intval($_POST['stock_actual']);

            if ($nombre === '' || $precio <= 0 || $stock < 0) {
                throw new Exception("Completa todos los campos con valores válidos.");
            }

            $stmt = $pdo->prepare("INSERT INTO productos (id_categoria, nombre, precio, stock_actual, estado) VALUES (?, ?, ?, ?, 1)");
            $stmt->execute([$id_categoria, $nombre, $precio, $stock]);

            $mensaje = "Producto '$nombre' agregado correctamente.";
            $tipoMensaje = "exito";
        } elseif ($accion === 'actualizar') {
            $id_producto = intval($_POST['id_producto']);
            $precio      = intval($_POST['precio']);
            $stock       = intval($_POST['stock_actual']);
            $estado      = isset($_POST['estado']) ? 1 : 0;

            if ($precio <= 0 || $stock < 0) {
                throw new Exception("El precio debe ser mayor a 0 y el stock no puede ser negativo.");
            }

            $stmt = $pdo->prepare("UPDATE productos SET precio = ?, stock_actual = ?, estado = ? WHERE id_producto = ?");
            $stmt->execute([$precio, $stock, $estado, $id_producto]);

            $mensaje = "Producto actualizado correctamente.";
            $tipoMensaje = "exito";
        }
    } catch (Exception $e) {
        $mensaje = "Error: " . $e->getMessage();
        $tipoMensaje = "error";
    }
}

// Obtener categorías y productos
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre ASC")->fetchAll();
$productos = $pdo->query("
    SELECT p.*, c.nombre AS categoria
    FROM productos p
    INNER JOIN categorias c ON p.id_categoria = c.id_categoria
    ORDER BY c.nombre ASC, p.nombre ASC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Productos - GastroFlow</title>
    <style>
        :root { --dark: #1d3557; --primary: #e63946; --success: #2a9d8f; --bg: #f1faee; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: var(--bg); margin: 0; color: var(--dark); }
        .navbar { background: var(--dark); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; background: var(--primary); padding: 8px 14px; border-radius: 6px; font-weight: bold; font-size: 14px; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; border-radius: 10px; padding: 25px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); margin-bottom: 25px; }
        .alerta { padding: 12px 15px; border-radius: 6px; margin-bottom: 20px; font-weight: bold; }
        .alerta.exito { background: #d4edda; color: #155724; }
        .alerta.error { background: #f8d7da; color: #721c24; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; align-items: end; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        input, select { width: 100%; padding: 9px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        .btn-guardar { background: var(--success); color: white; border: none; padding: 10px 16px; border-radius: 6px; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; font-size: 14px; }
        .input-inline { width: 90px; padding: 6px; }
        .badge-bajo { background: #ffe5e5; color: var(--primary); padding: 3px 8px; border-radius: 12px; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2 style="margin:0;">GastroFlow - Catálogo de Productos</h2>
        <a href="dashboard.php">← Volver al Panel</a>
    </div>

    <div class="container">
        <?php if ($mensaje): ?>
            <div class="alerta <?php echo $tipoMensaje; ?>"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>

        <!-- Formulario Nuevo Producto -->
        <div class="card">
            <h3 style="margin-top:0;">Agregar Nuevo Producto</h3>
            <form method="POST" class="form-grid">
                <input type="hidden" name="accion" value="crear">
                <div>
                    <label>Categoría</label>
                    <select name="id_categoria" required>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo $cat['id_categoria']; ?>"><?php echo htmlspecialchars($cat['nombre']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Nombre del Plato / Bebida</label>
                    <input type="text" name="nombre" placeholder="Ej: Ceviche Clásico" required>
                </div>
                <div>
                    <label>Precio ($ CLP)</label>
                    <input type="number" name="precio" min="100" step="100" required>
                </div>
                <div>
                    <label>Stock Inicial</label>
                    <input type="number" name="stock_actual" min="0" value="20" required>
                </div>
                <div>
                    <button type="submit" class="btn-guardar" style="width:100%;">+ Agregar Producto</button>
                </div>
            </form>
        </div>

        <!-- Tabla de Inventario -->
        <div class="card">
            <h3 style="margin-top:0;">Inventario Actual</h3>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Categoría</th>
                            <th>Producto</th>
                            <th>Precio ($)</th>
                            <th>Stock</th>
                            <th>Activo</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $prod): ?>
                            <tr>
                                <form method="POST">
                                    <input type="hidden" name="accion" value="actualizar">
                                    <input type="hidden" name="id_producto" value="<?php echo $prod['id_producto']; ?>">
                                    <td><?php echo htmlspecialchars($prod['categoria']); ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($prod['nombre']); ?></strong>
                                        <?php if ($prod['stock_actual'] <= 5): ?>
                                            <span class="badge-bajo">Stock bajo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><input type="number" name="precio" value="<?php echo $prod['precio']; ?>" min="100" class="input-inline" required></td>
                                    <td><input type="number" name="stock_actual" value="<?php echo $prod['stock_actual']; ?>" min="0" class="input-inline" required></td>
                                    <td><input type="checkbox" name="estado" <?php echo $prod['estado'] ? 'checked' : ''; ?> style="width:auto;"></td>
                                    <td><button type="submit" class="btn-guardar" style="padding:6px 12px; font-size:13px;">Guardar</button></td>
                                </form>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>