<?php
require_once __DIR__ . '/../includes/vista.php';
require_once __DIR__ . '/../config/database.php';
exigirSesion();
$categorias = $pdo->query('SELECT c.*, (SELECT COUNT(*) FROM productos p WHERE p.id_categoria=c.id_categoria AND p.estado=\'activo\') AS productos_activos FROM categorias c ORDER BY c.nombre')->fetchAll();
$errores=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    validarTokenFormulario(); $nombre=trim($_POST['nombre']??''); $descripcion=trim($_POST['descripcion']??'');
    if ($nombre==='' || mb_strlen($nombre)>80) $errores[]='El nombre es obligatorio y debe tener hasta 80 caracteres.';
    if (!$errores) {
        try { $stmt=$pdo->prepare('INSERT INTO categorias (nombre,descripcion) VALUES (?,?)'); $stmt->execute([$nombre,$descripcion?:null]); mensaje('Categoría creada.', 'exito'); header('Location: categorias.php'); exit; }
        catch(PDOException $e){$errores[]='Ya existe una categoría con ese nombre.';}
    }
}
encabezado('Categorías'); ?>
<div class="encabezado-pagina"><div><span class="eyebrow">ORGANIZA TU CATÁLOGO</span><h1>Categorías</h1><p>Clasifica los productos para encontrarlos fácilmente.</p></div></div><?php mostrarMensaje(); ?>
<?php if($errores): ?><div class="aviso aviso-error"><?php foreach($errores as $e): ?><div><?= escapar($e) ?></div><?php endforeach; ?></div><?php endif; ?>
<div class="dos-columnas"><form class="panel formulario" method="post"><h2>Nueva categoría</h2><input type="hidden" name="token_formulario" value="<?= escapar(tokenFormulario()) ?>"><label>Nombre *<input name="nombre" maxlength="80" required value="<?= escapar($_POST['nombre']??'') ?>" placeholder="Ej. Cargadores"></label><label>Descripción<textarea name="descripcion" rows="3" placeholder="¿Qué productos agrupa?"><?= escapar($_POST['descripcion']??'') ?></textarea></label><button class="boton boton-principal">Guardar categoría</button></form>
<section class="panel"><div class="panel-titulo"><h2>Mis categorías</h2><span><?= count($categorias) ?> en total</span></div><div class="lista-categorias"><?php foreach($categorias as $c): ?><article><span class="categoria-icono">◈</span><div><strong><?= escapar($c['nombre']) ?></strong><small><?= escapar($c['descripcion']??'Sin descripción') ?></small></div><span class="contador"><?= (int)$c['productos_activos'] ?> prod.</span></article><?php endforeach; ?><?php if(!$categorias): ?><p>Aún no hay categorías.</p><?php endif; ?></div></section></div>
<?php pie(); ?>
