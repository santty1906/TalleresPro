<?php
require_once 'includes/funciones.php';
$modulo = 'servicios';
$titulo = 'Servicios';
$migas = array(array('Servicios', null));
exigir_acceso($modulo);
$gestiona = puede_gestionar('servicios');

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$sql = "SELECT * FROM servicios";
if ($q != '') {
    $b = limpiar($q);
    $sql .= " WHERE nombre LIKE '%$b%' OR descripcion LIKE '%$b%'";
}
$sql .= " ORDER BY id";
$servicios = obtener_filas($sql);

include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1>Catálogo de servicios</h1></hgroup>
<p class="acciones"><?php if ($gestiona) { ?><a class="btn btn-primario" href="servicio_form.php">Registrar servicio</a><?php } ?></p></header>

<form class="herramientas" method="get" action="servicios.php" role="search" aria-label="Buscar servicio">
<p class="campo"><label for="q">Buscar servicio</label><input id="q" name="q" type="search" autocomplete="off" value="<?php echo e($q); ?>"></p>
<p class="herramientas-botones"><button type="submit" class="btn btn-secundario">Buscar</button><a class="btn btn-secundario" href="servicios.php">Limpiar</a></p>
</form>

<div class="tabla-contenedor">
<?php if (count($servicios) == 0) { ?>
<section class="vacio">
<?php if ($q != '') { ?>
<p>Sin coincidencias para “<?php echo e($q); ?>”.</p>
<p class="acciones"><a class="btn btn-secundario" href="servicios.php">Limpiar búsqueda</a></p>
<?php } else { ?>
<p>Sin registros.</p>
<?php if ($gestiona) { ?><p class="acciones"><a class="btn btn-primario" href="servicio_form.php">Registrar servicio</a></p><?php } ?>
<?php } ?>
</section>
<?php } else { ?>
<table><caption>Catálogo de servicios</caption>
<thead><tr><th scope="col">Servicio</th><th scope="col">Descripción</th><th scope="col" class="numero">Precio</th>
<?php if ($gestiona) { ?><th scope="col" class="acciones-fila"><span class="solo-lectores">Acciones</span></th><?php } ?></tr></thead>
<tbody>
<?php foreach ($servicios as $s) { ?>
<tr>
<th scope="row" data-label="Servicio"><?php echo e($s['nombre']); ?></th>
<td data-label="Descripción"><?php echo $s['descripcion'] != '' ? e($s['descripcion']) : '—'; ?></td>
<td data-label="Precio" class="numero"><?php echo moneda($s['precio']); ?></td>
<?php if ($gestiona) { ?><td class="acciones-fila"><a class="btn btn-secundario btn-pequeno" href="servicio_form.php?id=<?php echo e($s['id']); ?>">Editar<span class="solo-lectores"> <?php echo e($s['nombre']); ?></span></a></td><?php } ?>
</tr>
<?php } ?>
</tbody></table>
<?php } ?>
</div>
<?php include 'includes/pie.php'; ?>
