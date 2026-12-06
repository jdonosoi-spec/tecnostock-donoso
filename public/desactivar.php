<?php
require_once __DIR__ . '/../includes/funciones.php';
require_once __DIR__ . '/../config/database.php';
exigirSesion();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
validarTokenFormulario();
$id = filter_var($_POST['id_producto'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) { mensaje('Producto no válido.', 'error'); header('Location: index.php'); exit; }
$consulta = $pdo->prepare("UPDATE productos SET estado = 'inactivo' WHERE id_producto = ? AND estado = 'activo'");
$consulta->execute([$id]);
mensaje($consulta->rowCount() ? 'Producto desactivado; su historial se conserva.' : 'No se encontró el producto.', $consulta->rowCount() ? 'exito' : 'error');
header('Location: index.php'); exit;
