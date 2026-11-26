<?php
// app/controllers/GuardarMermaController.php
ob_start();
header('Content-Type: application/json; charset=utf-8');

try {
    session_start();
    require_once __DIR__ . '/../config/db.php';
    require_once __DIR__ . '/../models/MermaModel.php';

    if (!isset($_SESSION['id_usuario'])) {
        throw new Exception("Sesión expirada o no iniciada.");
    }

    $rawInput = file_get_contents('php://input');
    $input = json_decode($rawInput, true);

    if (!$input || !isset($input['id_producto'], $input['cantidad'], $input['motivo'])) {
        throw new Exception("Datos incompletos para registrar la merma.");
    }

    $id_producto = intval($input['id_producto']);
    $cantidad = intval($input['cantidad']);
    $motivo = trim($input['motivo']);
    $id_usuario = intval($_SESSION['id_usuario']);

    if ($cantidad <= 0) {
        throw new Exception("La cantidad de merma debe ser mayor a cero.");
    }

    // Instanciamos el modelo y ejecutamos la transacción estructurada
    $mermaModel = new MermaModel($pdo);
    $resultado = $mermaModel->registrarMerma($id_producto, $id_usuario, $cantidad, $motivo);

    ob_clean();
    echo json_encode($resultado);
    exit;

} catch (Throwable $e) {
    ob_clean();
    echo json_encode([
        'success' => false, 
        'message' => 'Error en el servidor: ' . $e->getMessage()
    ]);
    exit;
}
?>