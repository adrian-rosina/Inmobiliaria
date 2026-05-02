<?php
$titulo_pagina = 'Buscar pisos';
require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/../includes/cabecera_admin.php';

$q = trim($_GET['q'] ?? '');
$filas = [];
if ($q !== '') {
    $con = obtener_conexion();
    $like = '%' . $con->real_escape_string($q) . '%';
    $sql = "SELECT Codigo_piso, calle, numero, zona, precio, vendido FROM pisos
            WHERE calle LIKE '$like' OR zona LIKE '$like' OR CAST(Codigo_piso AS CHAR) LIKE '$like'";
    $res = $con->query($sql);
    while ($row = $res->fetch_assoc()) {
        $filas[] = $row;
    }
}
?>

<h1>Buscar pisos</h1>
<p><a href="index.php">&laquo; Panel</a></p>

<form class="formulario" method="get" action="">
    <label>Calle, zona o código
        <input type="text" name="q" value="<?php echo e($q); ?>">
    </label>
    <button class="btn" type="submit">Buscar</button>
</form>

<?php if ($q !== ''): ?>
    <h2>Resultados</h2>
    <?php if (count($filas) === 0): ?>
        <p>No hay coincidencias.</p>
    <?php else: ?>
        <table class="tabla-datos">
            <thead><tr><th>Código</th><th>Dirección</th><th>Zona</th><th>Precio</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($filas as $row): ?>
                    <tr>
                        <td><?php echo (int) $row['Codigo_piso']; ?></td>
                        <td><?php echo e($row['calle']); ?> <?php echo (int) $row['numero']; ?></td>
                        <td><?php echo e($row['zona'] ?? ''); ?></td>
                        <td><?php echo number_format($row['precio'], 0, ',', '.'); ?> €</td>
                        <td><a href="pisos_editar.php?id=<?php echo (int) $row['Codigo_piso']; ?>">Editar</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/pie_admin.php'; ?>
