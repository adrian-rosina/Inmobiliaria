<?php
$titulo_pagina = 'Listar pisos';
require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/../includes/cabecera_admin.php';

$con = obtener_conexion();
$res = $con->query('SELECT Codigo_piso, calle, numero, precio, zona, vendido, usuario_id FROM pisos ORDER BY Codigo_piso DESC');
?>

<h1>Pisos</h1>
<p><a href="index.php">&laquo; Panel</a></p>

<table class="tabla-datos">
    <thead>
        <tr>
            <th>Código</th>
            <th>Dirección</th>
            <th>Zona</th>
            <th>Precio</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $res->fetch_assoc()): ?>
            <tr>
                <td><?php echo (int) $row['Codigo_piso']; ?></td>
                <td><?php echo e($row['calle']); ?> <?php echo (int) $row['numero']; ?></td>
                <td><?php echo e($row['zona'] ?? ''); ?></td>
                <td><?php echo number_format($row['precio'], 0, ',', '.'); ?> €</td>
                <td><?php echo (int) $row['vendido'] === 1 ? 'Vendido' : 'En venta'; ?></td>
                <td>
                    <a href="pisos_editar.php?id=<?php echo (int) $row['Codigo_piso']; ?>">Modificar</a>
                    |
                    <a href="pisos_baja.php?id=<?php echo (int) $row['Codigo_piso']; ?>" onclick="return confirm('¿Seguro?');">Baja</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../includes/pie_admin.php'; ?>
