<?php
// app/config/security.php
session_start();

function verificarAcceso($rolesPermitidos = []) {
    if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['id_rol'])) {
        header("Location: /gastroflow/index.php"); 
        exit;
    }

    if (!empty($rolesPermitidos) && !in_array($_SESSION['id_rol'], $rolesPermitidos)) {
        http_response_code(403);
        die("Acceso denegado. No tienes permisos para realizar esta acción.");
    }
}
?>