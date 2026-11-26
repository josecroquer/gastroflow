<?php
// app/models/ProductoModel.php
require_once __DIR__ . '/../config/db.php';

class ProductoModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    // Obtiene todos los productos activos y con stock disponible
    public function obtenerMenu() {
        $stmt = $this->db->query("
            SELECT p.id_producto, p.nombre, p.precio, p.stock_actual, c.nombre as categoria
            FROM productos p
            INNER JOIN categorias c ON p.id_categoria = c.id_categoria
            WHERE p.estado = 1 AND p.stock_actual > 0
            ORDER BY c.nombre, p.nombre ASC
        ");
        return $stmt->fetchAll();
    }
}
?>