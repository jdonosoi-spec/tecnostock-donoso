<?php
/** Conexión PDO para instalación local con XAMPP. */
$host = '127.0.0.1';
$baseDatos = 'tecnostock';
$usuario = 'root';
$contrasena = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$baseDatos};charset=utf8mb4",
        $usuario,
        $contrasena,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $error) {
    http_response_code(500);
    exit('No se pudo conectar con MySQL. Revisa config/database.php y confirma que MySQL esté iniciado.');
}
