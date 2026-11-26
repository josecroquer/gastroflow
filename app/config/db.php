<?php
// app/config/db.php

$host = '127.0.0.1';
$db   = 'gastroflow_db';
$user = 'root';
$pass = ''; // Por defecto en Laragon es vacío
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    // Lanza excepciones en caso de error (Crucial para las transacciones de mermas)
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    // Devuelve los resultados como arrays asociativos por defecto
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // Deshabilita la emulación de consultas preparadas para mayor seguridad
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // En producción no se debe mostrar el error real, pero para desarrollo es útil
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
?>