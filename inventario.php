<?php
require_once 'includes/funciones.php';
$modulo = 'inventario';
$titulo = 'Inventario';
$migas = array(array('Inventario', null));
exigir_acceso($modulo);
$gestiona = puede_gestionar($modulo);

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$solo_bajo = isset($_GET['bajo']);

/* Productos activos que están en el mínimo o por debajo (para el aviso de arriba) */
$bajos = obtener_filas("SELECT nombre FROM productos WHERE activo = 1 AND stock <= minimo ORDER BY nombre");

$sql = "SELECT * FROM productos WHERE activo = 1";
if ($q != '') {
    $sql .= " AND nombre LIKE '%" . limpiar($q) . "%'";
}
if ($solo_bajo) {
    $sql .= " AND stock <= minimo";
}
$sql .= " ORDER BY nombre";
$productos = obtener_filas($sql);

$movimientos = obtener_filas("SELECT m.*, p.nombre AS producto FROM movimientos m JOIN productos p ON p.id = m.producto_id ORDER BY m.id DESC LIMIT 8");
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1>Inventario de repuestos</h1></hgroup>
<p class="acciones"><?php if ($gestiona) { ?><a class="btn btn-primario" href="movimiento.php">Registrar movimiento</a><a class="btn btn-secundario" href="producto_form.php">Registrar producto</a><?php } ?></p></header>

<?php if (count($bajos) > 0) {
    $nombres = array();
    foreach ($bajos as $b) { $nombres[] = $b['nombre']; } ?>
<p class="aviso aviso-aviso"><span aria-hidden="true">⚠</span><span class="aviso-texto"><strong>Aviso de stock bajo</strong><?php echo count($bajos) . (count($bajos) == 1 ? ' producto está' : ' productos están'); ?> en o por debajo del stock mínimo: <?php echo e(implode(', ', $nombres)); ?>.</span></p>
<?php } ?>

<form class="herramientas" method="get" action="inventario.php" role="search" aria-label="Buscar producto">
<p class="campo"><label for="q">Buscar producto</label><input id="q" name="q" type="search" autocomplete="off" value="<?php echo e($q); ?>"></p>
<p class="campo campo-corto" style="justify-content:flex-end"><label class="opcion" for="bajo"><input id="bajo" name="bajo" type="checkbox" value="1"<?php echo $solo_bajo ? ' checked' : ''; ?>> Solo bajo stock</label></p>
<p class="herramientas-botones"><button type="submit" class="btn btn-secundario">Buscar</button><a class="btn btn-secundario" href="inventario.php">Limpiar</a></p>
</form>

<div class="tabla-contenedor">
<?php if (count($productos) == 0) { ?>
<section class="vacio">
<?php if ($q != '' || $solo_bajo) { ?>
<p>Sin coincidencias con los filtros elegidos.</p><p class="acciones"><a class="btn btn-secundario" href="inventario.php">Limpiar filtros</a></p>
<?php } else { ?>
<p>Sin registros.</p><?php if ($gestiona) { ?><p class="acciones"><a class="btn btn-primario" href="producto_form.php">Registrar producto</a></p><?php } ?>
<?php } ?>
</section>
<?php } else { ?>
<table><caption>Productos</caption>
<thead><tr><th scope="col">Producto</th><th scope="col" class="numero">Stock</th><th scope="col" class="numero">Mínimo</th><th scope="col">Estado</th><?php if ($gestiona) { ?><th scope="col" class="acciones-fila"><span class="solo-lectores">Acciones</span></th><?php } ?></tr></thead>
<tbody>
<?php foreach ($productos as $p) { $bajo = $p['stock'] <= $p['minimo']; ?>
<tr>
<th scope="row" data-label="Producto"><?php echo e($p['nombre']); ?></th>
<td data-label="Stock" class="numero"><?php echo $bajo ? '<span class="bajo-stock">' . e($p['stock']) . '</span>' : e($p['stock']); ?></td>
<td data-label="Mínimo" class="numero"><?php echo e($p['minimo']); ?></td>
<td data-label="Estado"><?php echo $bajo ? '<span class="insignia insignia-error">⚠ Bajo stock</span>' : '<span class="insignia insignia-ok">Stock normal</span>'; ?></td>
<?php if ($gestiona) { ?>
<td class="acciones-fila">
<a class="btn btn-secundario btn-pequeno" href="movimiento.php?tipo=Entrada&amp;producto=<?php echo e($p['id']); ?>">Entrada<span class="solo-lectores"> de <?php echo e($p['nombre']); ?></span></a>
<a class="btn btn-secundario btn-pequeno" href="movimiento.php?tipo=Salida&amp;producto=<?php echo e($p['id']); ?>">Salida<span class="solo-lectores"> de <?php echo e($p['nombre']); ?></span></a>
<a class="btn btn-secundario btn-pequeno" href="producto_form.php?id=<?php echo e($p['id']); ?>">Editar<span class="solo-lectores"> <?php echo e($p['nombre']); ?></span></a>
</td>
<?php } ?>
</tr>
<?php } ?>
</tbody></table>
<?php } ?>
</div>

<section style="margin-top:1.5rem" aria-labelledby="h-mov"><h2 id="h-mov" style="margin-bottom:.75rem">Movimientos recientes</h2>
<div class="tabla-contenedor">
<?php if (count($movimientos) == 0) { ?>
<section class="vacio"><p>Aún no hay movimientos registrados.</p></section>
<?php } else { ?>
<table><caption>Últimas entradas y salidas</caption>
<thead><tr><th scope="col">Fecha</th><th scope="col">Producto</th><th scope="col">Tipo</th><th scope="col" class="numero">Cantidad</th><th scope="col">Orden</th></tr></thead>
<tbody>
<?php foreach ($movimientos as $m) { ?>
<tr><td data-label="Fecha"><?php echo fecha_texto($m['fecha']); ?></td><th scope="row" data-label="Producto"><?php echo e($m['producto']); ?></th><td data-label="Tipo"><?php echo insignia($m['tipo']); ?></td><td data-label="Cantidad" class="numero"><?php echo e($m['cantidad']); ?></td><td data-label="Orden"><?php echo $m['orden_id'] != '' ? e($m['orden_id']) : '—'; ?></td></tr>
<?php } ?>
</tbody></table>
<?php } ?>
</div></section>
<?php include 'includes/pie.php'; ?>
