<?php
require_once __DIR__ . '/../includes/vista.php';
require_once __DIR__ . '/../config/database.php';
exigirSesion();
$buscar = trim($_GET['buscar'] ?? '');
$sql = "SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON c.id_categoria = p.id_categoria WHERE p.estado = 'activo'";
$valores = [];
if ($buscar !== '') {
    $sql .= ' AND (p.nombre LIKE ? OR p.codigo LIKE ? OR c.nombre LIKE ?)';
    $termino = '%' . $buscar . '%';
    array_push($valores, $termino, $termino, $termino);
}
$sql .= ' ORDER BY p.nombre';
$consulta = $pdo->prepare($sql);
$consulta->execute($valores);
$productos = $consulta->fetchAll();
$conteos = $pdo->query("SELECT COUNT(*) AS total, SUM(CASE WHEN stock_actual < stock_minimo THEN 1 ELSE 0 END) AS bajos FROM productos WHERE estado = 'activo'")->fetch();
encabezado('Productos'); ?>
<div class="encabezado-pagina"><div><span class="eyebrow">TU CATÁLOGO</span><h1>Productos</h1><p>Una vista clara de lo que tienes y lo que necesitas reponer.</p></div><a class="boton boton-principal" href="producto.php">＋ Nuevo producto</a></div>
<?php mostrarMensaje(); ?>
<div class="resumen"><article class="tarjeta-resumen"><span class="resumen-icono lila">▦</span><div><small>PRODUCTOS ACTIVOS</small><strong><?= (int)$conteos['total'] ?></strong></div></article><article class="tarjeta-resumen"><span class="resumen-icono coral">!</span><div><small>POR REVISAR</small><strong><?= (int)$conteos['bajos'] ?></strong></div></article></div>
<form class="busqueda" method="get"><label class="solo-lectura" for="buscar">Buscar producto</label><span>⌕</span><input id="buscar" type="search" name="buscar" placeholder="Busca por nombre, código o categoría..." value="<?= escapar($buscar) ?>"><button class="boton boton-claro">Buscar</button></form>
<section class="panel"><div class="panel-titulo"><h2>Catálogo actual</h2><span><?= count($productos) ?> resultado(s)</span></div>
<?php if (!$productos): ?><div class="vacio"><span>▦</span><h3>No encontramos productos</h3><p>Prueba otra búsqueda o agrega el primer producto.</p><a href="producto.php">Agregar producto</a></div>
<?php else: ?><div class="tabla-contenedor"><table><thead><tr><th>PRODUCTO</th><th>CATEGORÍA</th><th>PRECIO</th><th>STOCK</th><th>ESTADO</th><th>ACCIONES</th></tr></thead><tbody>
<?php foreach ($productos as $producto): $bajo = (int)$producto['stock_actual'] < (int)$producto['stock_minimo']; ?><tr><td><strong><?= escapar($producto['nombre']) ?></strong><small class="codigo">Código: <?= escapar($producto['codigo']) ?></small></td><td><?= escapar($producto['categoria']) ?></td><td>$<?= number_format((float)$producto['precio'], 0, ',', '.') ?></td><td><strong><?= (int)$producto['stock_actual'] ?></strong><small class="codigo">Mínimo: <?= (int)$producto['stock_minimo'] ?></small></td><td><span class="etiqueta <?= $bajo ? 'etiqueta-bajo' : 'etiqueta-ok' ?>"><?= $bajo ? 'Stock bajo' : 'En orden' ?></span></td><td><a class="accion" href="producto.php?id=<?= (int)$producto['id_producto'] ?>">Editar</a><a class="accion" href="movimientos.php?producto=<?= (int)$producto['id_producto'] ?>">Movimiento</a></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<?php pie(); ?>
