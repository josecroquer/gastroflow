<?php
// app/models/MesaModel.php
require_once __DIR__ . '/../config/db.php';

class MesaModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    // Obtiene todas las mesas ordenadas por su número
    public function obtenerTodas() {
        $stmt = $this->db->query("SELECT * FROM mesas ORDER BY numero_mesa ASC");
        return $stmt->fetchAll();
    }
}
?>