<?php
// app/controllers/LoginController.php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/UsuarioModel.php';

// Verificamos si los datos llegaron por el m�todo POST (cuando se env�a el formulario)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Sanitizamos el email b�sico
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password']; // La contrase�a no se sanitiza, se eval�a tal cual contra el hash

    if (empty($email) || empty($password)) {
        header("Location: ../../index.php?error=empty_fields");
        exit;
    }

    // Instanciamos el modelo y validamos
    $usuarioModel = new UsuarioModel($pdo); // $pdo viene requerido desde db.php
    $usuarioLogueado = $usuarioModel->validarLogin($email, $password);

    if ($usuarioLogueado) {
        // �Login exitoso! Regeneramos el ID de sesi�n para evitar ataques de fijaci�n de sesi�n
        session_regenerate_id(true);

        // Guardamos los datos cruciales en la sesi�n global
        $_SESSION['id_usuario'] = $usuarioLogueado['id_usuario'];
        $_SESSION['id_rol']     = $usuarioLogueado['id_rol'];
        $_SESSION['nombre']     = $usuarioLogueado['nombre'];

        // Redirecci�n basada en Roles (RBAC)
        if ($_SESSION['id_rol'] == 1) {
            // Es Administrador: Va al dashboard de reportes/men�
            header("Location: ../views/admin/dashboard.php");
        } else if ($_SESSION['id_rol'] == 2) {
            // Es Garz�n: Va directo al mapa de mesas
            header("Location: ../views/garzon/mesas.php");
        }
        exit;
    } else {
        // Credenciales incorrectas
        header("Location: ../../index.php?error=invalid_credentials");
        exit;
    }
} else {
    // Si alguien intenta entrar a este archivo directamente por URL sin enviar formulario
    header("Location: ../../index.php");
    exit;
}
?>