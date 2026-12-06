<?php
require_once __DIR__ . '/../includes/vista.php';
require_once __DIR__ . '/../config/database.php';
exigirSesion();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$producto = ['codigo'=>'','nombre'=>'','descripcion'=>'','precio'=>'','stock_actual'=>'0','stock_minimo'=>'0','id_categoria'=>''];

if ($id) {
    $consulta = $pdo->prepare('SELECT * FROM productos WHERE id_producto = ? AND estado = ?');
    $consulta->execute([$id, 'activo']);
    $producto = $consulta->fetch();
    if (!$producto) {
        mensaje('No encontramos ese producto activo.', 'error');
        header('Location: index.php');
        exit;
    }
}

$categorias = $pdo->query("SELECT id_categoria, nombre FROM categorias WHERE estado = 'activa' ORDER BY nombre")->fetchAll();
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarTokenFormulario();

    $codigo = trim($_POST['codigo'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = trim($_POST['precio'] ?? '');
    $stock = filter_var($_POST['stock_actual'] ?? null, FILTER_VALIDATE_INT);
    $minimo = filter_var($_POST['stock_minimo'] ?? null, FILTER_VALIDATE_INT);
    $categoria = filter_var($_POST['id_categoria'] ?? null, FILTER_VALIDATE_INT);

    if ($codigo === '' || (function_exists('mb_strlen') ? mb_strlen($codigo) : strlen($codigo)) > 40) $errores[] = 'El código es obligatorio y debe tener hasta 40 caracteres.';
    if ($nombre === '' || (function_exists('mb_strlen') ? mb_strlen($nombre) : strlen($nombre)) > 120) $errores[] = 'El nombre es obligatorio y debe tener hasta 120 caracteres.';
    if (!is_numeric($precio) || (float)$precio < 0 || !preg_match('/^\d{1,8}(\.\d{1,2})?$/', $precio)) $errores[] = 'El precio debe ser un número no negativo con hasta dos decimales.';
    if ($stock === false || $stock < 0) $errores[] = 'El stock actual debe ser un número entero igual o mayor que cero.';
    if ($minimo === false || $minimo < 0) $errores[] = 'El stock mínimo debe ser un número entero igual o mayor que cero.';
    if ($categoria === false || !$categoria) $errores[] = 'Selecciona una categoría.';

    if (!$errores) {
        $dup = $pdo->prepare('SELECT id_producto FROM productos WHERE codigo = ? AND id_producto <> ?');
        $dup->execute([$codigo, $id]);
        if ($dup->fetch()) $errores[] = 'Ya existe un producto con ese código.';

        $cat = $pdo->prepare("SELECT id_categoria FROM categorias WHERE id_categoria = ? AND estado = 'activa'");
        $cat->execute([$categoria]);
        if (!$cat->fetch()) $errores[] = 'La categoría seleccionada no está disponible.';
    }

    if (!$errores) {
        try {
            if ($id) {
                // Al editar no se modifica el stock directamente: los cambios deben pasar por movimientos.
                $actualizar = $pdo->prepare('UPDATE productos SET codigo=?, nombre=?, descripcion=?, precio=?, stock_minimo=?, id_categoria=? WHERE id_producto=?');
                $actualizar->execute([$codigo, $nombre, $descripcion ?: null, $precio, $minimo, $categoria, $id]);
                mensaje('Producto actualizado correctamente. Usa Movimientos para cambiar el stock.', 'exito');
            } else {
                $crear = $pdo->prepare('INSERT INTO productos (codigo,nombre,descripcion,precio,stock_actual,stock_minimo,id_categoria) VALUES (?,?,?,?,?,?,?)');
                $crear->execute([$codigo, $nombre, $descripcion ?: null, $precio, $stock, $minimo, $categoria]);
                mensaje('Producto registrado correctamente.', 'exito');
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $errores[] = 'No se pudo guardar. Revisa que el código no esté repetido.';
        }
    }

    $producto = array_merge($producto, $_POST);
}
encabezado($id ? 'Editar producto' : 'Nuevo producto');
?>
<div class="encabezado-pagina"><div><span class="eyebrow">CATÁLOGO</span><h1><?= $id ? 'Editar producto' : 'Nuevo producto' ?></h1><p>Completa los datos para mantener tu inventario al día.</p></div><a class="boton boton-claro" href="index.php">← Volver a productos</a></div>
<?php if ($errores): ?><div class="aviso aviso-error"><strong>Revisa estos datos:</strong><ul><?php foreach ($errores as $error): ?><li><?= escapar($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="panel formulario" method="post" data-validar>
<input type="hidden" name="token_formulario" value="<?= escapar(tokenFormulario()) ?>">
<div class="form-grid"><label>Código del producto *<input name="codigo" maxlength="40" required value="<?= escapar((string)$producto['codigo']) ?>" placeholder="Ej. CAB-001"></label>
<label>Nombre del producto *<input name="nombre" maxlength="120" required value="<?= escapar((string)$producto['nombre']) ?>" placeholder="Ej. Cable USB-C trenzado"></label>
<label>Categoría *<select name="id_categoria" required><option value="">Selecciona una categoría</option><?php foreach ($categorias as $cat): ?><option value="<?= (int)$cat['id_categoria'] ?>" <?= (string)$producto['id_categoria'] === (string)$cat['id_categoria'] ? 'selected' : '' ?>><?= escapar($cat['nombre']) ?></option><?php endforeach; ?></select></label>
<label>Precio (CLP) *<input type="number" name="precio" min="0" step="0.01" required value="<?= escapar((string)$producto['precio']) ?>" placeholder="0"></label>
<label>Stock actual *<input type="number" name="stock_actual" min="0" step="1" <?= $id ? 'readonly' : 'required' ?> value="<?= escapar((string)$producto['stock_actual']) ?>"></label>
<label>Stock mínimo *<input type="number" name="stock_minimo" min="0" step="1" required value="<?= escapar((string)$producto['stock_minimo']) ?>"></label>
<label class="completo">Descripción<textarea name="descripcion" rows="4" placeholder="Detalles útiles para reconocer este producto"><?= escapar((string)$producto['descripcion']) ?></textarea></label></div>
<div class="form-pie"><span>* Campos obligatorios</span><button class="boton boton-principal" type="submit">Guardar producto</button></div></form>
<?php if ($id): ?><form class="form-desactivar" method="post" action="desactivar.php" data-confirmar="¿Desactivar este producto? Se conservarán sus movimientos."><input type="hidden" name="token_formulario" value="<?= escapar(tokenFormulario()) ?>"><input type="hidden" name="id_producto" value="<?= $id ?>"><button class="boton boton-peligro">Desactivar producto</button><span>El producto dejará de aparecer en el catálogo activo.</span></form><?php endif; ?>
<?php pie(); ?>
