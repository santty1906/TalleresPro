# TalleresPro — Fase 4: Backend PHP, MySQL e integración funcional

Sistema web para un taller de reparación de vehículos. Los 11 módulos de la Fase 3 ahora guardan y leen
sus datos en **MySQL** usando **PHP** (extensión **MySQLi**), igual que en los laboratorios del curso.

## Cómo correrlo (XAMPP en Windows)
1. Abrir **XAMPP Control Panel** y pulsar *Start* en **Apache** y **MySQL**.
2. Copiar esta carpeta (`Fase 4`) a `C:\xampp\htdocs\` y renombrarla `talleres`.
3. Abrir `http://localhost/phpmyadmin` → pestaña **Importar** → elegir `database/schema.sql` → **Importar**.
   (Crea la base `talleres_pro`, las 13 tablas y los datos de ejemplo. Se hace una sola vez.)
4. Abrir `http://localhost/talleres/login.php`.

## Usuarios de prueba
Contraseña de todos: `Taller2026!`

| Rol | Correo | Aterriza en |
|---|---|---|
| Administrador | admin@talleres.test | Dashboard |
| Recepcionista | recepcion@talleres.test | Órdenes |
| Técnico | tecnico@talleres.test (también tecnico2@…) | Órdenes asignadas |
| Encargado de inventario | inventario@talleres.test | Inventario |
| Encargado administrativo | finanzas@talleres.test | Finanzas |
| (cuenta desactivada) | diana.vega@talleres.test | muestra "Cuenta desactivada…" |

## Cómo está hecho (para explicarlo)
- **Una página = un archivo `.php`.** Cada página arma su HTML en el servidor.
- `includes/conexion.php`: crea la conexión `new mysqli(...)` a la base `talleres_pro` (como `db_connect.php` del laboratorio).
- `includes/funciones.php`: funciones comunes (permisos por rol, formato de dinero y fechas, consultas, avisos).
- `includes/cabecera.php` y `includes/pie.php`: menú y encabezado que se repiten en todas las páginas (`include`).
- **Formularios** con `method="post"` y `$_POST`. El servidor **vuelve a validar** todo aunque el navegador ya lo haya revisado.
- **Consultas preparadas** (`prepare` + `bind_param`) para INSERT y UPDATE; `real_escape_string` en las búsquedas.
- **Sesión** (`$_SESSION`) para recordar quién inició sesión y su rol, y una **cookie** (`setcookie` / `$_COOKIE`) para la casilla "Recordar mi correo" del login (solo guarda el correo, nunca la contraseña).
- **Permisos por rol**: cada página llama `exigir_acceso()`; si no hay sesión va a `login.php`, si el rol no puede, a `sin_permiso.php`.
- JavaScript mínimo: menú en celular, filtrar vehículos según el cliente y sumar el total al crear una orden.

## Archivos
```
login.php, logout.php, index.php, dashboard.php
usuarios.php, usuario_form.php
clientes.php, cliente_form.php, cliente_detalle.php, cliente_estado.php
vehiculos.php, vehiculo_form.php, vehiculo_detalle.php
servicios.php, servicio_form.php
citas.php, cita_form.php, cita_cancelar.php
ordenes.php, orden_nueva.php, orden_detalle.php
inventario.php, producto_form.php, movimiento.php
finanzas.php, cobro.php, factura.php
reportes.php, reporte_resultado.php
sin_permiso.php, no_encontrado.php
includes/  conexion · funciones · cabecera · pie
css/  js/  database/schema.sql
```
