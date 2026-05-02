<?php
$titulo_pagina = 'Bienvenido';
require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/../includes/cabecera_cliente.php';
$t = tipo_usuario_actual();
?>

<h1>Hola, <?php echo e($_SESSION['nombres'] ?? ''); ?></h1>

<?php if ($t === 'comprador'): ?>
    <p>Eres <strong>comprador</strong>. Puedes buscar pisos disponibles y comprar el que te interese.</p>
    <ul class="menu-panel">
        <li><a href="comprador_buscar.php">Buscar y ver pisos</a></li>
    </ul>
<?php elseif ($t === 'vendedor'): ?>
    <p>Eres <strong>vendedor</strong>. Puedes dar de alta pisos con sus datos.</p>
    <ul class="menu-panel">
        <li><a href="vendedor_alta_piso.php">Alta de un nuevo piso</a></li>
    </ul>
<?php endif; ?>

<p><a href="../index.php">Ver el listado público de pisos</a></p>

<?php require_once __DIR__ . '/../includes/pie_cliente.php'; ?>
