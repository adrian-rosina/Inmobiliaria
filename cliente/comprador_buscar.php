<?php
$titulo_pagina = 'Buscar pisos';
require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/../includes/util.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
requerir_comprador();
require_once __DIR__ . '/../includes/cabecera_cliente.php';

$zona = trim($_GET['zona'] ?? '');
$con = obtener_conexion();
if ($zona !== '') {
    $stmt = $con->prepare('SELECT Codigo_piso, calle, numero, piso, puerta, cp, metros, zona, precio, imagen FROM pisos WHERE vendido = 0 AND zona LIKE ? ORDER BY precio');
    $like = '%' . $zona . '%';
    $stmt->bind_param('s', $like);
} else {
    $stmt = $con->prepare('SELECT Codigo_piso, calle, numero, piso, puerta, cp, metros, zona, precio, imagen FROM pisos WHERE vendido = 0 ORDER BY Codigo_piso DESC');
}
$stmt->execute();
$res = $stmt->get_result();
$ruta_base = '../';
$comprado_ok = ($_GET['comprado'] ?? '') === '1';
?>

<h1>Buscar pisos (comprador)</h1>
<p><a href="index.php">&laquo; Mi zona</a></p>

<?php if ($comprado_ok): ?>
    <p class="mensaje mensaje-ok">¡Compra registrada correctamente!</p>
<?php endif; ?>

<form class="formulario" method="get" action="" style="max-width:400px">
    <label>Filtrar por zona (opcional)
        <input type="text" name="zona" value="<?php echo e($zona); ?>" placeholder="Ej. Centro">
    </label>
    <button class="btn" type="submit">Buscar</button>
</form>

<div class="tarjetas-pisos" style="margin-top:1.5rem">
    <?php while ($row = $res->fetch_assoc()): ?>
        <article class="tarjeta-piso">
            <img src="<?php echo e(ruta_imagen_piso($row['imagen'], $ruta_base)); ?>" alt="">
            <h2>Piso <?php echo (int) $row['Codigo_piso']; ?></h2>
            <p><?php echo e($row['calle']); ?>, <?php echo (int) $row['numero']; ?></p>
            <p><?php echo (int) $row['metros']; ?> m² · <?php echo e($row['zona'] ?? ''); ?></p>
            <p><strong><?php echo number_format($row['precio'], 0, ',', '.'); ?> €</strong></p>
            <a class="btn" href="piso_comprador.php?id=<?php echo (int) $row['Codigo_piso']; ?>">Ver y comprar</a>
        </article>
    <?php endwhile; ?>
</div>

<?php
$stmt->close();
require_once __DIR__ . '/../includes/pie_cliente.php';
?>
