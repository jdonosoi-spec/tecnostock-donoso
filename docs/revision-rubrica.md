# Guía general del sistema TecnoStock

## Organización de carpetas

- `config/`: conexión PDO a MySQL.
- `database/`: tablas y creación de una cuenta inicial.
- `includes/`: funciones de sesión, validación de formularios y elementos comunes de pantalla.
- `public/`: páginas de acceso y administración, hojas de estilo y JavaScript.
- `tests/`: lista de comprobaciones manuales.

## Flujo de inventario

1. El usuario inicia sesión.
2. Crea categorías y registra productos.
3. Los productos se pueden consultar, buscar, editar y desactivar.
4. Los cambios de existencias se registran como movimientos de entrada o salida.
5. Al guardar un movimiento, el sistema actualiza el stock y conserva el registro asociado al usuario.

## Recomendaciones de uso

- Mantén los datos de conexión en `config/database.php` de acuerdo con tu instalación local.
- Cambia la contraseña temporal de la cuenta inicial antes de cargar información real.
- Ejecuta las comprobaciones de `tests/pruebas-manuales.md` después de importar la base de datos.
- La aplicación está preparada para aprendizaje y uso local; no publiques la configuración de XAMPP directamente en internet.
