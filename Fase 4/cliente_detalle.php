<?php
require_once 'includes/funciones.php';
$modulo = 'clientes';
exigir_acceso($modulo);

$id = isset($_GET['id']) ? $_GET['id'] : '';
$c = obtener_fila("SELECT * FROM clientes WHERE id = '" . limpiar($id) . "'");
if ($c == null) {
    header('Location: no_encontrado.php');
    exit;
}
$vehiculos = obtener_filas("SELECT * FROM vehiculos WHERE cliente_id = '" . limpiar($id) . "' ORDER BY id");

$titulo = $c['nombre'];
$migas = array(array('Clientes', 'clientes.php'), array('Detalle', null));
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1><?php echo e($c['nombre']); ?></h1></hgroup>
<?php if (puede_gestionar('clientes')) { ?>
<p class="acciones"><a class="btn btn-secundario" href="cliente_form.php?id=<?php echo e($id); ?>">Editar</a>
<?php if ($c['activo']) { ?>
<a class="btn btn-peligro" href="cliente_estado.php?id=<?php echo e($id); ?>">Desactivar</a>
<?php } else { ?>
<a class="btn btn-primario" href="cliente_estado.php?id=<?php echo e($id); ?>">Reactivar cliente</a>
<?php } ?>
</p>
<?php } ?>
</header>

<section class="tarjeta" aria-labelledby="h-datos"><h2 id="h-datos">Datos del cliente</h2>
<dl class="datos">
<div><dt>Documento</dt><dd><?php echo e($c['documento']); ?></dd></div>
<div><dt>Teléfono</dt><dd><?php echo $c['telefono'] != '' ? e($c['telefono']) : '—'; ?></dd></div>
<div><dt>Correo</dt><dd><?php echo $c['correo'] != '' ? e($c['correo']) : '—'; ?></dd></div>
<div><dt>Estado</dt><dd><?php echo insignia($c['activo'] ? 'Activo' : 'Inactivo'); ?></dd></div>
</dl></section>

<section aria-labelledby="h-veh"><header class="tarjeta-cabecera"><h2 id="h-veh">Vehículos del cliente</h2>
<?php if (puede_gestionar('vehiculos')) { ?><a class="btn btn-secundario btn-pequeno" href="vehiculo_form.php?cliente=<?php echo e($id); ?>">Agregar vehículo</a><?php } ?>
</header>
<div class="tabla-contenedor">
<?php if (count($vehiculos) == 0) { ?>
<section class="vacio"><p>Este cliente aún no tiene vehículos registrados.</p></section>
<?php } else { ?>
<table><caption>Vehículos del cliente</caption>
<thead><tr><th scope="col">Placa</th><th scope="col">Vehículo</th><th scope="col" class="acciones-fila"><span class="solo-lectores">Acciones</span></th></tr></thead>
<tbody>
<?php foreach ($vehiculos as $v) { ?>
<tr>
<th scope="row" data-label="Placa"><?php echo e($v['placa']); ?></th>
<td data-label="Vehículo"><?php echo e($v['marca'] . ' ' . $v['modelo'] . ' ' . $v['anio']); ?></td>
<td class="acciones-fila"><?php if (puede_ver('vehiculos')) { ?><a class="btn btn-secundario btn-pequeno" href="vehiculo_detalle.php?id=<?php echo e($v['id']); ?>">Ver<span class="solo-lectores"> vehículo <?php echo e($v['placa']); ?></span></a><?php } ?></td>
</tr>
<?php } ?>
</tbody></table>
<?php } ?>
</div></section>
<?php include 'includes/pie.php'; ?>
