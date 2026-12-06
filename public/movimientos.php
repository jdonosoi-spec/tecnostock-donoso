<?php
require_once __DIR__ . '/../includes/vista.php';
require_once __DIR__ . '/../config/database.php';
exigirSesion();

$seleccionado = filter_input(INPUT_GET, 'producto', FILTER_VALIDATE_INT) ?: 0;
$productos = $pdo->query("SELECT id_producto,codigo,nombre,stock_actual FROM productos WHERE estado='activo' ORDER BY nombre")->fetchAll();
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarTokenFormulario();
    $productoId = filter_var($_POST['id_producto'] ?? null, FILTER_VALIDATE_INT);
    $tipo = $_POST['tipo'] ?? '';
    $cantidad = filter_var($_POST['cantidad'] ?? null, FILTER_VALIDATE_INT);
    $observacion = trim($_POST['observacion'] ?? '');

    if (!$productoId || $productoId < 1) $errores[] = 'Selecciona un producto.';
    if (!in_array($tipo, ['entrada', 'salida'], true)) $errores[] = 'Selecciona entrada o salida.';
    if ($cantidad === false || $cantidad < 1) $errores[] = 'La cantidad debe ser un entero mayor que cero.';
    if (function_exists('mb_strlen') && mb_strlen($observacion) > 255) $errores[] = 'La observación debe tener hasta 255 caracteres.';

    if (!$errores) {
        try {
            $pdo->beginTransaction();
            $bloqueo = $pdo->prepare("SELECT stock_actual FROM productos WHERE id_producto=? AND estado='activo' FOR UPDATE");
            $bloqueo->execute([$productoId]);
            $fila = $bloqueo->fetch();

            if (!$fila) throw new DomainException('El producto no está activo.');

            $stock = (int)$fila['stock_actual'];
            if ($tipo === 'salida' && $cantidad > $stock) throw new DomainException('No hay suficiente stock para registrar esa salida.');

            $nuevo = $tipo === 'entrada' ? $stock + $cantidad : $stock - $cantidad;
            if ($nuevo < 0) throw new DomainException('El movimiento no puede dejar el stock bajo cero.');
            if ($nuevo > 4294967295) throw new DomainException('El stock resultante supera el máximo permitido.');

            $actualizar = $pdo->prepare('UPDATE productos SET stock_actual=? WHERE id_producto=?');
            $actualizar->execute([$nuevo, $productoId]);

            $insertar = $pdo->prepare('INSERT INTO movimientos (tipo,cantidad,observacion,id_producto,id_usuario) VALUES (?,?,?,?,?)');
            $insertar->execute([$tipo, $cantidad, $observacion ?: null, $productoId, $_SESSION['usuario']['id']]);

            $pdo->commit();
            mensaje('Movimiento registrado y stock actualizado.', 'exito');
            header('Location: movimientos.php');
            exit;
        } catch (DomainException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errores[] = $e->getMessage();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errores[] = 'No se pudo guardar el movimiento. Inténtalo nuevamente.';
        }
    }
}

$historial = $pdo->query('SELECT m.*,p.nombre AS producto,p.codigo,u.nombre AS responsable FROM movimientos m JOIN productos p ON p.id_producto=m.id_producto JOIN usuarios u ON u.id_usuario=m.id_usuario ORDER BY m.fecha_hora DESC,m.id_movimiento DESC LIMIT 100')->fetchAll();
encabezado('Movimientos');
?>
<div class="encabezado-pagina"><div><span class="eyebrow">ENTRADAS Y SALIDAS</span><h1>Movimientos</h1><p>Cada cambio queda anotado para mantener el stock claro.</p></div></div>
<?php mostrarMensaje(); ?>
<?php if ($errores): ?><div class="aviso aviso-error"><strong>No se registró el movimiento:</strong><ul><?php foreach ($errores as $e): ?><li><?= escapar($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="dos-columnas movimiento-layout"><form class="panel formulario" method="post"><h2>Registrar movimiento</h2><p class="texto-suave">El stock se actualizará al guardar.</p><input type="hidden" name="token_formulario" value="<?= escapar(tokenFormulario()) ?>"><label>Producto *<select name="id_producto" required><option value="">Selecciona un producto</option><?php foreach($productos as $p): ?><option value="<?= (int)$p['id_producto'] ?>" <?= ((int)($productoId ?? $seleccionado) === (int)$p['id_producto']) ? 'selected' : '' ?>><?= escapar($p['nombre']) ?> · <?= escapar($p['codigo']) ?> (stock: <?= (int)$p['stock_actual'] ?>)</option><?php endforeach; ?></select></label><label>Tipo de movimiento *<select name="tipo" required><option value="">Selecciona</option><option value="entrada" <?= ($_POST['tipo'] ?? '') === 'entrada' ? 'selected' : '' ?>>Entrada — suma al stock</option><option value="salida" <?= ($_POST['tipo'] ?? '') === 'salida' ? 'selected' : '' ?>>Salida — resta del stock</option></select></label><label>Cantidad *<input type="number" name="cantidad" min="1" step="1" required value="<?= escapar((string)($_POST['cantidad'] ?? '')) ?>"></label><label>Observación<textarea name="observacion" maxlength="255" rows="3" placeholder="Ej. Reposición de proveedor"><?= escapar($_POST['observacion'] ?? '') ?></textarea></label><button class="boton boton-principal">Guardar movimiento</button></form>
<section class="panel"><div class="panel-titulo"><div><h2>Últimos movimientos</h2><small>Mostramos hasta 100 registros recientes.</small></div></div><?php if(!$historial): ?><div class="vacio"><h3>Aún no hay movimientos</h3><p>Al registrar una entrada o salida, aparecerá aquí.</p></div><?php else: ?><div class="lista-movimientos"><?php foreach($historial as $m): ?><article><span class="mov-icono <?= $m['tipo']==='entrada'?'mov-entrada':'mov-salida' ?>"><?= $m['tipo']==='entrada'?'↓':'↑' ?></span><div class="mov-detalle"><strong><?= escapar($m['producto']) ?></strong><small><?= escapar($m['codigo']) ?> · <?= escapar($m['responsable']) ?> · <?= date('d/m/Y H:i',strtotime($m['fecha_hora'])) ?></small><?php if($m['observacion']): ?><small><?= escapar($m['observacion']) ?></small><?php endif; ?></div><strong class="mov-cantidad <?= $m['tipo']==='entrada'?'texto-verde':'texto-coral' ?>"><?= $m['tipo']==='entrada'?'+':'−' ?><?= (int)$m['cantidad'] ?></strong></article><?php endforeach; ?></div><?php endif; ?></section></div>
<?php pie(); ?>
