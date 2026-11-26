<?php
// app/controllers/LogoutController.php
session_start();

// Destruimos todas las variables de sesi�n por seguridad
$_SESSION = array();
session_destroy();

// Redirigimos al usuario a la pantalla de login principal
header("Location: ../../index.php");
exit;
?>