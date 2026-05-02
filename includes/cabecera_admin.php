<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/util.php';
requerir_admin();
$titulo_pagina = $titulo_pagina ?? 'Administración';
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
        <span class="logo">Panel administrador</span>
        <nav class="menu-principal">
            <a href="index.php">Inicio admin</a>
            <a href="usuarios_listar.php">Usuarios</a>
            <a href="pisos_listar.php">Pisos</a>
            <a href="../index.php">Web pública</a>
            <a href="../logout.php">Salir</a>
        </nav>
    </div>
</header>
<main class="contenedor principal">
