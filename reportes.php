<?php
require_once 'includes/funciones.php';
$modulo = 'reportes';
$titulo = 'Reportes';
$migas = array(array('Reportes', null));
exigir_acceso($modulo);
$desde = substr(HOY, 0, 8) . '01';
$hasta = HOY;
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1>Reportes</h1><p>Elige el tipo de reporte y el rango de fechas.</p></hgroup></header>
<section class="tarjeta contenido-estrecho">
<form class="formulario formulario-columnas" action="reporte_resultado.php" method="get">
<p class="campo campo-ancho"><label for="tipo">Tipo de reporte<span class="req" aria-hidden="true">*</span></label>
<select id="tipo" name="tipo" required><option value="reparaciones">Reparaciones</option><option value="inventario">Inventario</option><option value="financiero">Financiero (pagos, ingresos y gastos)</option></select></p>
<p class="campo"><label for="desde">Desde<span class="req" aria-hidden="true">*</span></label><input id="desde" name="desde" type="date" required value="<?php echo $desde; ?>"></p>
<p class="campo"><label for="hasta">Hasta<span class="req" aria-hidden="true">*</span></label><input id="hasta" name="hasta" type="date" required value="<?php echo $hasta; ?>"></p>
<p class="formulario-acciones"><button type="submit" class="btn btn-primario">Generar reporte</button></p>
</form></section>
<?php include 'includes/pie.php'; ?>
