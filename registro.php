<?php
$titulo_pagina = 'Registro de cliente';
$ruta_base = '';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/util.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (usuario_logueado()) {
    redirigir('post_login.php');
}

$ok = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombres = trim($_POST['nombres'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $clave = $_POST['clave'] ?? '';
    $tipo = $_POST['tipo_usuario'] ?? '';

    if ($nombres === '' || strlen($nombres) > 35) {
        $error = 'Nombre obligatorio (máx. 35 caracteres).';
    } elseif ($correo === '' || strlen($correo) > 100) {
        $error = 'Correo obligatorio.';
    } elseif (strlen($clave) < 4) {
        $error = 'La contraseña debe tener al menos 4 caracteres.';
    } elseif (!in_array($tipo, ['comprador', 'vendedor'], true)) {
        $error = 'Tipo de cliente no válido.';
    } else {
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $con = obtener_conexion();
        $stmt = $con->prepare('INSERT INTO usuario (nombres, correo, clave, tipo_usuario) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $nombres, $correo, $hash, $tipo);
        if ($stmt->execute()) {
            $ok = 'Registro correcto. Ya puedes iniciar sesión.';
        } else {
            if ($con->errno === 1062) {
                $error = 'Ese correo ya está registrado.';
            } else {
                $error = 'No se pudo guardar. Inténtalo de nuevo.';
            }
        }
        $stmt->close();
    }
}

require_once __DIR__ . '/includes/cabecera.php';
?>

<h1>Alta de cliente</h1>
<p>Elige si eres <strong>comprador</strong> o <strong>vendedor</strong>. Los administradores los crea solo el panel de administración.</p>

<?php if ($ok !== ''): ?>
    <p class="mensaje mensaje-ok"><?php echo e($ok); ?> <a href="login.php">Ir al login</a></p>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <p class="mensaje mensaje-error"><?php echo e($error); ?></p>
<?php endif; ?>

<form class="formulario" method="post" action="">
    <label>Nombre y apellidos
        <input type="text" name="nombres" required maxlength="35" value="<?php echo e($_POST['nombres'] ?? ''); ?>">
    </label>
    <label>Correo
        <input type="email" name="correo" required maxlength="100" value="<?php echo e($_POST['correo'] ?? ''); ?>">
    </label>
    <label>Contraseña
        <input type="password" name="clave" required minlength="4">
    </label>
    <label>Tipo de cliente
        <select name="tipo_usuario" required>
            <option value="">— Elige —</option>
            <option value="comprador" <?php echo (($_POST['tipo_usuario'] ?? '') === 'comprador') ? 'selected' : ''; ?>>Comprador</option>
            <option value="vendedor" <?php echo (($_POST['tipo_usuario'] ?? '') === 'vendedor') ? 'selected' : ''; ?>>Vendedor</option>
        </select>
    </label>
    <button class="btn" type="submit">Registrarme</button>
</form>

<?php require_once __DIR__ . '/includes/pie.php'; ?>
