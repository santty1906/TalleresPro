-- TalleresPro — Fase 4: estructura de la base de datos (MySQL)
-- Se ejecuta una sola vez (desde phpMyAdmin > Importar). Crea la base y las tablas.

CREATE DATABASE IF NOT EXISTS talleres_pro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE talleres_pro;

-- Personas que usan el sistema. La contraseña NO se guarda: solo su "hash" (huella cifrada).
CREATE TABLE usuarios (
  id          VARCHAR(10)  NOT NULL PRIMARY KEY,
  nombre      VARCHAR(100) NOT NULL,
  correo      VARCHAR(120) NOT NULL UNIQUE,
  rol         VARCHAR(10)  NOT NULL,   -- admin, recep, tec, inv, admvo
  activo      TINYINT(1)   NOT NULL DEFAULT 1,
  clave_hash  VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE clientes (
  id         VARCHAR(10)  NOT NULL PRIMARY KEY,
  nombre     VARCHAR(120) NOT NULL,
  documento  VARCHAR(30)  NOT NULL UNIQUE,
  telefono   VARCHAR(30)  NOT NULL,
  correo     VARCHAR(120) NOT NULL DEFAULT '',
  activo     TINYINT(1)   NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE vehiculos (
  id          VARCHAR(10) NOT NULL PRIMARY KEY,
  placa       VARCHAR(15) NOT NULL UNIQUE,
  marca       VARCHAR(40) NOT NULL,
  modelo      VARCHAR(40) NOT NULL,
  anio        INT         NOT NULL,
  color       VARCHAR(30) NOT NULL DEFAULT '',
  cliente_id  VARCHAR(10) NOT NULL,
  FOREIGN KEY (cliente_id) REFERENCES clientes(id)
) ENGINE=InnoDB;

CREATE TABLE servicios (
  id           VARCHAR(10)   NOT NULL PRIMARY KEY,
  nombre       VARCHAR(100)  NOT NULL,
  descripcion  VARCHAR(255)  NOT NULL DEFAULT '',
  precio       DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE citas (
  id           VARCHAR(10) NOT NULL PRIMARY KEY,
  fecha        VARCHAR(10) NOT NULL,   -- AAAA-MM-DD
  hora         VARCHAR(5)  NOT NULL,   -- HH:MM
  cliente_id   VARCHAR(10) NOT NULL,
  vehiculo_id  VARCHAR(10) NOT NULL,
  servicio_id  VARCHAR(10) NULL,
  estado       VARCHAR(20) NOT NULL DEFAULT 'Agendada',
  FOREIGN KEY (cliente_id)  REFERENCES clientes(id),
  FOREIGN KEY (vehiculo_id) REFERENCES vehiculos(id),
  FOREIGN KEY (servicio_id) REFERENCES servicios(id)
) ENGINE=InnoDB;

CREATE TABLE ordenes (
  id           VARCHAR(10) NOT NULL PRIMARY KEY,
  fecha        VARCHAR(10) NOT NULL,
  cliente_id   VARCHAR(10) NOT NULL,
  vehiculo_id  VARCHAR(10) NOT NULL,
  estado       VARCHAR(25) NOT NULL DEFAULT 'Recibido',
  problema     TEXT        NOT NULL,
  tecnico_id   VARCHAR(10) NULL,
  diagnostico  TEXT        NOT NULL,
  FOREIGN KEY (cliente_id)  REFERENCES clientes(id),
  FOREIGN KEY (vehiculo_id) REFERENCES vehiculos(id),
  FOREIGN KEY (tecnico_id)  REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- Una orden tiene varios servicios (relación muchos a muchos)
CREATE TABLE orden_servicios (
  orden_id     VARCHAR(10) NOT NULL,
  servicio_id  VARCHAR(10) NOT NULL,
  PRIMARY KEY (orden_id, servicio_id),
  FOREIGN KEY (orden_id)    REFERENCES ordenes(id),
  FOREIGN KEY (servicio_id) REFERENCES servicios(id)
) ENGINE=InnoDB;

-- Lista de tareas de cada orden
CREATE TABLE orden_tareas (
  orden_id  VARCHAR(10)  NOT NULL,
  posicion  INT          NOT NULL,
  texto     VARCHAR(255) NOT NULL,
  hecha     TINYINT(1)   NOT NULL DEFAULT 0,
  PRIMARY KEY (orden_id, posicion),
  FOREIGN KEY (orden_id) REFERENCES ordenes(id)
) ENGINE=InnoDB;

CREATE TABLE productos (
  id      VARCHAR(10)  NOT NULL PRIMARY KEY,
  nombre  VARCHAR(120) NOT NULL,
  stock   INT          NOT NULL DEFAULT 0,
  minimo  INT          NOT NULL DEFAULT 0,
  activo  TINYINT(1)   NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE movimientos (
  id           VARCHAR(10) NOT NULL PRIMARY KEY,
  fecha        VARCHAR(10) NOT NULL,
  producto_id  VARCHAR(10) NOT NULL,
  tipo         VARCHAR(10) NOT NULL,   -- Entrada o Salida
  cantidad     INT         NOT NULL,
  orden_id     VARCHAR(10) NULL,
  FOREIGN KEY (producto_id) REFERENCES productos(id),
  FOREIGN KEY (orden_id)    REFERENCES ordenes(id)
) ENGINE=InnoDB;

CREATE TABLE pagos (
  id        VARCHAR(10)   NOT NULL PRIMARY KEY,
  fecha     VARCHAR(10)   NOT NULL,
  orden_id  VARCHAR(10)   NOT NULL,
  monto     DECIMAL(10,2) NOT NULL,
  metodo    VARCHAR(20)   NOT NULL,
  FOREIGN KEY (orden_id) REFERENCES ordenes(id)
) ENGINE=InnoDB;

CREATE TABLE facturas (
  id        VARCHAR(10) NOT NULL PRIMARY KEY,
  fecha     VARCHAR(10) NOT NULL,
  orden_id  VARCHAR(10) NOT NULL UNIQUE,
  FOREIGN KEY (orden_id) REFERENCES ordenes(id)
) ENGINE=InnoDB;

-- Ingresos y gastos del taller que no vienen de una orden
CREATE TABLE finanzas (
  id        VARCHAR(10)   NOT NULL PRIMARY KEY,
  tipo      VARCHAR(10)   NOT NULL,   -- Ingreso o Gasto
  fecha     VARCHAR(10)   NOT NULL,
  concepto  VARCHAR(150)  NOT NULL,
  monto     DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB;

-- ===== Datos de ejemplo (los mismos de la Fase 3). Todas las claves son Taller2026! (guardadas como hash) =====

INSERT INTO usuarios (id, nombre, correo, rol, activo, clave_hash) VALUES
  ('USR-001', 'Ana Morales', 'admin@talleres.test', 'admin', 1, '$2y$10$vUCvDM6kIfQWuOI19GZlee2hxuNy1tI.48bPu88QUBClwN09hS8MK'),
  ('USR-002', 'Luis Batista', 'tecnico@talleres.test', 'tec', 1, '$2y$10$vUCvDM6kIfQWuOI19GZlee2hxuNy1tI.48bPu88QUBClwN09hS8MK'),
  ('USR-003', 'Karen Díaz', 'recepcion@talleres.test', 'recep', 1, '$2y$10$vUCvDM6kIfQWuOI19GZlee2hxuNy1tI.48bPu88QUBClwN09hS8MK'),
  ('USR-004', 'Pedro Samaniego', 'inventario@talleres.test', 'inv', 1, '$2y$10$vUCvDM6kIfQWuOI19GZlee2hxuNy1tI.48bPu88QUBClwN09hS8MK'),
  ('USR-005', 'Elena Cedeño', 'finanzas@talleres.test', 'admvo', 1, '$2y$10$vUCvDM6kIfQWuOI19GZlee2hxuNy1tI.48bPu88QUBClwN09hS8MK'),
  ('USR-006', 'Marcos Quintero', 'tecnico2@talleres.test', 'tec', 1, '$2y$10$vUCvDM6kIfQWuOI19GZlee2hxuNy1tI.48bPu88QUBClwN09hS8MK'),
  ('USR-007', 'Diana Vega', 'diana.vega@talleres.test', 'recep', 0, '$2y$10$vUCvDM6kIfQWuOI19GZlee2hxuNy1tI.48bPu88QUBClwN09hS8MK');

INSERT INTO clientes (id, nombre, documento, telefono, correo, activo) VALUES
  ('CLI-001', 'Rosa Pérez', '8-745-1203', '6612-3401', 'rosa.perez@correo.com', 1),
  ('CLI-002', 'Juan Torres', '4-188-921', '6788-1120', 'juan.torres@correo.com', 1),
  ('CLI-003', 'Transportes Amigo, S.A.', '155612345-2-2019', '263-0101', 'contacto@transportesamigo.com', 0),
  ('CLI-004', 'Carmen Ortega', '3-120-554', '6234-9087', 'carmen.ortega@correo.com', 1);

INSERT INTO vehiculos (id, placa, marca, modelo, anio, color, cliente_id) VALUES
  ('VEH-001', 'AB1234', 'Toyota', 'Corolla', 2019, 'Blanco', 'CLI-001'),
  ('VEH-002', 'CD5678', 'Nissan', 'Versa', 2021, 'Gris', 'CLI-002'),
  ('VEH-003', 'EF9012', 'Hyundai', 'Accent', 2017, 'Rojo', 'CLI-001'),
  ('VEH-004', 'GH3456', 'Kia', 'Picanto', 2022, 'Azul', 'CLI-004'),
  ('VEH-005', 'JK7788', 'Toyota', 'Hilux', 2020, 'Negro', 'CLI-003');

INSERT INTO servicios (id, nombre, descripcion, precio) VALUES
  ('SRV-001', 'Afinamiento', 'Mantenimiento preventivo básico', 120),
  ('SRV-002', 'Revisión de frenos', 'Inspección y ajuste del sistema de frenos', 80),
  ('SRV-003', 'Cambio de aceite y filtro', 'Aceite 10W-30 y filtro nuevo', 45),
  ('SRV-004', 'Alineación y balanceo', 'Alineación de las cuatro ruedas', 60);

INSERT INTO citas (id, fecha, hora, cliente_id, vehiculo_id, servicio_id, estado) VALUES
  ('CIT-001', '2026-11-14', '09:00', 'CLI-001', 'VEH-003', 'SRV-001', 'Agendada'),
  ('CIT-002', '2026-11-14', '11:30', 'CLI-002', 'VEH-002', 'SRV-002', 'Agendada'),
  ('CIT-003', '2026-11-14', '14:00', 'CLI-004', 'VEH-004', NULL, 'Agendada'),
  ('CIT-004', '2026-11-14', '16:00', 'CLI-001', 'VEH-001', 'SRV-004', 'Cancelada'),
  ('CIT-005', '2026-11-16', '08:30', 'CLI-001', 'VEH-001', 'SRV-004', 'Agendada');

INSERT INTO ordenes (id, fecha, cliente_id, vehiculo_id, estado, problema, tecnico_id, diagnostico) VALUES
  ('ORD-001', '2026-11-10', 'CLI-001', 'VEH-001', 'En reparación', 'Los frenos chirrean al frenar.', 'USR-002', 'Pastillas desgastadas; rectificar discos.'),
  ('ORD-002', '2026-11-13', 'CLI-002', 'VEH-002', 'Recibido', 'Se enciende la luz de revisión del motor.', 'USR-002', ''),
  ('ORD-003', '2026-11-11', 'CLI-004', 'VEH-004', 'Listo', 'Cambio de aceite según kilometraje.', 'USR-006', 'Servicio completado sin novedades.'),
  ('ORD-004', '2026-11-12', 'CLI-001', 'VEH-003', 'En reparación', 'El aire acondicionado no enfría.', 'USR-006', 'Posible fuga de gas refrigerante.');

INSERT INTO orden_servicios (orden_id, servicio_id) VALUES
  ('ORD-001', 'SRV-001'),
  ('ORD-001', 'SRV-002'),
  ('ORD-002', 'SRV-001'),
  ('ORD-002', 'SRV-003'),
  ('ORD-003', 'SRV-003'),
  ('ORD-004', 'SRV-001');

INSERT INTO orden_tareas (orden_id, posicion, texto, hecha) VALUES
  ('ORD-001', 0, 'Cambiar pastillas', 1),
  ('ORD-001', 1, 'Rectificar discos', 0),
  ('ORD-003', 0, 'Cambiar aceite y filtro', 1),
  ('ORD-004', 0, 'Revisar compresor', 0);

INSERT INTO productos (id, nombre, stock, minimo, activo) VALUES
  ('PRD-001', 'Pastillas de freno delanteras', 2, 5, 1),
  ('PRD-002', 'Aceite 10W-30 (litro)', 20, 4, 1),
  ('PRD-003', 'Filtro de aceite', 12, 6, 1),
  ('PRD-004', 'Bujías (juego)', 3, 8, 1),
  ('PRD-005', 'Líquido de frenos', 9, 3, 1),
  ('PRD-006', 'Batería 12V', 1, 2, 1);

INSERT INTO movimientos (id, fecha, producto_id, tipo, cantidad, orden_id) VALUES
  ('MOV-001', '2026-11-08', 'PRD-002', 'Entrada', 24, NULL),
  ('MOV-002', '2026-11-11', 'PRD-002', 'Salida', 4, 'ORD-003'),
  ('MOV-003', '2026-11-11', 'PRD-003', 'Salida', 1, 'ORD-003');

INSERT INTO pagos (id, fecha, orden_id, monto, metodo) VALUES
  ('PAG-001', '2026-11-10', 'ORD-001', 50, 'Efectivo'),
  ('PAG-002', '2026-11-14', 'ORD-003', 45, 'Tarjeta');

INSERT INTO facturas (id, fecha, orden_id) VALUES
  ('FAC-0001', '2026-11-14', 'ORD-003');

INSERT INTO finanzas (id, tipo, fecha, concepto, monto) VALUES
  ('FIN-001', 'Ingreso', '2026-11-05', 'Alquiler de cochera', 300),
  ('FIN-002', 'Gasto', '2026-11-07', 'Compra de repuestos', 450),
  ('FIN-003', 'Gasto', '2026-11-09', 'Pago de electricidad', 180),
  ('FIN-004', 'Ingreso', '2026-11-11', 'Venta de chatarra', 75);

