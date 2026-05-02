<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/includes/util.php';
if (!usuario_logueado()) {
    redirigir('login.php');
}

$t = tipo_usuario_actual();
if ($t === 'administrador') {
    redirigir('admin/index.php');
}
if ($t === 'comprador' || $t === 'vendedor') {
    redirigir('cliente/index.php');
}

redirigir('index.php');
