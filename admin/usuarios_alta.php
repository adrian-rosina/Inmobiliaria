<?php
$titulo_pagina = 'Alta usuario';
require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/../includes/util.php';
require_once __DIR__ . '/../includes/cabecera_admin.php';

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombres = trim($_POST['nombres'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $clave = $_POST['clave'] ?? '';
    $tipo = $_POST['tipo_usuario'] ?? '';

    if ($nombres === '' || $correo === '' || strlen($clave) < 4) {
        $error = 'Rellena todos los campos (contraseña mín. 4 caracteres).';
    } elseif (!in_array($tipo, ['administrador', 'comprador', 'vendedor'], true)) {
        $error = 'Tipo de usuario no válido.';
    } else {
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $con = obtener_conexion();
        $stmt = $con->prepare('INSERT INTO usuario (nombres, correo, clave, tipo_usuario) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $nombres, $correo, $hash, $tipo);
        if ($stmt->execute()) {
            $mensaje = 'Usuario creado correctamente.';
        } else {
            $error = $con->errno === 1062 ? 'Correo duplicado.' : 'Error al guardar.';
        }
        $stmt->close();
    }
}
?>

<h1>Alta de usuario</h1>
<p><a href="usuarios_listar.php">&laquo; Listado</a></p>

<?php if ($mensaje !== ''): ?><p class="mensaje mensaje-ok"><?php echo e($mensaje); ?></p><?php endif; ?>
<?php if ($error !== ''): ?><p class="mensaje mensaje-error"><?php echo e($error); ?></p><?php endif; ?>

<form class="formulario" method="post">
    <label>Nombre <input type="text" name="nombres" required maxlength="35" value="<?php echo e($_POST['nombres'] ?? ''); ?>"></label>
    <label>Correo <input type="email" name="correo" required maxlength="100" value="<?php echo e($_POST['correo'] ?? ''); ?>"></label>
    <label>Contraseña <input type="password" name="clave" required minlength="4"></label>
    <label>Tipo
        <select name="tipo_usuario" required>
            <option value="comprador">Comprador</option>
            <option value="vendedor">Vendedor</option>
            <option value="administrador">Administrador</option>
        </select>
    </label>
    <button class="btn" type="submit">Guardar</button>
</form>

<?php require_once __DIR__ . '/../includes/pie_admin.php'; ?>
