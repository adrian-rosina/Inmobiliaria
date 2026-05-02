<?php
$titulo_pagina = 'Modificar usuario';
require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/../includes/util.php';
require_once __DIR__ . '/../includes/cabecera_admin.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$con = obtener_conexion();
$stmt = $con->prepare('SELECT usuario_id, nombres, correo, tipo_usuario FROM usuario WHERE usuario_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$u) {
    redirigir('usuarios_listar.php');
}

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombres = trim($_POST['nombres'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $tipo = $_POST['tipo_usuario'] ?? '';
    $nueva_clave = trim($_POST['nueva_clave'] ?? '');

    if ($nombres === '' || $correo === '' || !in_array($tipo, ['administrador', 'comprador', 'vendedor'], true)) {
        $error = 'Datos no válidos.';
    } else {
        if ($nueva_clave !== '') {
            if (strlen($nueva_clave) < 4) {
                $error = 'La nueva contraseña debe tener al menos 4 caracteres.';
            } else {
                $hash = password_hash($nueva_clave, PASSWORD_DEFAULT);
                $st = $con->prepare('UPDATE usuario SET nombres=?, correo=?, tipo_usuario=?, clave=? WHERE usuario_id=?');
                $st->bind_param('ssssi', $nombres, $correo, $tipo, $hash, $id);
                if ($st->execute()) {
                    $mensaje = 'Usuario actualizado.';
                    $u['nombres'] = $nombres;
                    $u['correo'] = $correo;
                    $u['tipo_usuario'] = $tipo;
                } else {
                    $error = $con->errno === 1062 ? 'Correo duplicado.' : 'Error al guardar.';
                }
                $st->close();
            }
        } else {
            $st = $con->prepare('UPDATE usuario SET nombres=?, correo=?, tipo_usuario=? WHERE usuario_id=?');
            $st->bind_param('sssi', $nombres, $correo, $tipo, $id);
            if ($st->execute()) {
                $mensaje = 'Usuario actualizado.';
                $u['nombres'] = $nombres;
                $u['correo'] = $correo;
                $u['tipo_usuario'] = $tipo;
            } else {
                $error = $con->errno === 1062 ? 'Correo duplicado.' : 'Error al guardar.';
            }
            $st->close();
        }
    }
}
?>

<h1>Modificar usuario</h1>
<p><a href="usuarios_listar.php">&laquo; Listado</a></p>

<?php if ($mensaje !== ''): ?><p class="mensaje mensaje-ok"><?php echo e($mensaje); ?></p><?php endif; ?>
<?php if ($error !== ''): ?><p class="mensaje mensaje-error"><?php echo e($error); ?></p><?php endif; ?>

<form class="formulario" method="post">
    <label>Nombre <input type="text" name="nombres" required maxlength="35" value="<?php echo e($u['nombres']); ?>"></label>
    <label>Correo <input type="email" name="correo" required maxlength="100" value="<?php echo e($u['correo']); ?>"></label>
    <label>Nueva contraseña (opcional) <input type="password" name="nueva_clave" minlength="4" placeholder="Dejar vacío para no cambiar"></label>
    <label>Tipo
        <select name="tipo_usuario" required>
            <?php foreach (['comprador', 'vendedor', 'administrador'] as $t): ?>
                <option value="<?php echo e($t); ?>" <?php echo $u['tipo_usuario'] === $t ? 'selected' : ''; ?>><?php echo e($t); ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button class="btn" type="submit">Guardar cambios</button>
</form>

<?php require_once __DIR__ . '/../includes/pie_admin.php'; ?>
