<?php
$titulo_pagina = 'Listar usuarios';
require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/../includes/cabecera_admin.php';

$con = obtener_conexion();
$res = $con->query('SELECT usuario_id, nombres, correo, tipo_usuario FROM usuario ORDER BY usuario_id');
?>

<h1>Usuarios</h1>
<p><a href="index.php">&laquo; Volver al panel</a></p>

<table class="tabla-datos">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Tipo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $res->fetch_assoc()): ?>
            <tr>
                <td><?php echo (int) $row['usuario_id']; ?></td>
                <td><?php echo e($row['nombres']); ?></td>
                <td><?php echo e($row['correo']); ?></td>
                <td><?php echo e($row['tipo_usuario']); ?></td>
                <td>
                    <a href="usuarios_editar.php?id=<?php echo (int) $row['usuario_id']; ?>">Modificar</a>
                    |
                    <a href="usuarios_baja.php?id=<?php echo (int) $row['usuario_id']; ?>" onclick="return confirm('¿Seguro?');">Baja</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../includes/pie_admin.php'; ?>
