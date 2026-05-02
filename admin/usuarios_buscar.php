<?php
$titulo_pagina = 'Buscar usuarios';
require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/../includes/cabecera_admin.php';

$q = trim($_GET['q'] ?? '');
$con = obtener_conexion();
$filas = [];
if ($q !== '') {
    $like = '%' . $con->real_escape_string($q) . '%';
    $sql = "SELECT usuario_id, nombres, correo, tipo_usuario FROM usuario
            WHERE nombres LIKE '$like' OR correo LIKE '$like' OR tipo_usuario LIKE '$like'";
    $res = $con->query($sql);
    while ($row = $res->fetch_assoc()) {
        $filas[] = $row;
    }
}
?>

<h1>Buscar usuarios</h1>
<p><a href="index.php">&laquo; Panel</a></p>

<form class="formulario" method="get" action="">
    <label>Texto (nombre, correo o tipo)
        <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="ej. comprador">
    </label>
    <button class="btn" type="submit">Buscar</button>
</form>

<?php if ($q !== ''): ?>
    <h2>Resultados</h2>
    <?php if (count($filas) === 0): ?>
        <p>No hay coincidencias.</p>
    <?php else: ?>
        <table class="tabla-datos">
            <thead><tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Tipo</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($filas as $row): ?>
                    <tr>
                        <td><?php echo (int) $row['usuario_id']; ?></td>
                        <td><?php echo e($row['nombres']); ?></td>
                        <td><?php echo e($row['correo']); ?></td>
                        <td><?php echo e($row['tipo_usuario']); ?></td>
                        <td><a href="usuarios_editar.php?id=<?php echo (int) $row['usuario_id']; ?>">Editar</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/pie_admin.php'; ?>
