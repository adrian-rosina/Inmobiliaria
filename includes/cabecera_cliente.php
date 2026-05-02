<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/util.php';
requerir_login();
$t = tipo_usuario_actual();
if ($t === 'administrador') {
    redirigir('../admin/index.php');
}
$titulo_pagina = $titulo_pagina ?? 'Área de clientes';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo_pagina); ?></title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
<header class="cabecera">
    <div class="contenedor cabecera-inner">
        <a class="logo" href="index.php">Mi inmobiliaria</a>
        <nav class="menu-principal">
            <a href="../index.php">Catálogo público</a>
            <?php if ($t === 'comprador'): ?>
                <a href="comprador_buscar.php">Buscar pisos</a>
            <?php endif; ?>
            <?php if ($t === 'vendedor'): ?>
                <a href="vendedor_alta_piso.php">Dar de alta un piso</a>
            <?php endif; ?>
            <a href="../logout.php">Salir</a>
        </nav>
    </div>
</header>
<main class="contenedor principal">
