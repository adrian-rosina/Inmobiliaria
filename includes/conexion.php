<?php
require_once __DIR__ . '/../config/database.php';

function obtener_conexion(): mysqli
{
    static $conexion = null;
    if ($conexion instanceof mysqli) {
        return $conexion;
    }
    $conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conexion->connect_error) {
        die('Error de conexión: ' . htmlspecialchars($conexion->connect_error));
    }
    $conexion->set_charset('utf8mb4');
    return $conexion;
}
