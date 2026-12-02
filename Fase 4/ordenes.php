<?php
require_once 'includes/funciones.php';
$modulo = 'ordenes';
$titulo = 'Órdenes';
$migas = array(array('Órdenes', null));
exigir_acceso($modulo);
$rol = $_SESSION['usuario']['rol'];

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$estado = isset($_GET['estado']) ? $_GET['estado'] : '';

/* Se arma la consulta según los filtros */
$sql = "SELECT o.*, c.nombre AS cliente, v.placa, v.marca, v.modelo
        FROM ordenes o
        JOIN clientes c ON c.id = o.cliente_id
        JOIN vehiculos v ON v.id = o.vehiculo_id
        WHERE 1 = 1";
/* El técnico solo ve las órdenes que tiene asignadas */
if ($rol == 'tec') {
    $sql .= " AND (o.tecnico_id IS NULL OR o.tecnico_id = '" . limpiar($_SESSION['usuario']['id']) . "')";
}
if ($estado != '') {
    $sql .= " AND o.estado = '" . limpiar($estado) . "'";
}
if ($q != '') {
    $b = limpiar($q);
    $sql .= " AND (o.id LIKE '%$b%' OR c.nombre LIKE '%$b%' OR v.placa LIKE '%$b%' OR v.marca LIKE '%$b%' OR v.modelo LIKE '%$b%')";
}
$sql .= " ORDER BY o.id DESC";   /* las más nuevas primero */
$ordenes = obtener_filas($sql);

$gestiona = puede_gestionar('ordenes');
$ver_detalle = puede_ver('orden-detalle');
$estados = array('Recibido', 'En reparación', 'Espera de repuestos', 'Listo', 'Entregado', 'Cancelada');
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1>Órdenes de reparación</h1>
<?php if ($rol == 'tec') { ?><p>Se muestran las órdenes asignadas a ti.</p><?php } ?></hgroup>
<p class="acciones"><?php if ($gestiona) { ?><a class="btn btn-primario" href="orden_nueva.php">Crear orden</a><?php } ?></p></header>

<form class="herramientas" method="get" action="ordenes.php" role="search" aria-label="Buscar orden">
<p class="campo"><label for="q">Buscar orden</label><input id="q" name="q" type="search" autocomplete="off" value="<?php echo e($q); ?>"></p>
<p class="campo campo-corto"><label for="estado">Estado</label>
<select id="estado" name="estado"><option value="">Todos</option>
<?php foreach ($estados as $est) { ?><option<?php echo $est == $estado ? ' selected' : ''; ?>><?php echo $est; ?></option><?php } ?>
</select></p>
<p class="herramientas-botones"><button type="submit" class="btn btn-secundario">Buscar</button><a class="btn btn-secundario" href="ordenes.php">Limpiar</a></p>
</form>

<div class="tabla-contenedor">
<?php if (count($ordenes) == 0) { ?>
<section class="vacio">
<?php if ($q != '' || $estado != '') { ?>
<p>Sin coincidencias con los filtros elegidos.</p>
<p class="acciones"><a class="btn btn-secundario" href="ordenes.php">Limpiar filtros</a></p>
<?php } else { ?>
<p>Sin registros.</p>
<?php if ($gestiona) { ?><p class="acciones"><a class="btn btn-primario" href="orden_nueva.php">Crear orden</a></p><?php } ?>
<?php } ?>
</section>
<?php } else { ?>
<table><caption>Lista de órdenes</caption>
<thead><tr><th scope="col">Orden</th><th scope="col">Fecha</th><th scope="col">Cliente</th><th scope="col">Vehículo</th><th scope="col">Estado</th><th scope="col" class="numero">Saldo</th><th scope="col" class="acciones-fila"><span class="solo-lectores">Acciones</span></th></tr></thead>
<tbody>
<?php foreach ($ordenes as $o) { ?>
<tr>
<th scope="row" data-label="Orden"><?php echo e($o['id']); ?></th>
<td data-label="Fecha"><?php echo fecha_texto($o['fecha']); ?></td>
<td data-label="Cliente"><?php echo e($o['cliente']); ?></td>
<td data-label="Vehículo"><?php echo e($o['placa'] . ' · ' . $o['marca'] . ' ' . $o['modelo']); ?></td>
<td data-label="Estado"><?php echo insignia($o['estado']); ?></td>
<td data-label="Saldo" class="numero"><?php echo moneda(saldo($o['id'])); ?></td>
<td class="acciones-fila"><?php if ($ver_detalle) { ?><a class="btn btn-secundario btn-pequeno" href="orden_detalle.php?id=<?php echo e($o['id']); ?>">Ver<span class="solo-lectores"> orden <?php echo e($o['id']); ?></span></a><?php } ?></td>
</tr>
<?php } ?>
</tbody></table>
<?php } ?>
</div>
<?php include 'includes/pie.php'; ?>
