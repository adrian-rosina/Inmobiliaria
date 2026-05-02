<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$titulo_pagina = $titulo_pagina ?? 'Inmobiliaria';
$ruta_base = $ruta_base ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo_pagina); ?></title>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($ruta_base); ?>css/estilo.css">
</head>
<body>
<header class="cabecera">
    <div class="contenedor cabecera-inner">
        <a class="logo" href="<?php echo htmlspecialchars($ruta_base); ?>index.php">Inmobiliaria DAW</a>
        <nav class="menu-principal">
            <a href="<?php echo htmlspecialchars($ruta_base); ?>index.php">Pisos (público)</a>
            <?php if (!empty($_SESSION['usuario_id'])): ?>
                <?php
                $tipo = $_SESSION['tipo_usuario'] ?? '';
                if ($tipo === 'comprador' || $tipo === 'vendedor'): ?>
                    <a href="<?php echo htmlspecialchars($ruta_base); ?>cliente/index.php">Mi zona</a>
                <?php elseif ($tipo === 'administrador'): ?>
                    <a href="<?php echo htmlspecialchars($ruta_base); ?>admin/index.php">Administración</a>
                <?php endif; ?>
                <a href="<?php echo htmlspecialchars($ruta_base); ?>logout.php">Salir (<?php echo htmlspecialchars($_SESSION['nombres'] ?? ''); ?>)</a>
            <?php else: ?>
                <a href="<?php echo htmlspecialchars($ruta_base); ?>login.php">Entrar</a>
                <a href="<?php echo htmlspecialchars($ruta_base); ?>registro.php">Registro</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="contenedor principal">
