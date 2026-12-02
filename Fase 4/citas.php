<?php
require_once 'includes/funciones.php';
$modulo = 'citas';
$titulo = 'Citas';
$migas = array(array('Citas', null));
exigir_acceso($modulo);

/* Filtros. La primera vez se muestra el día de hoy; "Ver todas" manda la fecha vacía */
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : HOY;
$estado = isset($_GET['estado']) ? $_GET['estado'] : '';

$sql = "SELECT * FROM citas WHERE 1 = 1";
if ($fecha != '') {
    $sql .= " AND fecha = '" . limpiar($fecha) . "'";
}
if ($estado != '') {
    $sql .= " AND estado = '" . limpiar($estado) . "'";
}
$sql .= " ORDER BY fecha, hora";
$citas = obtener_filas($sql);

include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1>Agenda de citas</h1></hgroup>
<p class="acciones"><a class="btn btn-primario" href="cita_form.php">Agendar cita</a></p></header>

<form class="herramientas" method="get" action="citas.php" aria-label="Filtrar citas">
<p class="campo campo-corto"><label for="fecha">Fecha</label><input id="fecha" name="fecha" type="date" value="<?php echo e($fecha); ?>"></p>
<p class="campo campo-corto"><label for="estado">Estado</label>
<select id="estado" name="estado">
<option value="">Todas</option>
<option<?php echo $estado == 'Agendada' ? ' selected' : ''; ?>>Agendada</option>
<option<?php echo $estado == 'Cancelada' ? ' selected' : ''; ?>>Cancelada</option>
</select></p>
<p class="herramientas-botones"><button type="submit" class="btn btn-secundario">Filtrar</button><a class="btn btn-secundario" href="citas.php?fecha=">Ver todas</a></p>
</form>

<div class="tabla-contenedor">
<?php if (count($citas) == 0) { ?>
<section class="vacio"><p>Sin registros para estos filtros.</p><p class="acciones"><a class="btn btn-primario" href="cita_form.php">Agendar cita</a></p></section>
<?php } else { ?>
<table><caption><?php echo $fecha != '' ? 'Citas del ' . fecha_texto($fecha) : 'Todas las citas'; ?></caption>
<thead><tr><th scope="col">Fecha</th><th scope="col">Hora</th><th scope="col">Cliente</th><th scope="col">Vehículo</th><th scope="col">Servicio</th><th scope="col">Estado</th><th scope="col" class="acciones-fila"><span class="solo-lectores">Acciones</span></th></tr></thead>
<tbody>
<?php foreach ($citas as $c) {
    $servicio = obtener_fila("SELECT nombre FROM servicios WHERE id = '" . limpiar((string)$c['servicio_id']) . "'");
?>
<tr>
<td data-label="Fecha"><?php echo fecha_texto($c['fecha']); ?></td>
<th scope="row" data-label="Hora"><?php echo e($c['hora']); ?></th>
<td data-label="Cliente"><?php echo e(nombre_cliente($c['cliente_id'])); ?></td>
<td data-label="Vehículo"><?php echo e(rotulo_vehiculo($c['vehiculo_id'])); ?></td>
<td data-label="Servicio"><?php echo $servicio ? e($servicio['nombre']) : 'Sin definir'; ?></td>
<td data-label="Estado"><?php echo insignia($c['estado']); ?></td>
<td class="acciones-fila">
<?php if ($c['estado'] == 'Agendada') { ?>
<a class="btn btn-secundario btn-pequeno" href="orden_nueva.php?cita=<?php echo e($c['id']); ?>">Crear orden</a>
<a class="btn btn-secundario btn-pequeno" href="cita_form.php?id=<?php echo e($c['id']); ?>">Editar</a>
<a class="btn btn-peligro btn-pequeno" href="cita_cancelar.php?id=<?php echo e($c['id']); ?>">Cancelar cita</a>
<?php } ?>
</td>
</tr>
<?php } ?>
</tbody></table>
<?php } ?>
</div>
<?php include 'includes/pie.php'; ?>
