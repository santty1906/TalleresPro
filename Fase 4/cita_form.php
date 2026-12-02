<?php
require_once 'includes/funciones.php';
$modulo = 'citas';
exigir_acceso($modulo, true);

$id = isset($_GET['id']) ? $_GET['id'] : '';
$cita = null;
if ($id != '') {
    $cita = obtener_fila("SELECT * FROM citas WHERE id = '" . limpiar($id) . "'");
    if ($cita == null) {
        header('Location: no_encontrado.php');
        exit;
    }
}

$cliente_id = $cita ? $cita['cliente_id'] : '';
$vehiculo_id = $cita ? $cita['vehiculo_id'] : '';
$servicio_id = $cita ? (string)$cita['servicio_id'] : '';
$fecha = $cita ? $cita['fecha'] : (isset($_GET['fecha']) ? $_GET['fecha'] : HOY);
$hora = $cita ? $cita['hora'] : '';
$errores = array();

if ($_POST) {
    $cliente_id = $_POST['cliente_id'];
    $vehiculo_id = $_POST['vehiculo_id'];
    $servicio_id = $_POST['servicio_id'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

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
    if ($fecha == '') {
        $errores['fecha'] = 'Fecha: este campo es obligatorio.';
    }
    if ($hora == '') {
        $errores['hora'] = 'Hora: este campo es obligatorio.';
    }

    if (count($errores) == 0) {
        /* El servicio es opcional: si no se elige, se guarda NULL */
        $servicio = ($servicio_id == '') ? null : $servicio_id;
        if ($cita) {
            $sql = $conexion->prepare("UPDATE citas SET fecha = ?, hora = ?, cliente_id = ?, vehiculo_id = ?, servicio_id = ? WHERE id = ?");
            $sql->bind_param("ssssss", $fecha, $hora, $cliente_id, $vehiculo_id, $servicio, $id);
            $sql->execute();
            avisar('exito', 'Cita actualizada.');
        } else {
            $nuevo_id = siguiente_id('citas', 'CIT');
            $sql = $conexion->prepare("INSERT INTO citas (id, fecha, hora, cliente_id, vehiculo_id, servicio_id, estado) VALUES (?, ?, ?, ?, ?, ?, 'Agendada')");
            $sql->bind_param("ssssss", $nuevo_id, $fecha, $hora, $cliente_id, $vehiculo_id, $servicio);
            $sql->execute();
            avisar('exito', 'Cita agendada.');
        }
        header('Location: citas.php?fecha=' . $fecha);
        exit;
    }
}

$clientes = obtener_filas("SELECT * FROM clientes WHERE activo = 1 OR id = '" . limpiar($cliente_id) . "' ORDER BY id");
$vehiculos = obtener_filas("SELECT * FROM vehiculos ORDER BY id");
$servicios = obtener_filas("SELECT * FROM servicios ORDER BY id");

$titulo = $cita ? 'Editar cita' : 'Agendar cita';
$migas = array(array('Citas', 'citas.php'), array($cita ? 'Editar' : 'Nueva', null));
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1><?php echo $titulo; ?></h1></hgroup></header>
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
<p class="campo campo-ancho"><label for="servicio_id">Servicio</label>
<select id="servicio_id" name="servicio_id">
<option value="">Sin servicio definido</option>
<?php foreach ($servicios as $s) { ?>
<option value="<?php echo e($s['id']); ?>"<?php echo $s['id'] == $servicio_id ? ' selected' : ''; ?>><?php echo e($s['nombre'] . ' — ' . moneda($s['precio'])); ?></option>
<?php } ?>
</select><span class="campo-ayuda">Opcional.</span></p>
<p class="campo"><label for="fecha">Fecha<span class="req" aria-hidden="true">*</span></label>
<input id="fecha" name="fecha" type="date" required value="<?php echo e($fecha); ?>"<?php echo marca_error($errores, 'fecha'); ?>>
<?php error_campo($errores, 'fecha'); ?></p>
<p class="campo"><label for="hora">Hora<span class="req" aria-hidden="true">*</span></label>
<input id="hora" name="hora" type="time" required value="<?php echo e($hora); ?>"<?php echo marca_error($errores, 'hora'); ?>>
<?php error_campo($errores, 'hora'); ?></p>
<p class="formulario-acciones"><button type="submit" class="btn btn-primario">Guardar</button>
<a class="btn btn-secundario" href="citas.php">Cancelar</a></p>
</form>
</section>
<script src="js/vehiculos_cliente.js"></script>
<?php include 'includes/pie.php'; ?>
