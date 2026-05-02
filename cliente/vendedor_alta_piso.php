<?php
$titulo_pagina = 'Alta de piso (vendedor)';
require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/../includes/util.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
requerir_vendedor();
require_once __DIR__ . '/../includes/cabecera_cliente.php';

$mensaje = '';
$error = '';
$uid = (int) $_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $calle = trim($_POST['calle'] ?? '');
    $numero = (int) ($_POST['numero'] ?? 0);
    $piso = (int) ($_POST['piso'] ?? 0);
    $puerta = trim($_POST['puerta'] ?? '');
    $cp = (int) ($_POST['cp'] ?? 0);
    $metros = (int) ($_POST['metros'] ?? 0);
    $zona = trim($_POST['zona'] ?? '');
    $precio = (float) ($_POST['precio'] ?? 0);

    $imagen_nombre = 'sin_foto.svg';
    if (!empty($_FILES['imagen']['name']) && is_uploaded_file($_FILES['imagen']['tmp_name'])) {
        $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $permitidas, true)) {
            $imagen_nombre = 'uploads/piso_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $dest = __DIR__ . '/../' . $imagen_nombre;
            if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $dest)) {
                $error = 'No se pudo guardar la imagen.';
            }
        } else {
            $error = 'Imagen no válida.';
        }
    }

    if ($error === '' && ($calle === '' || $puerta === '' || $cp <= 0 || $metros <= 0 || $precio <= 0)) {
        $error = 'Revisa los campos obligatorios.';
    }

    if ($error === '') {
        $con = obtener_conexion();
        $stmt = $con->prepare('INSERT INTO pisos (calle, numero, piso, puerta, cp, metros, zona, precio, imagen, usuario_id, vendido)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)');
        $stmt->bind_param('siiisiisdsi', $calle, $numero, $piso, $puerta, $cp, $metros, $zona, $precio, $imagen_nombre, $uid);
        if ($stmt->execute()) {
            $mensaje = 'Piso dado de alta. Código: ' . $con->insert_id;
        } else {
            $error = 'Error al guardar.';
        }
        $stmt->close();
    }
}
?>

<h1>Dar de alta un piso</h1>
<p><a href="index.php">&laquo; Mi zona</a></p>

<?php if ($mensaje !== ''): ?><p class="mensaje mensaje-ok"><?php echo e($mensaje); ?></p><?php endif; ?>
<?php if ($error !== ''): ?><p class="mensaje mensaje-error"><?php echo e($error); ?></p><?php endif; ?>

<form class="formulario" method="post" enctype="multipart/form-data" style="max-width:520px">
    <label>Calle <input type="text" name="calle" required maxlength="40" value="<?php echo e($_POST['calle'] ?? ''); ?>"></label>
    <label>Número <input type="number" name="numero" required value="<?php echo e($_POST['numero'] ?? ''); ?>"></label>
    <label>Piso <input type="number" name="piso" required value="<?php echo e($_POST['piso'] ?? ''); ?>"></label>
    <label>Puerta <input type="text" name="puerta" required maxlength="5" value="<?php echo e($_POST['puerta'] ?? ''); ?>"></label>
    <label>CP <input type="number" name="cp" required value="<?php echo e($_POST['cp'] ?? ''); ?>"></label>
    <label>Metros <input type="number" name="metros" required value="<?php echo e($_POST['metros'] ?? ''); ?>"></label>
    <label>Zona <input type="text" name="zona" maxlength="15" value="<?php echo e($_POST['zona'] ?? ''); ?>"></label>
    <label>Precio (€) <input type="number" step="0.01" name="precio" required value="<?php echo e($_POST['precio'] ?? ''); ?>"></label>
    <label>Imagen (opcional) <input type="file" name="imagen" accept="image/*"></label>
    <button class="btn" type="submit">Publicar piso</button>
</form>

<?php require_once __DIR__ . '/../includes/pie_cliente.php'; ?>
