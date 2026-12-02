<?php
require_once 'includes/funciones.php';
$modulo = 'ordenes';
exigir_acceso($modulo, true);

/* Si viene desde una cita o desde un vehículo, se precargan los datos */
$cliente_id = isset($_GET['cliente']) ? $_GET['cliente'] : '';
$vehiculo_id = isset($_GET['vehiculo']) ? $_GET['vehiculo'] : '';
$servicios_elegidos = array();
$origen = '';
if (isset($_GET['cita'])) {
    $cita = obtener_fila("SELECT * FROM citas WHERE id = '" . limpiar($_GET['cita']) . "'");
    if ($cita != null) {
        $cliente_id = $cita['cliente_id'];
        $vehiculo_id = $cita['vehiculo_id'];
        if ($cita['servicio_id'] != '') {
            $servicios_elegidos[] = $cita['servicio_id'];
        }
        $origen = 'Datos precargados desde la cita ' . $cita['id'] . ' (' . fecha_texto($cita['fecha']) . ', ' . $cita['hora'] . '). Puedes cambiarlos antes de guardar.';
    }
} elseif ($vehiculo_id != '') {
    $v = obtener_fila("SELECT placa FROM vehiculos WHERE id = '" . limpiar($vehiculo_id) . "'");
    if ($v != null) {
        $origen = 'Datos precargados desde el vehículo ' . $v['placa'] . '. Puedes cambiarlos antes de guardar.';
    }
}

$problema = '';
$tecnico_id = '';
$errores = array();

if ($_POST) {
    $cliente_id = $_POST['cliente_id'];
    $vehiculo_id = $_POST['vehiculo_id'];
    $problema = trim($_POST['problema']);
    $tecnico_id = $_POST['tecnico_id'];
    $servicios_elegidos = isset($_POST['servicios']) ? $_POST['servicios'] : array();
    $origen = '';

    if ($cliente_id == '') {
        $errores['cliente_id'] = 'Cliente: este campo es obligatorio.';
    }
    if ($vehiculo_id == '') {
        $errores['vehiculo_id'] = 'Vehículo: este campo es obligatorio.';
    } else {
        $v = obtener_fila("SELECT cliente_id FROM vehiculos WHERE id = '" . limpiar($vehiculo_id) . "'");
        if ($v == null || $v['cliente_id'] != $cliente_id) {
            $errores['vehiculo_id'] = 'Vehículo: el vehículo no pertenece a ese cliente.';
        }
    }
    if ($problema == '') {
        $errores['problema'] = 'Problema informado por el cliente: este campo es obligatorio.';
    }
    if (count($servicios_elegidos) == 0) {
        $errores['servicios'] = 'Servicios: elige al menos un servicio.';
    }

    if (count($errores) == 0) {
        $id = siguiente_id('ordenes', 'ORD');
        $fecha = HOY;
        $tecnico = ($tecnico_id == '') ? null : $tecnico_id;

        /* Se guarda la orden y sus servicios juntos: o se guarda todo o no se guarda nada */
        $conexion->begin_transaction();
        $sql = $conexion->prepare("INSERT INTO ordenes (id, fecha, cliente_id, vehiculo_id, estado, problema, tecnico_id, diagnostico) VALUES (?, ?, ?, ?, 'Recibido', ?, ?, '')");
        $sql->bind_param("ssssss", $id, $fecha, $cliente_id, $vehiculo_id, $problema, $tecnico);
        $sql->execute();
        foreach ($servicios_elegidos as $servicio_id) {
            $sql2 = $conexion->prepare("INSERT INTO orden_servicios (orden_id, servicio_id) VALUES (?, ?)");
            $sql2->bind_param("ss", $id, $servicio_id);
            $sql2->execute();
        }
        $conexion->commit();

        avisar('exito', 'Orden ' . $id . ' creada en estado Recibido.');
        if (puede_ver('orden-detalle')) {
            header('Location: orden_detalle.php?id=' . $id);
        } else {
            header('Location: ordenes.php');
        }
        exit;
    }
}

$clientes = obtener_filas("SELECT * FROM clientes WHERE activo = 1 OR id = '" . limpiar($cliente_id) . "' ORDER BY id");
$vehiculos = obtener_filas("SELECT * FROM vehiculos ORDER BY id");
$tecnicos = obtener_filas("SELECT * FROM usuarios WHERE rol = 'tec' AND activo = 1 ORDER BY id");
$servicios = obtener_filas("SELECT * FROM servicios ORDER BY id");

$titulo = 'Crear orden';
$migas = array(array('Órdenes', 'ordenes.php'), array('Nueva', null));
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1>Crear orden</h1><p>La orden se crea en estado Recibido.</p></hgroup></header>
<?php if ($origen != '') { ?><p class="aviso aviso-info"><span aria-hidden="true">ℹ</span><span class="aviso-texto"><?php echo e($origen); ?></span></p><?php } ?>
<section class="tarjeta contenido-estrecho">
<form method="post" class="formulario formulario-columnas">
<?php resumen_errores($errores); ?>
<p class="campo campo-ancho"><label for="cliente_id">Cliente<span class="req" aria-hidden="true">*</span></label>
<select id="cliente_id" name="cliente_id" required<?php echo marca_error($errores, 'cliente_id'); ?>>
<option value="">Elige un cliente</option>
<?php foreach ($clientes as $c) { ?>
<option value="<?php echo e($c['id']); ?>"<?php echo $c['id'] == $cliente_id ? ' selected' : ''; ?>><?php echo e($c['nombre']); ?></option>
<?php } ?>
</select><?php error_campo($errores, 'cliente_id'); ?></p>
<p class="campo campo-ancho"><label for="vehiculo_id">Vehículo<span class="req" aria-hidden="true">*</span></label>
<select id="vehiculo_id" name="vehiculo_id" required<?php echo marca_error($errores, 'vehiculo_id'); ?>>
<option value="">Elige un vehículo</option>
<?php foreach ($vehiculos as $v) { ?>
<option value="<?php echo e($v['id']); ?>" data-cliente="<?php echo e($v['cliente_id']); ?>"<?php echo $v['id'] == $vehiculo_id ? ' selected' : ''; ?>><?php echo e(rotulo_vehiculo($v['id'])); ?></option>
<?php } ?>
</select>
<span class="campo-ayuda">Solo se muestran los vehículos del cliente elegido.</span><?php error_campo($errores, 'vehiculo_id'); ?></p>
<p class="campo campo-ancho"><label for="problema">Problema informado por el cliente<span class="req" aria-hidden="true">*</span></label>
<textarea id="problema" name="problema" rows="4" required<?php echo marca_error($errores, 'problema'); ?>><?php echo e($problema); ?></textarea>
<?php error_campo($errores, 'problema'); ?></p>
<p class="campo campo-ancho"><label for="tecnico_id">Técnico asignado</label>
<select id="tecnico_id" name="tecnico_id">
<option value="">Sin asignar</option>
<?php foreach ($tecnicos as $t) { ?>
<option value="<?php echo e($t['id']); ?>"<?php echo $t['id'] == $tecnico_id ? ' selected' : ''; ?>><?php echo e($t['nombre']); ?></option>
<?php } ?>
</select><span class="campo-ayuda">Opcional.</span></p>
<fieldset class="campo-ancho"><legend>Servicios</legend>
<ul class="lista-opciones" id="lista-servicios">
<?php foreach ($servicios as $s) { ?>
<li><label class="opcion"><input type="checkbox" name="servicios[]" value="<?php echo e($s['id']); ?>" data-precio="<?php echo e($s['precio']); ?>"<?php echo in_array($s['id'], $servicios_elegidos) ? ' checked' : ''; ?>>
<span><?php echo e($s['nombre']); ?></span><span class="opcion-precio"><?php echo moneda($s['precio']); ?></span></label></li>
<?php } ?>
</ul>
<?php error_campo($errores, 'servicios'); ?>
<p class="campo-ayuda" style="margin-top:.5rem">El precio se copia del catálogo al crear la orden.</p></fieldset>
<p class="campo-ancho" style="font-size:1.15rem">Total: <strong class="numero" id="total">B/. 0.00</strong></p>
<p class="formulario-acciones"><button type="submit" class="btn btn-primario">Guardar orden</button>
<a class="btn btn-secundario" href="ordenes.php">Cancelar</a></p>
</form>
</section>
<script src="js/vehiculos_cliente.js"></script>
<script src="js/total_orden.js"></script>
<?php include 'includes/pie.php'; ?>
