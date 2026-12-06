# TecnoStock — Inventario sencillo

Julio Donoso - Sistemas de Información UTEM - Profesora Patricia Mellado

Aplicación web para administrar productos y controlar entradas y salidas de inventario. Está desarrollada para ejecutarse localmente con XAMPP, PHP 8 y MySQL.

## Instalación

1. Copia la carpeta en `C:\xampp\htdocs`.
2. Inicia Apache y MySQL desde XAMPP.
3. Importa `database/tecnostock.sql` desde phpMyAdmin.
4. Desde la terminal, dentro de la carpeta del proyecto, ejecuta:

```bash
php database/crear_usuario_demo.php
```

5. Abre en el navegador:

```text
http://localhost/lechugaitor-65990-clipete/
```

Si colocaste la carpeta con otro nombre, cambia el nombre final de la dirección.

## Cuenta de demostración

- Correo: `inventario@tecnostock.local`
- Contraseña temporal: `TecnoStock2026!`

Cambia esta contraseña antes de usar datos reales.

## Funciones

- Inicio de sesión seguro con contraseña cifrada.
- Registro, búsqueda, consulta y edición de productos.
- Desactivación sin eliminación física.
- Categorías y listado de catálogo.
- Entradas y salidas con transacción y bloqueo del registro.
- Historial con usuario responsable y fecha.
- Alerta visual para stock menor que el mínimo.

## Tecnologías

PHP 8, PDO, MySQL, HTML, CSS y JavaScript.

## Pruebas

Ejecuta las comprobaciones de `tests/pruebas-manuales.md` después de instalar el sistema.
