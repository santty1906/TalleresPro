# TalleresPro — Fase 4: Backend PHP, MySQL e integración funcional

Sistema web para un taller de reparación de vehículos. Los 11 módulos de la Fase 3 ahora guardan y leen
sus datos en **MySQL** usando **PHP** (extensión **MySQLi**).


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
