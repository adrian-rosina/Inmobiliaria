<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/../includes/util.php';
requerir_comprador();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('comprador_buscar.php');
}

$id = (int) ($_POST['Codigo_piso'] ?? 0);
$precio = (float) ($_POST['precio'] ?? 0);
$uid = (int) $_SESSION['usuario_id'];

if ($id <= 0 || $precio <= 0) {
    redirigir('comprador_buscar.php');
}

$con = obtener_conexion();
$stmt = $con->prepare('SELECT precio, vendido FROM pisos WHERE Codigo_piso = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$p || (int) $p['vendido'] === 1) {
    redirigir('comprador_buscar.php');
}

$precio_final = (float) $p['precio'];

$ins = $con->prepare('INSERT INTO comprados (usuario_comprador, Codigo_piso, Precio_final) VALUES (?, ?, ?)');
$ins->bind_param('iid', $uid, $id, $precio_final);
if (!$ins->execute()) {
    $ins->close();
    redirigir('comprador_buscar.php');
}
$ins->close();

$up = $con->prepare('UPDATE pisos SET vendido = 1 WHERE Codigo_piso = ?');
$up->bind_param('i', $id);
$up->execute();
$up->close();

header('Location: comprador_buscar.php?comprado=1');
exit;
