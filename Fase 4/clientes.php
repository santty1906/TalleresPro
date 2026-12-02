<?php
require_once 'includes/funciones.php';
$modulo = 'clientes';
$titulo = 'Clientes';
$migas = array(array('Clientes', null));
exigir_acceso($modulo);

/* Búsqueda: texto que la persona escribió (si escribió algo) */
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$sql = "SELECT * FROM clientes";
if ($q != '') {
    $b = limpiar($q);
    $sql .= " WHERE nombre LIKE '%$b%' OR documento LIKE '%$b%' OR telefono LIKE '%$b%' OR correo LIKE '%$b%'";
}
$sql .= " ORDER BY id";
$clientes = obtener_filas($sql);

include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1>Clientes</h1></hgroup>
<p class="acciones"><?php if (puede_gestionar('clientes')) { ?><a class="btn btn-primario" href="cliente_form.php">Registrar cliente</a><?php } ?></p></header>

<form class="herramientas" method="get" action="clientes.php" role="search" aria-label="Buscar cliente">
<p class="campo"><label for="q">Buscar cliente</label><input id="q" name="q" type="search" autocomplete="off" value="<?php echo e($q); ?>"></p>
<p class="herramientas-botones"><button type="submit" class="btn btn-secundario">Buscar</button><a class="btn btn-secundario" href="clientes.php">Limpiar</a></p>
</form>

<div class="tabla-contenedor">
<?php if (count($clientes) == 0) { ?>
<section class="vacio">
<?php if ($q != '') { ?>
<p>Sin coincidencias para “<?php echo e($q); ?>”.</p>
<p class="acciones"><a class="btn btn-secundario" href="clientes.php">Limpiar búsqueda</a></p>
<?php } else { ?>
<p>Sin registros.</p>
<?php } ?>
</section>
<?php } else { ?>
<table><caption>Lista de clientes</caption>
<thead><tr><th scope="col">Nombre</th><th scope="col">Documento</th><th scope="col">Teléfono</th><th scope="col">Estado</th><th scope="col" class="acciones-fila"><span class="solo-lectores">Acciones</span></th></tr></thead>
<tbody>
<?php foreach ($clientes as $c) { ?>
<tr>
<th scope="row" data-label="Nombre"><?php echo e($c['nombre']); ?></th>
<td data-label="Documento"><?php echo e($c['documento']); ?></td>
<td data-label="Teléfono"><?php echo $c['telefono'] != '' ? e($c['telefono']) : '—'; ?></td>
<td data-label="Estado"><?php echo insignia($c['activo'] ? 'Activo' : 'Inactivo'); ?></td>
<td class="acciones-fila"><a class="btn btn-secundario btn-pequeno" href="cliente_detalle.php?id=<?php echo e($c['id']); ?>">Ver<span class="solo-lectores"> a <?php echo e($c['nombre']); ?></span></a></td>
</tr>
<?php } ?>
</tbody></table>
<?php } ?>
</div>
<?php include 'includes/pie.php'; ?>
