<?php
$titulo_pagina = 'Modificar piso';
require_once __DIR__ . '/../includes/conexion.php';
require_once __DIR__ . '/../includes/util.php';
require_once __DIR__ . '/../includes/cabecera_admin.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$con = obtener_conexion();
$stmt = $con->prepare('SELECT * FROM pisos WHERE Codigo_piso = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$p) {
    redirigir('pisos_listar.php');
}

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
    $vendido = isset($_POST['vendido']) ? 1 : 0;
    $usuario_id = ($_POST['usuario_id'] ?? '') === '' ? null : (int) $_POST['usuario_id'];

    $imagen_db = $p['imagen'];
    if (!empty($_FILES['imagen']['name']) && is_uploaded_file($_FILES['imagen']['tmp_name'])) {
        $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $permitidas, true)) {
            $imagen_db = 'uploads/piso_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $dest = __DIR__ . '/../' . $imagen_db;
            if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $dest)) {
                $error = 'No se pudo subir la imagen.';
                $imagen_db = $p['imagen'];
            }
        } else {
            $error = 'Formato de imagen no permitido.';
        }
    }

    if ($error === '' && ($calle === '' || $puerta === '' || $cp <= 0 || $metros <= 0 || $precio <= 0)) {
        $error = 'Revisa los datos obligatorios.';
    }

    if ($error === '') {
        if ($usuario_id !== null && $usuario_id > 0) {
            $st = $con->prepare('UPDATE pisos SET calle=?, numero=?, piso=?, puerta=?, cp=?, metros=?, zona=?, precio=?, imagen=?, usuario_id=?, vendido=? WHERE Codigo_piso=?');
            $st->bind_param('siiisiisdsiii', $calle, $numero, $piso, $puerta, $cp, $metros, $zona, $precio, $imagen_db, $usuario_id, $vendido, $id);
        } else {
            $st = $con->prepare('UPDATE pisos SET calle=?, numero=?, piso=?, puerta=?, cp=?, metros=?, zona=?, precio=?, imagen=?, usuario_id=NULL, vendido=? WHERE Codigo_piso=?');
            $st->bind_param('siiisiisdsii', $calle, $numero, $piso, $puerta, $cp, $metros, $zona, $precio, $imagen_db, $vendido, $id);
        }
        if ($st->execute()) {
            $mensaje = 'Piso actualizado.';
            $p = array_merge($p, [
                'calle' => $calle, 'numero' => $numero, 'piso' => $piso, 'puerta' => $puerta,
                'cp' => $cp, 'metros' => $metros, 'zona' => $zona, 'precio' => $precio,
                'imagen' => $imagen_db, 'vendido' => $vendido, 'usuario_id' => $usuario_id,
            ]);
        } else {
            $error = 'Error al guardar.';
        }
        $st->close();
    }
}

$vendedores = $con->query("SELECT usuario_id, nombres FROM usuario WHERE tipo_usuario = 'vendedor' ORDER BY nombres");
?>

<h1>Modificar piso <?php echo (int) $p['Codigo_piso']; ?></h1>
<p><a href="pisos_listar.php">&laquo; Listado</a></p>

<?php if ($mensaje !== ''): ?><p class="mensaje mensaje-ok"><?php echo e($mensaje); ?></p><?php endif; ?>
<?php if ($error !== ''): ?><p class="mensaje mensaje-error"><?php echo e($error); ?></p><?php endif; ?>

<form class="formulario" method="post" enctype="multipart/form-data" style="max-width:520px">
    <label>Calle <input type="text" name="calle" required maxlength="40" value="<?php echo e($p['calle']); ?>"></label>
    <label>Número <input type="number" name="numero" required value="<?php echo (int) $p['numero']; ?>"></label>
    <label>Piso <input type="number" name="piso" required value="<?php echo (int) $p['piso']; ?>"></label>
    <label>Puerta <input type="text" name="puerta" required maxlength="5" value="<?php echo e($p['puerta']); ?>"></label>
    <label>CP <input type="number" name="cp" required value="<?php echo (int) $p['cp']; ?>"></label>
    <label>Metros <input type="number" name="metros" required value="<?php echo (int) $p['metros']; ?>"></label>
    <label>Zona <input type="text" name="zona" maxlength="15" value="<?php echo e($p['zona'] ?? ''); ?>"></label>
    <label>Precio <input type="number" step="0.01" name="precio" required value="<?php echo e($p['precio']); ?>"></label>
    <label>Nueva imagen (opcional) <input type="file" name="imagen" accept="image/*"></label>
    <label><input type="checkbox" name="vendido" value="1" <?php echo (int) $p['vendido'] === 1 ? 'checked' : ''; ?>> Marcado como vendido</label>
    <label>Vendedor
        <select name="usuario_id">
            <option value="">— Ninguno —</option>
            <?php while ($v = $vendedores->fetch_assoc()): ?>
                <option value="<?php echo (int) $v['usuario_id']; ?>" <?php echo (int) ($p['usuario_id'] ?? 0) === (int) $v['usuario_id'] ? 'selected' : ''; ?>><?php echo e($v['nombres']); ?></option>
            <?php endwhile; ?>
        </select>
    </label>
    <button class="btn" type="submit">Guardar</button>
</form>

<?php require_once __DIR__ . '/../includes/pie_admin.php'; ?>
