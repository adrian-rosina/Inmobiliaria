<?php
$titulo_pagina = 'Detalle del piso';
require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/../includes/util.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
requerir_comprador();
require_once __DIR__ . '/../includes/cabecera_cliente.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    redirigir('comprador_buscar.php');
}

$con = obtener_conexion();
$stmt = $con->prepare('SELECT * FROM pisos WHERE Codigo_piso = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$p || (int) $p['vendido'] === 1) {
    redirigir('comprador_buscar.php');
}

$ruta_base = '../';
?>

<h1>Piso <?php echo (int) $p['Codigo_piso']; ?></h1>
<p><a href="comprador_buscar.php">&laquo; Volver a la búsqueda</a></p>

<img src="<?php echo e(ruta_imagen_piso($p['imagen'], $ruta_base)); ?>" alt="" style="max-width:100%;height:auto;">

<ul>
    <li><?php echo e($p['calle']); ?>, nº <?php echo (int) $p['numero']; ?>, <?php echo (int) $p['piso']; ?> <?php echo e($p['puerta']); ?></li>
    <li>CP <?php echo (int) $p['cp']; ?> · <?php echo (int) $p['metros']; ?> m² · <?php echo e($p['zona'] ?? ''); ?></li>
    <li><strong>Precio: <?php echo number_format($p['precio'], 0, ',', '.'); ?> €</strong></li>
</ul>

<form method="post" action="comprar.php" onsubmit="return confirm('¿Confirmas la compra a este precio?');">
    <input type="hidden" name="Codigo_piso" value="<?php echo (int) $p['Codigo_piso']; ?>">
    <input type="hidden" name="precio" value="<?php echo e($p['precio']); ?>">
    <button class="btn" type="submit">Comprar este piso</button>
</form>

<?php require_once __DIR__ . '/../includes/pie_cliente.php'; ?>
