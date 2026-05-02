<?php

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

/** Ruta para <img src="..."> según cómo se guarde en la BD (uploads/... o nombre en img/). */
function ruta_imagen_piso(string $imagen_db, string $prefijo_carpeta = ''): string
{
    $imagen_db = trim($imagen_db);
    if ($imagen_db === '') {
        return $prefijo_carpeta . 'img/sin_foto.svg';
    }
    if (strpos($imagen_db, 'uploads/') === 0) {
        return $prefijo_carpeta . $imagen_db;
    }
    if (strpos($imagen_db, '/') !== false) {
        return $prefijo_carpeta . 'img/' . $imagen_db;
    }
    return $prefijo_carpeta . 'img/' . basename($imagen_db);
}

function redirigir(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function usuario_logueado(): bool
{
    return !empty($_SESSION['usuario_id']);
}

function tipo_usuario_actual(): ?string
{
    return $_SESSION['tipo_usuario'] ?? null;
}

function ruta_login_por_carpeta(): string
{
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    if (strpos($script, '/admin/') !== false || strpos($script, '/cliente/') !== false) {
        return '../login.php';
    }
    return 'login.php';
}

function requerir_login(): void
{
    if (!usuario_logueado()) {
        redirigir(ruta_login_por_carpeta());
    }
}

function requerir_admin(): void
{
    requerir_login();
    if (tipo_usuario_actual() !== 'administrador') {
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        redirigir(strpos($script, '/admin/') !== false ? '../index.php' : 'index.php');
    }
}

function requerir_comprador(): void
{
    requerir_login();
    if (tipo_usuario_actual() !== 'comprador') {
        redirigir('index.php');
    }
}

function requerir_vendedor(): void
{
    requerir_login();
    if (tipo_usuario_actual() !== 'vendedor') {
        redirigir('index.php');
    }
}
