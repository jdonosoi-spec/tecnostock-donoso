<?php
require_once __DIR__ . '/funciones.php';
function encabezado(string $titulo): void
{
    $logueado = usuarioAutenticado();
    ?>
    <!doctype html>
    <html lang="es">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?= escapar($titulo) ?> | TecnoStock</title>
      <link rel="stylesheet" href="assets/estilos.css">
      <script src="assets/app.js" defer></script>
    </head>
    <body>
    <header class="barra">
      <a class="marca" href="<?= $logueado ? 'index.php' : 'login.php' ?>"><span class="marca-icono">T</span><span>TecnoStock<small>control simple, stock claro</small></span></a>
      <?php if ($logueado): ?>
      <nav aria-label="Navegación principal">
        <a href="index.php">Productos</a><a href="categorias.php">Categorías</a><a href="movimientos.php">Movimientos</a>
      </nav>
      <div class="usuario-nav"><?= escapar($_SESSION['usuario']['nombre']) ?><a class="salir" href="logout.php">Salir</a></div>
      <?php endif; ?>
    </header>
    <main class="contenedor">
    <?php
}
function pie(): void
{
    echo '</main><footer class="pie">TecnoStock · Inventario para el día a día</footer></body></html>';
}
