<?php
$titulo_pagina = 'Administración';
require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/../includes/cabecera_admin.php';
?>

<h1>Panel de administración</h1>
<p>Usuario: <strong><?php echo e($_SESSION['nombres'] ?? ''); ?></strong> (<?php echo e($_SESSION['tipo_usuario'] ?? ''); ?>)</p>

<h2>Usuarios</h2>
<ul class="menu-panel">
    <li><a href="usuarios_listar.php">Listar usuarios</a></li>
    <li><a href="usuarios_alta.php">Alta de usuario</a></li>
    <li><a href="usuarios_buscar.php">Buscar usuario</a></li>
</ul>

<h2>Pisos</h2>
<ul class="menu-panel">
    <li><a href="pisos_listar.php">Listar pisos</a></li>
    <li><a href="pisos_alta.php">Alta de piso</a></li>
    <li><a href="pisos_buscar.php">Buscar piso</a></li>
</ul>

<?php require_once __DIR__ . '/../includes/pie_admin.php'; ?>
