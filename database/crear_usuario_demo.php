<?php
// Permite crear de manera segura la cuenta inicial desde la terminal.
// Uso: desde la carpeta del proyecto, ejecuta php database/crear_usuario_demo.php
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Ejecuta este archivo desde la terminal, no desde el navegador.\n");
}

require_once __DIR__ . '/../config/database.php';

$correo = 'inventario@tecnostock.local';
$consulta = $pdo->prepare('SELECT id_usuario FROM usuarios WHERE correo = ?');
$consulta->execute([$correo]);

if (!$consulta->fetch()) {
    $clave = password_hash('TecnoStock2026!', PASSWORD_DEFAULT);
    $insertar = $pdo->prepare('INSERT INTO usuarios (nombre, correo, clave, estado) VALUES (?, ?, ?, ?)');
    $insertar->execute(['Encargado de inventario', $correo, $clave, 'activo']);
    echo "Cuenta creada. Correo: {$correo} | Contraseña temporal: TecnoStock2026!\nCambia la contraseña antes de usar datos reales.\n";
} else {
    echo "La cuenta ya existe: {$correo}\n";
}
