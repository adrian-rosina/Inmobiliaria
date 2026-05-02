<?php
$titulo_pagina = 'Alta piso';
require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/../includes/util.php';
require_once __DIR__ . '/../includes/cabecera_admin.php';

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $calle = trim($_POST['calle'] ?? '');
    $numero = (int) ($_POST['numero'] ?? 0);
    $piso = (int) ($_POST['piso'] ?? 0);
    $puerta = trim($_POST['puerta'] ?? '');
    $cp = (int) ($_POST['cp'] ?? 0);
    $metros = (int) ($_POST['metros'] ?? 0);
    $zona = trim($_POST['zona'] ?? '');
    $precio = (float) ($_POST['precio'] ?? 0);
    $usuario_id = ($_POST['usuario_id'] ?? '') === '' ? null : (int) $_POST['usuario_id'];

    $imagen_nombre = 'sin_foto.svg';
    if (!empty($_FILES['imagen']['name']) && is_uploaded_file($_FILES['imagen']['tmp_name'])) {
        $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $permitidas, true)) {
            $imagen_nombre = 'uploads/piso_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $dest = __DIR__ . '/../' . $imagen_nombre;
            if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $dest)) {
                $error = 'No se pudo subir la imagen.';
            }
        } else {
            $error = 'Formato de imagen no permitido.';
        }
    }

    if ($error === '' && ($calle === '' || $puerta === '' || $cp <= 0 || $metros <= 0 || $precio <= 0)) {
        $error = 'Revisa calle, puerta, CP, metros y precio.';
    }

    if ($error === '') {
        $con = obtener_conexion();
        if ($usuario_id !== null && $usuario_id > 0) {
            $stmt = $con->prepare('INSERT INTO pisos (calle, numero, piso, puerta, cp, metros, zona, precio, imagen, usuario_id, vendido)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)');
            $stmt->bind_param('siiisiisdsi', $calle, $numero, $piso, $puerta, $cp, $metros, $zona, $precio, $imagen_nombre, $usuario_id);
        } else {
            $stmt = $con->prepare('INSERT INTO pisos (calle, numero, piso, puerta, cp, metros, zona, precio, imagen, usuario_id, vendido)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NULL, 0)');
            $stmt->bind_param('siiisiisds', $calle, $numero, $piso, $puerta, $cp, $metros, $zona, $precio, $imagen_nombre);
        }
        if ($stmt->execute()) {
            $mensaje = 'Piso creado. Código: ' . $con->insert_id;
        } else {
            $error = 'Error al guardar el piso.';
        }
        $stmt->close();
    }
}

$con = obtener_conexion();
$vendedores = $con->query("SELECT usuario_id, nombres, correo FROM usuario WHERE tipo_usuario = 'vendedor' ORDER BY nombres");
?>

<h1>Alta de piso</h1>
<p><a href="pisos_listar.php">&laquo; Listado</a></p>

<?php if ($mensaje !== ''): ?><p class="mensaje mensaje-ok"><?php echo e($mensaje); ?></p><?php endif; ?>
<?php if ($error !== ''): ?><p class="mensaje mensaje-error"><?php echo e($error); ?></p><?php endif; ?>

<form class="formulario" method="post" enctype="multipart/form-data" style="max-width:520px">
    <label>Calle <input type="text" name="calle" required maxlength="40" value="<?php echo e($_POST['calle'] ?? ''); ?>"></label>
    <label>Número <input type="number" name="numero" required value="<?php echo e($_POST['numero'] ?? ''); ?>"></label>
    <label>Piso (planta) <input type="number" name="piso" required value="<?php echo e($_POST['piso'] ?? ''); ?>"></label>
    <label>Puerta <input type="text" name="puerta" required maxlength="5" value="<?php echo e($_POST['puerta'] ?? ''); ?>"></label>
    <label>CP <input type="number" name="cp" required value="<?php echo e($_POST['cp'] ?? ''); ?>"></label>
    <label>Metros <input type="number" name="metros" required value="<?php echo e($_POST['metros'] ?? ''); ?>"></label>
    <label>Zona <input type="text" name="zona" maxlength="15" value="<?php echo e($_POST['zona'] ?? ''); ?>"></label>
    <label>Precio (€) <input type="number" step="0.01" name="precio" required value="<?php echo e($_POST['precio'] ?? ''); ?>"></label>
    <label>Imagen (opcional) <input type="file" name="imagen" accept="image/*"></label>
    <label>Vendedor (opcional)
        <select name="usuario_id">
            <option value="">— Ninguno —</option>
            <?php while ($v = $vendedores->fetch_assoc()): ?>
                <option value="<?php echo (int) $v['usuario_id']; ?>"><?php echo e($v['nombres'] . ' (' . $v['correo'] . ')'); ?></option>
            <?php endwhile; ?>
        </select>
    </label>
    <button class="btn" type="submit">Guardar</button>
</form>

<?php require_once __DIR__ . '/../includes/pie_admin.php'; ?>
