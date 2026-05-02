<?php
$titulo_pagina = 'Pisos en venta (consulta pública)';
$ruta_base = '';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/util.php';
require_once __DIR__ . '/includes/cabecera.php';

$con = obtener_conexion();
$sql = 'SELECT Codigo_piso, calle, numero, piso, puerta, cp, metros, zona, precio, imagen
        FROM pisos WHERE vendido = 0 ORDER BY Codigo_piso DESC';
$res = $con->query($sql);
?>
<h1>Pisos disponibles</h1>
<p>Cualquiera puede ver el catálogo. Para <strong>comprar</strong> o <strong>dar de alta un piso</strong> debes <a href="registro.php">registrarte</a> o <a href="login.php">iniciar sesión</a>.</p>

<?php if ($res && $res->num_rows === 0): ?>
    <p>No hay pisos en venta en este momento.</p>
<?php else: ?>
    <div class="tarjetas-pisos">
        <?php while ($row = $res->fetch_assoc()): ?>
            <article class="tarjeta-piso">
                <img src="<?php echo e(ruta_imagen_piso($row['imagen'], $ruta_base)); ?>" alt="Foto piso">
                <h2>Piso <?php echo (int) $row['Codigo_piso']; ?></h2>
                <p><?php echo e($row['calle']); ?>, <?php echo (int) $row['numero']; ?>, <?php echo (int) $row['piso']; ?> <?php echo e($row['puerta']); ?></p>
                <p>CP <?php echo (int) $row['cp']; ?> · <?php echo (int) $row['metros']; ?> m² · <?php echo e($row['zona'] ?? ''); ?></p>
                <p><strong><?php echo number_format($row['precio'], 0, ',', '.'); ?> €</strong></p>
                <a class="btn" href="piso_publico.php?id=<?php echo (int) $row['Codigo_piso']; ?>">Ver ficha</a>
            </article>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/pie.php'; ?>
