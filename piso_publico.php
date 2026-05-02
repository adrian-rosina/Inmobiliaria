<?php
$titulo_pagina = 'Ficha del piso';
$ruta_base = '';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/util.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    redirigir('index.php');
}

$con = obtener_conexion();
$stmt = $con->prepare('SELECT Codigo_piso, calle, numero, piso, puerta, cp, metros, zona, precio, imagen, vendido FROM pisos WHERE Codigo_piso = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$piso = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$piso) {
    redirigir('index.php');
}

require_once __DIR__ . '/includes/cabecera.php';
?>
<h1>Ficha pública — Piso <?php echo (int) $piso['Codigo_piso']; ?></h1>

<?php if ((int) $piso['vendido'] === 1): ?>
    <p class="mensaje mensaje-error">Este piso ya no está disponible (vendido).</p>
<?php endif; ?>

<img src="<?php echo e(ruta_imagen_piso($piso['imagen'], $ruta_base)); ?>" alt="Foto" style="max-width:100%;height:auto;">

<ul>
    <li><strong>Dirección:</strong> <?php echo e($piso['calle']); ?>, nº <?php echo (int) $piso['numero']; ?>, <?php echo (int) $piso['piso']; ?> <?php echo e($piso['puerta']); ?></li>
    <li><strong>CP:</strong> <?php echo (int) $piso['cp']; ?></li>
    <li><strong>Metros:</strong> <?php echo (int) $piso['metros']; ?> m²</li>
    <li><strong>Zona:</strong> <?php echo e($piso['zona'] ?? ''); ?></li>
    <li><strong>Precio:</strong> <?php echo number_format($piso['precio'], 0, ',', '.'); ?> €</li>
</ul>

<p>Si eres <strong>comprador</strong> registrado, podrás comprarlo desde tu zona privada tras <a href="login.php">iniciar sesión</a>.</p>
<p><a href="index.php">&laquo; Volver al listado</a></p>

<?php require_once __DIR__ . '/includes/pie.php'; ?>
