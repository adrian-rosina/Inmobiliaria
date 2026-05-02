<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/../includes/util.php';
requerir_admin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id > 0) {
    $con = obtener_conexion();
    $stmt = $con->prepare('DELETE FROM pisos WHERE Codigo_piso = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}

header('Location: pisos_listar.php');
exit;
