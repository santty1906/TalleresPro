<?php
require_once 'includes/funciones.php';
$modulo = 'reportes';
exigir_acceso($modulo);

$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';
$desde = isset($_GET['desde']) ? $_GET['desde'] : '';
$hasta = isset($_GET['hasta']) ? $_GET['hasta'] : '';
if ($tipo != 'reparaciones' && $tipo != 'inventario' && $tipo != 'financiero') {
    header('Location: reportes.php');
    exit;
}
/* Las fechas deben tener forma AAAA-MM-DD y la final no puede ser menor que la inicial */
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $desde) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $hasta)) {
    avisar('error', 'Elige las dos fechas del reporte.');
    header('Location: reportes.php');
    exit;
}
if ($hasta < $desde) {
    avisar('error', 'La fecha final no puede ser anterior a la inicial.');
    header('Location: reportes.php');
    exit;
}
$d = limpiar($desde);
$h = limpiar($hasta);

$titulos = array('reparaciones' => 'Reporte de reparaciones', 'inventario' => 'Reporte de inventario', 'financiero' => 'Reporte financiero');
$titulo = $titulos[$tipo];
$migas = array(array('Reportes', 'reportes.php'), array('Resultado', null));

$filas = array();
$entradas = 0;
$gastos = 0;

if ($tipo == 'reparaciones') {
    $filas = obtener_filas("SELECT * FROM ordenes WHERE fecha >= '$d' AND fecha <= '$h' ORDER BY fecha, id");
}
if ($tipo == 'inventario') {
    $filas = obtener_filas("SELECT p.*,
        (SELECT COALESCE(SUM(cantidad),0) FROM movimientos WHERE producto_id = p.id AND tipo = 'Entrada' AND fecha >= '$d' AND fecha <= '$h') AS entradas,
        (SELECT COALESCE(SUM(cantidad),0) FROM movimientos WHERE producto_id = p.id AND tipo = 'Salida' AND fecha >= '$d' AND fecha <= '$h') AS salidas
        FROM productos p ORDER BY p.nombre");
}
if ($tipo == 'financiero') {
    /* Se juntan los cobros de órdenes y los ingresos/gastos en una sola lista */
    $filas = obtener_filas("SELECT fecha, 'Cobro' AS tipo, CONCAT('Orden ', orden_id, ' (', metodo, ')') AS concepto, monto FROM pagos WHERE fecha >= '$d' AND fecha <= '$h'
        UNION ALL
        SELECT fecha, tipo, concepto, monto FROM finanzas WHERE fecha >= '$d' AND fecha <= '$h'
        ORDER BY fecha");
    foreach ($filas as $r) {
        if ($r['tipo'] == 'Gasto') {
            $gastos += $r['monto'];
        } else {
            $entradas += $r['monto'];
        }
    }
}
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1><?php echo e($titulo); ?></h1><p>Del <?php echo fecha_texto($desde); ?> al <?php echo fecha_texto($hasta); ?></p></hgroup>
<p class="acciones"><a class="btn btn-secundario" href="reportes.php">Ajustar filtros</a></p></header>
<div class="tabla-contenedor">
<?php if (count($filas) == 0) { ?>
<section class="vacio"><p>Sin datos para estos filtros.</p><p class="acciones"><a class="btn btn-secundario" href="reportes.php">Ajustar filtros</a></p></section>
<?php } elseif ($tipo == 'reparaciones') { ?>
<table><caption>Órdenes del período</caption>
<thead><tr><th scope="col">Orden</th><th scope="col">Fecha</th><th scope="col">Cliente</th><th scope="col">Vehículo</th><th scope="col">Estado</th><th scope="col" class="numero">Total</th></tr></thead>
<tbody>
<?php foreach ($filas as $o) { ?>
<tr><th scope="row" data-label="Orden"><?php echo e($o['id']); ?></th><td data-label="Fecha"><?php echo fecha_texto($o['fecha']); ?></td><td data-label="Cliente"><?php echo e(nombre_cliente($o['cliente_id'])); ?></td><td data-label="Vehículo"><?php echo e(rotulo_vehiculo($o['vehiculo_id'])); ?></td><td data-label="Estado"><?php echo insignia($o['estado']); ?></td><td data-label="Total" class="numero"><?php echo moneda(total_orden($o['id'])); ?></td></tr>
<?php } ?>
</tbody></table>
<?php } elseif ($tipo == 'inventario') { ?>
<table><caption>Estado del inventario y movimientos del período</caption>
<thead><tr><th scope="col">Producto</th><th scope="col" class="numero">Entradas</th><th scope="col" class="numero">Salidas</th><th scope="col" class="numero">Stock actual</th><th scope="col" class="numero">Mínimo</th><th scope="col">Estado</th></tr></thead>
<tbody>
<?php foreach ($filas as $p) { $bajo = $p['stock'] <= $p['minimo']; ?>
<tr><th scope="row" data-label="Producto"><?php echo e($p['nombre']); ?></th><td data-label="Entradas" class="numero"><?php echo e($p['entradas']); ?></td><td data-label="Salidas" class="numero"><?php echo e($p['salidas']); ?></td><td data-label="Stock actual" class="numero"><?php echo $bajo ? '<span class="bajo-stock">' . e($p['stock']) . '</span>' : e($p['stock']); ?></td><td data-label="Mínimo" class="numero"><?php echo e($p['minimo']); ?></td><td data-label="Estado"><?php echo $bajo ? '<span class="insignia insignia-error">⚠ Bajo stock</span>' : '<span class="insignia insignia-ok">Stock normal</span>'; ?></td></tr>
<?php } ?>
</tbody></table>
<?php } else { ?>
<table><caption>Pagos, ingresos y gastos del período</caption>
<thead><tr><th scope="col">Fecha</th><th scope="col">Tipo</th><th scope="col">Concepto</th><th scope="col" class="numero">Monto</th></tr></thead>
<tbody>
<?php foreach ($filas as $r) { ?>
<tr><td data-label="Fecha"><?php echo fecha_texto($r['fecha']); ?></td><td data-label="Tipo"><span class="insignia <?php echo $r['tipo'] == 'Gasto' ? 'insignia-aviso' : 'insignia-ok'; ?>"><?php echo e($r['tipo']); ?></span></td><th scope="row" data-label="Concepto"><?php echo e($r['concepto']); ?></th><td data-label="Monto" class="numero"><?php echo ($r['tipo'] == 'Gasto' ? '−' : '') . moneda($r['monto']); ?></td></tr>
<?php } ?>
</tbody></table>
<?php } ?>
</div>
<?php if ($tipo == 'financiero' && count($filas) > 0) { ?>
<dl class="importes" style="margin-top:1rem">
<div><dt>Entradas de dinero</dt><dd><?php echo moneda($entradas); ?></dd></div>
<div><dt>Gastos</dt><dd><?php echo moneda($gastos); ?></dd></div>
<div class="destacado"><dt>Balance</dt><dd><?php echo moneda($entradas - $gastos); ?></dd></div>
</dl>
<?php } ?>
<?php include 'includes/pie.php'; ?>
