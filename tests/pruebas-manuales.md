# Pruebas manuales

Ejecuta estas comprobaciones en XAMPP y anota el resultado observado. No marques una prueba como aprobada sin realizarla.

| N.º | Prueba | Resultado esperado | Resultado observado |
|---|---|---|---|
| 1 | Importar `database/tecnostock.sql` y crear la cuenta de demostración según README | Tablas y usuario creados sin errores | Pendiente |
| 2 | Iniciar sesión con correo y contraseña de demostración | Se abre la vista de productos | Pendiente |
| 3 | Intentar iniciar con contraseña incorrecta | Mensaje general; no entra al sistema | Pendiente |
| 4 | Crear producto con código, nombre, categoría, precio, stock y mínimo válidos | Se guarda y aparece en listado | Pendiente |
| 5 | Crear otro producto con código duplicado | Se rechaza el duplicado | Pendiente |
| 6 | Buscar por nombre, código y categoría | Aparecen las coincidencias | Pendiente |
| 7 | Editar precio y descripción de producto | Los datos se actualizan | Pendiente |
| 8 | Registrar entrada de 5 unidades | El stock sube en 5 y se crea movimiento | Pendiente |
| 9 | Registrar salida dentro del stock disponible | El stock baja y se crea movimiento | Pendiente |
| 10 | Registrar salida mayor que stock disponible | Se rechaza y el stock no cambia | Pendiente |
| 11 | Probar cantidad 0, precio negativo y stock mínimo negativo | La validación rechaza los datos | Pendiente |
| 12 | Dejar stock actual menor que el mínimo | El catálogo muestra «Stock bajo» | Pendiente |
| 13 | Desactivar producto | Desaparece de catálogo activo, historial persiste | Pendiente |
| 14 | Revisar movimiento registrado | Incluye fecha, tipo, cantidad, producto y responsable | Pendiente |
| 15 | Acceder sin iniciar sesión a una página interna | Redirige al inicio de sesión | Pendiente |
