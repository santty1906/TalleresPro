<?php
require_once 'includes/funciones.php';
$modulo = 'vehiculos';
$titulo = 'Vehículos';
$migas = array(array('Vehículos', null));
exigir_acceso($modulo);

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$sql = "SELECT v.*, c.nombre AS cliente FROM vehiculos v JOIN clientes c ON c.id = v.cliente_id";
if ($q != '') {
    $b = limpiar($q);
    $sql .= " WHERE v.placa LIKE '%$b%' OR v.marca LIKE '%$b%' OR v.modelo LIKE '%$b%' OR c.nombre LIKE '%$b%'";
}
$sql .= " ORDER BY v.id";
$vehiculos = obtener_filas($sql);

include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1>Vehículos</h1></hgroup>
<p class="acciones"><?php if (puede_gestionar('vehiculos')) { ?><a class="btn btn-primario" href="vehiculo_form.php">Registrar vehículo</a><?php } ?></p></header>

<form class="herramientas" method="get" action="vehiculos.php" role="search" aria-label="Buscar vehículo">
<p class="campo"><label for="q">Buscar vehículo</label><input id="q" name="q" type="search" autocomplete="off" value="<?php echo e($q); ?>"></p>
<p class="herramientas-botones"><button type="submit" class="btn btn-secundario">Buscar</button><a class="btn btn-secundario" href="vehiculos.php">Limpiar</a></p>
</form>

<div class="tabla-contenedor">
<?php if (count($vehiculos) == 0) { ?>
<section class="vacio">
<?php if ($q != '') { ?>
<p>Sin coincidencias para “<?php echo e($q); ?>”.</p>
<p class="acciones"><a class="btn btn-secundario" href="vehiculos.php">Limpiar búsqueda</a></p>
<?php } else { ?>
<p>Sin registros.</p>
<?php if (puede_gestionar('vehiculos')) { ?><p class="acciones"><a class="btn btn-primario" href="vehiculo_form.php">Registrar vehículo</a></p><?php } ?>
<?php } ?>
</section>
<?php } else { ?>
<table><caption>Lista de vehículos</caption>
<thead><tr><th scope="col">Placa</th><th scope="col">Vehículo</th><th scope="col">Cliente</th><th scope="col" class="acciones-fila"><span class="solo-lectores">Acciones</span></th></tr></thead>
<tbody>
<?php foreach ($vehiculos as $v) { ?>
<tr>
<th scope="row" data-label="Placa"><?php echo e($v['placa']); ?></th>
<td data-label="Vehículo"><?php echo e($v['marca'] . ' ' . $v['modelo'] . ' ' . $v['anio']); ?></td>
<td data-label="Cliente"><?php echo e($v['cliente']); ?></td>
<td class="acciones-fila"><a class="btn btn-secundario btn-pequeno" href="vehiculo_detalle.php?id=<?php echo e($v['id']); ?>">Ver<span class="solo-lectores"> vehículo <?php echo e($v['placa']); ?></span></a></td>
</tr>
<?php } ?>
</tbody></table>
<?php } ?>
</div>
<?php include 'includes/pie.php'; ?>
