<?php
$titulo_pagina = 'Iniciar sesión';
$ruta_base = '';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/util.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (usuario_logueado()) {
    redirigir('post_login.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $clave = $_POST['clave'] ?? '';

    if ($correo === '' || $clave === '') {
        $error = 'Rellena correo y contraseña.';
    } else {
        $con = obtener_conexion();
        $stmt = $con->prepare('SELECT usuario_id, nombres, correo, clave, tipo_usuario FROM usuario WHERE correo = ?');
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $u = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($u && password_verify($clave, $u['clave'])) {
            $_SESSION['usuario_id'] = (int) $u['usuario_id'];
            $_SESSION['nombres'] = $u['nombres'];
            $_SESSION['correo'] = $u['correo'];
            $_SESSION['tipo_usuario'] = $u['tipo_usuario'];
            redirigir('post_login.php');
        }
        $error = 'Correo o contraseña incorrectos.';
    }
}

require_once __DIR__ . '/includes/cabecera.php';
?>

<h1>Iniciar sesión</h1>

<?php if ($error !== ''): ?>
    <p class="mensaje mensaje-error"><?php echo e($error); ?></p>
<?php endif; ?>

<form class="formulario" method="post" action="">
    <label>Correo
        <input type="email" name="correo" required maxlength="100" value="<?php echo e($_POST['correo'] ?? ''); ?>">
    </label>
    <label>Contraseña
        <input type="password" name="clave" required>
    </label>
    <button class="btn" type="submit">Entrar</button>
</form>

<p>¿No tienes cuenta? <a href="registro.php">Regístrate</a>.</p>

<?php require_once __DIR__ . '/includes/pie.php'; ?>
