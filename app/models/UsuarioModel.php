<?php
// app/models/UsuarioModel.php
require_once __DIR__ . '/../config/db.php';

class UsuarioModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    /**
     * Valida las credenciales de un usuario.
     * Retorna los datos del usuario si es correcto, o false si falla.
     */
    public function validarLogin($email, $password) {
        // Buscamos al usuario activo por su correo
        $stmt = $this->db->prepare("SELECT id_usuario, id_rol, nombre, password_hash FROM usuarios WHERE email = :email AND estado = 1");
        $stmt->execute([':email' => $email]);
        
        $usuario = $stmt->fetch();

        // Si el usuario existe, verificamos que el hash coincida con la contraseña escrita
        if ($usuario && password_verify($password, $usuario['password_hash'])) {
            // Eliminamos el hash del array antes de devolver los datos por seguridad
            unset($usuario['password_hash']);
            return $usuario;
        }

        return false;
    }
}
?>