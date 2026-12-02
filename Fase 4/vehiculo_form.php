<?php
require_once 'includes/funciones.php';
$modulo = 'vehiculos';
exigir_acceso($modulo, true);

$id = isset($_GET['id']) ? $_GET['id'] : '';
$vehiculo = null;
if ($id != '') {
    $vehiculo = obtener_fila("SELECT * FROM vehiculos WHERE id = '" . limpiar($id) . "'");
    if ($vehiculo == null) {
        header('Location: no_encontrado.php');
        exit;
    }
}

/* Valores del formulario. El cliente puede venir en la dirección (?cliente=CLI-001) */
$cliente_id = $vehiculo ? $vehiculo['cliente_id'] : (isset($_GET['cliente']) ? $_GET['cliente'] : '');
$placa = $vehiculo ? $vehiculo['placa'] : '';
$marca = $vehiculo ? $vehiculo['marca'] : '';
$modelo = $vehiculo ? $vehiculo['modelo'] : '';
$anio = $vehiculo ? $vehiculo['anio'] : '';
$color = $vehiculo ? $vehiculo['color'] : '';
$errores = array();

if ($_POST) {
    $cliente_id = $_POST['cliente_id'];
    $placa = strtoupper(trim($_POST['placa']));
    $marca = trim($_POST['marca']);
    $modelo = trim($_POST['modelo']);
    $anio = trim($_POST['anio']);
    $color = trim($_POST['color']);

    if ($cliente_id == '') {
        $errores['cliente_id'] = 'Cliente: este campo es obligatorio.';
    } elseif (obtener_fila("SELECT id FROM clientes WHERE id = '" . limpiar($cliente_id) . "'") == null) {
        $errores['cliente_id'] = 'Cliente: el cliente no existe.';
    }
    if ($placa == '') {
        $errores['placa'] = 'Placa: este campo es obligatorio.';
    } elseif (obtener_fila("SELECT id FROM vehiculos WHERE placa = '" . limpiar($placa) . "' AND id <> '" . limpiar($id) . "'") != null) {
        $errores['placa'] = 'Placa: la placa ya está registrada.';
    }
    if ($marca == '') {
        $errores['marca'] = 'Marca: este campo es obligatorio.';
    }
    if ($modelo == '') {
        $errores['modelo'] = 'Modelo: este campo es obligatorio.';
    }
    if ($anio == '') {
        $errores['anio'] = 'Año: este campo es obligatorio.';
    } elseif (!is_numeric($anio) || $anio < 1950 || $anio > 2027) {
        $errores['anio'] = 'Año: escribe un año válido (entre 1950 y 2027).';
    }

    if (count($errores) == 0) {
        $anio = (int)$anio;
        if ($vehiculo) {
            $sql = $conexion->prepare("UPDATE vehiculos SET cliente_id = ?, placa = ?, marca = ?, modelo = ?, anio = ?, color = ? WHERE id = ?");
            $sql->bind_param("ssssiss", $cliente_id, $placa, $marca, $modelo, $anio, $color, $id);
            $sql->execute();
            avisar('exito', 'Vehículo actualizado.');
            $idFinal = $id;
        } else {
            $idFinal = siguiente_id('vehiculos', 'VEH');
            $sql = $conexion->prepare("INSERT INTO vehiculos (id, placa, marca, modelo, anio, color, cliente_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $sql->bind_param("ssssiss", $idFinal, $placa, $marca, $modelo, $anio, $color, $cliente_id);
            $sql->execute();
            avisar('exito', 'Vehículo guardado y asociado al cliente.');
        }
        header('Location: vehiculo_detalle.php?id=' . $idFinal);
        exit;
    }
}

/* Clientes para la lista desplegable: los activos y el dueño actual */
$clientes = obtener_filas("SELECT * FROM clientes WHERE activo = 1 OR id = '" . limpiar($cliente_id) . "' ORDER BY id");

$titulo = $vehiculo ? 'Editar vehículo' : 'Agregar vehículo';
$migas = array(array('Vehículos', 'vehiculos.php'), array($vehiculo ? 'Editar' : 'Nuevo', null));
if ($vehiculo) {
    $volver = 'vehiculo_detalle.php?id=' . $id;
} elseif ($cliente_id != '') {
    $volver = 'cliente_detalle.php?id=' . $cliente_id;
} else {
    $volver = 'vehiculos.php';
}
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
<option value="<?php echo e($c['id']); ?>"<?php echo $c['id'] == $cliente_id ? ' selected' : ''; ?>><?php echo e($c['nombre'] . ' (' . $c['documento'] . ')'); ?></option>
<?php } ?>
</select><?php error_campo($errores, 'cliente_id'); ?></p>
<p class="campo"><label for="placa">Placa<span class="req" aria-hidden="true">*</span></label>
<input id="placa" name="placa" type="text" required autocomplete="off" maxlength="10" value="<?php echo e($placa); ?>"<?php echo marca_error($errores, 'placa'); ?>>
<?php error_campo($errores, 'placa'); ?></p>
<p class="campo"><label for="anio">Año<span class="req" aria-hidden="true">*</span></label>
<input id="anio" name="anio" type="number" required min="1950" inputmode="numeric" value="<?php echo e($anio); ?>"<?php echo marca_error($errores, 'anio'); ?>>
<?php error_campo($errores, 'anio'); ?></p>
<p class="campo"><label for="marca">Marca<span class="req" aria-hidden="true">*</span></label>
<input id="marca" name="marca" type="text" required value="<?php echo e($marca); ?>"<?php echo marca_error($errores, 'marca'); ?>>
<?php error_campo($errores, 'marca'); ?></p>
<p class="campo"><label for="modelo">Modelo<span class="req" aria-hidden="true">*</span></label>
<input id="modelo" name="modelo" type="text" required value="<?php echo e($modelo); ?>"<?php echo marca_error($errores, 'modelo'); ?>>
<?php error_campo($errores, 'modelo'); ?></p>
<p class="campo"><label for="color">Color</label>
<input id="color" name="color" type="text" value="<?php echo e($color); ?>"></p>
<p class="formulario-acciones"><button type="submit" class="btn btn-primario">Guardar</button>
<a class="btn btn-secundario" href="<?php echo e($volver); ?>">Cancelar</a></p>
</form>
</section>
<?php include 'includes/pie.php'; ?>
