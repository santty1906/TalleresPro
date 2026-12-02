<?php
require_once 'includes/funciones.php';
$modulo = 'vehiculos';
exigir_acceso($modulo);

$id = isset($_GET['id']) ? $_GET['id'] : '';
$v = obtener_fila("SELECT * FROM vehiculos WHERE id = '" . limpiar($id) . "'");
if ($v == null) {
    header('Location: no_encontrado.php');
    exit;
}
$ordenes = obtener_filas("SELECT * FROM ordenes WHERE vehiculo_id = '" . limpiar($id) . "' ORDER BY id");

$titulo = $v['placa'];
$migas = array(array('Vehículos', 'vehiculos.php'), array('Detalle', null));
include 'includes/cabecera.php';

/* El nombre del cliente es un enlace solo si este rol puede ver clientes */
$cliente = e(nombre_cliente($v['cliente_id']));
if (puede_ver('clientes')) {
    $cliente = '<a href="cliente_detalle.php?id=' . e($v['cliente_id']) . '">' . $cliente . '</a>';
}
?>
<header class="pagina-cabecera"><hgroup><h1><?php echo e($v['marca'] . ' ' . $v['modelo'] . ' · ' . $v['placa']); ?></h1></hgroup>
<p class="acciones">
<?php if (puede_gestionar('ordenes')) { ?><a class="btn btn-primario" href="orden_nueva.php?cliente=<?php echo e($v['cliente_id']); ?>&amp;vehiculo=<?php echo e($id); ?>">Crear orden</a><?php } ?>
<?php if (puede_gestionar('vehiculos')) { ?><a class="btn btn-secundario" href="vehiculo_form.php?id=<?php echo e($id); ?>">Editar</a><?php } ?>
</p></header>

<section class="tarjeta" aria-labelledby="h-datos"><h2 id="h-datos">Datos del vehículo</h2>
<dl class="datos">
<div><dt>Cliente</dt><dd><?php echo $cliente; ?></dd></div>
<div><dt>Placa</dt><dd><?php echo e($v['placa']); ?></dd></div>
<div><dt>Marca y modelo</dt><dd><?php echo e($v['marca'] . ' ' . $v['modelo']); ?></dd></div>
<div><dt>Año</dt><dd><?php echo e($v['anio']); ?></dd></div>
<div><dt>Color</dt><dd><?php echo $v['color'] != '' ? e($v['color']) : '—'; ?></dd></div>
</dl></section>

<section aria-labelledby="h-hist"><header class="tarjeta-cabecera"><h2 id="h-hist">Historial de reparaciones</h2></header>
<div class="tabla-contenedor">
<?php if (count($ordenes) == 0) { ?>
<section class="vacio"><p>Este vehículo aún no tiene reparaciones.</p></section>
<?php } else { ?>
<table><caption>Reparaciones del vehículo</caption>
<thead><tr><th scope="col">Orden</th><th scope="col">Fecha</th><th scope="col">Problema</th><th scope="col">Estado</th><th scope="col" class="acciones-fila"><span class="solo-lectores">Acciones</span></th></tr></thead>
<tbody>
<?php foreach ($ordenes as $o) { ?>
<tr>
<th scope="row" data-label="Orden"><?php echo e($o['id']); ?></th>
<td data-label="Fecha"><?php echo fecha_texto($o['fecha']); ?></td>
<td data-label="Problema"><?php echo e($o['problema']); ?></td>
<td data-label="Estado"><?php echo insignia($o['estado']); ?></td>
<td class="acciones-fila"><?php if (puede_ver('orden-detalle')) { ?><a class="btn btn-secundario btn-pequeno" href="orden_detalle.php?id=<?php echo e($o['id']); ?>">Ver<span class="solo-lectores"> orden <?php echo e($o['id']); ?></span></a><?php } ?></td>
</tr>
<?php } ?>
</tbody></table>
<?php } ?>
</div></section>
<?php include 'includes/pie.php'; ?>
