<?php
// app/models/MermaModel.php
require_once __DIR__ . '/../config/db.php';

class MermaModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    /**
     * Registra una merma y descuenta el stock utilizando Transacciones PDO
     */
    public function registrarMerma($id_producto, $id_usuario, $cantidad, $motivo) {
        try {
            // 1. Iniciar la transacción
            $this->db->beginTransaction();

            // 2. Insertar el registro en la tabla MERMAS
            $stmtInsert = $this->db->prepare("
                INSERT INTO mermas (id_producto, id_usuario, cantidad, motivo, fecha_hora) 
                VALUES (?, ?, ?, ?, NOW())
            ");
            $stmtInsert->execute([$id_producto, $id_usuario, $cantidad, $motivo]);

            // 3. Descontar el stock en la tabla PRODUCTOS validando que no quede negativo
            $stmtUpdate = $this->db->prepare("
                UPDATE productos 
                SET stock_actual = stock_actual - ? 
                WHERE id_producto = ? AND stock_actual >= ?
            ");
            // Pasamos los parámetros en orden estricto ( ? ) para evitar errores de nombres
            $stmtUpdate->execute([$cantidad, $id_producto, $cantidad]);

            // Validar que realmente se haya descontado el stock (evita stock negativo)
            if ($stmtUpdate->rowCount() == 0) {
                throw new Exception("Stock insuficiente o producto no encontrado para procesar la merma.");
            }

            // 4. Confirmar los cambios de ambas tablas simultáneamente
            $this->db->commit();
            return ["success" => true, "message" => "¡Merma registrada y stock descontado correctamente!"];

        } catch (Exception $e) {
            // 5. Si ocurre cualquier error, revertir TODO (RollBack)
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return ["success" => false, "message" => "Error al registrar merma: " . $e->getMessage()];
        }
    }

    /**
     * Obtiene el historial completo de mermas con joins a productos y usuarios
     */
    public function obtenerHistorial() {
        $stmt = $this->db->query("
            SELECT m.id_merma, p.nombre as producto, u.nombre as usuario, m.cantidad, m.motivo, m.fecha_hora
            FROM mermas m
            INNER JOIN productos p ON m.id_producto = p.id_producto
            INNER JOIN usuarios u ON m.id_usuario = u.id_usuario
            ORDER BY m.fecha_hora DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>