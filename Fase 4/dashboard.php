<?php
require_once 'includes/funciones.php';
$modulo = 'dashboard';
$titulo = 'Dashboard';
$migas = array(array('Dashboard', null));
exigir_acceso($modulo);

$f = obtener_fila("SELECT COUNT(*) AS n FROM ordenes WHERE estado IN ('Recibido','En reparación','Espera de repuestos')");
$pendientes = $f['n'];
$f = obtener_fila("SELECT COUNT(*) AS n FROM citas WHERE fecha = '" . HOY . "' AND estado = 'Agendada'");
$citas_hoy = $f['n'];
$f = obtener_fila("SELECT COUNT(*) AS n FROM productos WHERE activo = 1 AND stock <= minimo");
$bajos = $f['n'];
$f = obtener_fila("SELECT SUM(monto) AS t FROM pagos WHERE fecha = '" . HOY . "'");
$cobrado_hoy = (float)$f['t'];

$f = obtener_fila("SELECT SUM(monto) AS t FROM pagos");
$total_cobros = (float)$f['t'];
$f = obtener_fila("SELECT SUM(monto) AS t FROM finanzas WHERE tipo = 'Ingreso'");
$total_ingresos = (float)$f['t'];
$f = obtener_fila("SELECT SUM(monto) AS t FROM finanzas WHERE tipo = 'Gasto'");
$total_gastos = (float)$f['t'];
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1>Dashboard</h1><p>Resumen del taller al <?php echo fecha_texto(HOY); ?></p></hgroup></header>
<section aria-labelledby="h-ind"><h2 class="solo-lectores" id="h-ind">Indicadores</h2>
<ul class="indicadores">
<li><a class="indicador" href="ordenes.php"><span class="indicador-valor"><?php echo $pendientes; ?></span><span class="indicador-nombre">Trabajos pendientes</span><span class="indicador-enlace">Ver órdenes →</span></a></li>
<li><a class="indicador" href="citas.php?fecha=<?php echo HOY; ?>"><span class="indicador-valor"><?php echo $citas_hoy; ?></span><span class="indicador-nombre">Citas de hoy</span><span class="indicador-enlace">Ver agenda →</span></a></li>
<li><a class="indicador <?php echo $bajos > 0 ? 'indicador-alerta' : ''; ?>" href="inventario.php?bajo=1"><span class="indicador-valor"><?php echo $bajos > 0 ? '⚠ ' . $bajos : $bajos; ?></span><span class="indicador-nombre">Productos con poco stock</span><span class="indicador-enlace">Ver inventario →</span></a></li>
<li><a class="indicador indicador-ok" href="finanzas.php"><span class="indicador-valor"><?php echo moneda($cobrado_hoy); ?></span><span class="indicador-nombre">Cobrado hoy</span><span class="indicador-enlace">Ver finanzas →</span></a></li>
</ul></section>
<section class="tarjeta" style="margin-top:1.25rem" aria-labelledby="h-din"><h2 id="h-din">Totales de dinero</h2>
<dl class="importes">
<div><dt>Cobros de órdenes</dt><dd><?php echo moneda($total_cobros); ?></dd></div>
<div><dt>Otros ingresos</dt><dd><?php echo moneda($total_ingresos); ?></dd></div>
<div><dt>Gastos del taller</dt><dd><?php echo moneda($total_gastos); ?></dd></div>
</dl></section>
<?php include 'includes/pie.php'; ?>
