<?php
require_once 'includes/funciones.php';
$modulo = 'finanzas';
exigir_acceso($modulo);
$gestiona = puede_gestionar($modulo);

$ver = (isset($_GET['ver']) && $_GET['ver'] == 'Gasto') ? 'Gasto' : 'Ingreso';
$f_tipo = 'Ingreso';
$f_fecha = HOY;
$f_concepto = '';
$f_monto = '';
$errores = array();

if ($_POST && $gestiona) {
    $f_tipo = $_POST['tipo'];
    $f_fecha = $_POST['fecha'];
    $f_concepto = trim($_POST['concepto']);
    $f_monto = trim($_POST['monto']);

    if ($f_tipo != 'Ingreso' && $f_tipo != 'Gasto') {
        $errores['tipo'] = 'Tipo: elige Ingreso o Gasto.';
    }
    if ($f_fecha == '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $f_fecha)) {
        $errores['fecha'] = 'Fecha: este campo es obligatorio.';
    }
    if ($f_concepto == '') {
        $errores['concepto'] = 'Concepto: este campo es obligatorio.';
    }
    if ($f_monto === '') {
        $errores['monto'] = 'Monto: este campo es obligatorio.';
    } elseif (!is_numeric($f_monto) || (float)$f_monto <= 0) {
        $errores['monto'] = 'Monto: debe ser un número mayor que 0.';
    }

    if (count($errores) == 0) {
        $id = siguiente_id('finanzas', 'FIN');
        $monto = (float)$f_monto;
        $sql = $conexion->prepare("INSERT INTO finanzas (id, tipo, fecha, concepto, monto) VALUES (?, ?, ?, ?, ?)");
        $sql->bind_param("ssssd", $id, $f_tipo, $f_fecha, $f_concepto, $monto);
        $sql->execute();
        avisar('exito', $f_tipo == 'Ingreso' ? 'Ingreso registrado.' : 'Gasto registrado.');
        header('Location: finanzas.php?ver=' . $f_tipo);
        exit;
    }
}

$fila = obtener_fila("SELECT SUM(monto) AS t FROM pagos");
$total_cobros = (float)$fila['t'];
$fila = obtener_fila("SELECT SUM(monto) AS t FROM finanzas WHERE tipo = 'Ingreso'");
$total_ingresos = (float)$fila['t'];
$fila = obtener_fila("SELECT SUM(monto) AS t FROM finanzas WHERE tipo = 'Gasto'");
$total_gastos = (float)$fila['t'];

$registros = obtener_filas("SELECT * FROM finanzas WHERE tipo = '" . $ver . "' ORDER BY fecha DESC, id DESC");

$titulo = 'Finanzas';
$migas = array(array('Finanzas', null));
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1>Ingresos y gastos</h1><p>Para registrar el cobro de una orden, ábrela desde <a href="ordenes.php">Órdenes</a>.</p></hgroup></header>
<dl class="importes">
<div><dt>Cobros de órdenes</dt><dd><?php echo moneda($total_cobros); ?></dd></div>
<div><dt>Otros ingresos</dt><dd><?php echo moneda($total_ingresos); ?></dd></div>
<div><dt>Gastos del taller</dt><dd><?php echo moneda($total_gastos); ?></dd></div>
</dl>
<section aria-labelledby="h-lista">
<h2 class="solo-lectores" id="h-lista">Movimientos</h2>
<p class="acciones" style="margin-bottom:.75rem">
<a class="btn <?php echo $ver == 'Ingreso' ? 'btn-primario' : 'btn-secundario'; ?>" href="finanzas.php?ver=Ingreso"<?php echo $ver == 'Ingreso' ? ' aria-current="page"' : ''; ?>>Ingresos</a>
<a class="btn <?php echo $ver == 'Gasto' ? 'btn-primario' : 'btn-secundario'; ?>" href="finanzas.php?ver=Gasto"<?php echo $ver == 'Gasto' ? ' aria-current="page"' : ''; ?>>Gastos</a></p>
<div class="tabla-contenedor">
<?php if (count($registros) == 0) { ?>
<section class="vacio"><p>Sin registros de <?php echo $ver == 'Ingreso' ? 'ingresos' : 'gastos'; ?>.</p></section>
<?php } else { ?>
<table><caption><?php echo $ver == 'Ingreso' ? 'Otros ingresos' : 'Gastos del taller'; ?></caption>
<thead><tr><th scope="col">Fecha</th><th scope="col">Concepto</th><th scope="col" class="numero">Monto</th></tr></thead>
<tbody>
<?php foreach ($registros as $r) { ?>
<tr><td data-label="Fecha"><?php echo fecha_texto($r['fecha']); ?></td><th scope="row" data-label="Concepto"><?php echo e($r['concepto']); ?></th><td data-label="Monto" class="numero"><?php echo moneda($r['monto']); ?></td></tr>
<?php } ?>
</tbody></table>
<?php } ?>
</div></section>

<?php if ($gestiona) { ?>
<section class="tarjeta contenido-estrecho" aria-labelledby="h-reg"><h2 id="h-reg">Registrar movimiento</h2>
<form method="post" class="formulario formulario-columnas">
<?php resumen_errores($errores); ?>
<p class="campo"><label for="tipo">Tipo<span class="req" aria-hidden="true">*</span></label>
<select id="tipo" name="tipo" required><option value="Ingreso"<?php echo $f_tipo == 'Ingreso' ? ' selected' : ''; ?>>Ingreso</option><option value="Gasto"<?php echo $f_tipo == 'Gasto' ? ' selected' : ''; ?>>Gasto</option></select><?php error_campo($errores, 'tipo'); ?></p>
<p class="campo"><label for="fecha">Fecha<span class="req" aria-hidden="true">*</span></label>
<input id="fecha" name="fecha" type="date" required value="<?php echo e($f_fecha); ?>"<?php echo marca_error($errores, 'fecha'); ?>><?php error_campo($errores, 'fecha'); ?></p>
<p class="campo campo-ancho"><label for="concepto">Concepto<span class="req" aria-hidden="true">*</span></label>
<input id="concepto" name="concepto" type="text" required value="<?php echo e($f_concepto); ?>"<?php echo marca_error($errores, 'concepto'); ?>><?php error_campo($errores, 'concepto'); ?></p>
<p class="campo"><label for="monto">Monto (B/.)<span class="req" aria-hidden="true">*</span></label>
<input id="monto" name="monto" type="number" required min="0" step="0.01" value="<?php echo e($f_monto); ?>"<?php echo marca_error($errores, 'monto'); ?>><?php error_campo($errores, 'monto'); ?></p>
<p class="formulario-acciones"><button type="submit" class="btn btn-primario">Registrar</button></p>
</form></section>
<?php } ?>
<?php include 'includes/pie.php'; ?>
