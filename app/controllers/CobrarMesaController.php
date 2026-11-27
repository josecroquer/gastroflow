<?php
// app/controllers/CobrarMesaController.php
ob_start();
header('Content-Type: application/json; charset=utf-8');

try {
    session_start();

    $dbPath = __DIR__ . '/../config/db.php';
    if (!file_exists($dbPath)) {
        throw new Exception("No se encontró db.php");
    }
    require_once $dbPath;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Método HTTP no permitido.");
    }

    if (!isset($_SESSION['id_usuario'])) {
        throw new Exception("Sesión expirada. Inicia sesión nuevamente.");
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $id_mesa = isset($input['id_mesa']) ? intval($input['id_mesa']) : 0;

    if ($id_mesa <= 0) {
        throw new Exception("ID de mesa inválido.");
    }

    $pdo->beginTransaction();

    // 1. Cerrar todas las comandas abiertas de esta mesa
    $stmt1 = $pdo->prepare("UPDATE comandas SET estado = 'Cerrada' WHERE id_mesa = ? AND estado != 'Cerrada'");
    $stmt1->execute([$id_mesa]);

    // 2. Liberar la mesa en el salón
    $stmt2 = $pdo->prepare("UPDATE mesas SET estado = 'Libre', personas_actuales = 0 WHERE id_mesa = ?");    
    $stmt2->execute([$id_mesa]);

    $pdo->commit();

    ob_clean();
    echo json_encode([
        'success' => true,
        'message' => 'Cuenta cobrada y mesa liberada correctamente.'
    ]);
    exit;

} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
    exit;
}
?>