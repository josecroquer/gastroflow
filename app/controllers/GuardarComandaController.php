<?php
// app/controllers/GuardarComandaController.php
ob_start();
header('Content-Type: application/json; charset=utf-8');

try {
    session_start();

    // 1. Incluimos la conexión de forma segura
    $dbPath = __DIR__ . '/../config/db.php';
    if (!file_exists($dbPath)) {
        throw new Exception("No se encontró el archivo db.php en: " . $dbPath);
    }
    require_once $dbPath;

    if (!isset($pdo)) {
        throw new Exception("La conexión PDO no está disponible en db.php");
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Método HTTP no permitido.");
    }

    if (!isset($_SESSION['id_usuario'])) {
        throw new Exception("Sesión expirada. Inicia sesión nuevamente.");
    }

    $rawInput = file_get_contents('php://input');
    $input = json_decode($rawInput, true);

    if (!$input || !isset($input['id_mesa']) || empty($input['items'])) {
        throw new Exception("Datos de comanda incompletos o vacíos.");
    }

    $id_mesa = intval($input['id_mesa']);
    $id_usuario = intval($_SESSION['id_usuario']);
    $items = $input['items'];

    // 2. INICIO DE LA TRANSACCIÓN ACID
    $pdo->beginTransaction();

    $totalGeneral = 0;
    foreach ($items as $item) {
        $stmt = $pdo->prepare("SELECT precio, stock_actual FROM productos WHERE id_producto = ?");
        $stmt->execute([$item['id']]);
        $prod = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$prod) {
            throw new Exception("El producto ID {$item['id']} no existe en la base de datos.");
        }
        if (intval($prod['stock_actual']) < intval($item['cantidad'])) {
            throw new Exception("Stock insuficiente para el producto ID: " . $item['id']);
        }
        $totalGeneral += (intval($prod['precio']) * intval($item['cantidad']));
    }

    // 3. Registrar cabecera de la comanda
    $stmtComanda = $pdo->prepare("INSERT INTO comandas (id_mesa, id_usuario, total, estado, fecha_hora) VALUES (?, ?, ?, 'Pendiente', NOW())");
    $stmtComanda->execute([$id_mesa, $id_usuario, $totalGeneral]);
    $id_comanda = $pdo->lastInsertId();

    // 4. Registrar detalles y descontar stock
    $stmtDetalle = $pdo->prepare("INSERT INTO detalle_comanda (id_comanda, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
    $stmtStock = $pdo->prepare("UPDATE productos SET stock_actual = stock_actual - ? WHERE id_producto = ?");

    foreach ($items as $item) {
        $stmtPrecio = $pdo->prepare("SELECT precio FROM productos WHERE id_producto = ?");
        $stmtPrecio->execute([$item['id']]);
        $precio = $stmtPrecio->fetch(PDO::FETCH_ASSOC)['precio'];

        $stmtDetalle->execute([$id_comanda, $item['id'], $item['cantidad'], $precio]);
        $stmtStock->execute([$item['cantidad'], $item['id']]);
    }

    // 5. Actualizar estado de la mesa a 'Ocupada'
    $stmtMesa = $pdo->prepare("UPDATE mesas SET estado = 'Ocupada' WHERE id_mesa = ?");
    $stmtMesa->execute([$id_mesa]);

    // Todo correcto: Confirmamos la transacción (COMMIT)
    $pdo->commit();

    ob_clean();
    echo json_encode(['success' => true, 'message' => '¡Comanda enviada con éxito!']);
    exit;

} catch (Throwable $e) {
    // Si algo falla, revertimos los cambios (ROLLBACK)
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    ob_clean();
    echo json_encode([
        'success' => false, 
        'message' => 'Error: ' . $e->getMessage() . ' (Línea ' . $e->getLine() . ')'
    ]);
    exit;
}
?>