<?php
require_once 'includes/funciones.php';
$modulo = 'finanzas';
exigir_acceso($modulo);
$gestiona = puede_gestionar($modulo);

$id = isset($_GET['orden']) ? $_GET['orden'] : (isset($_POST['orden']) ? $_POST['orden'] : '');
$orden = obtener_fila("SELECT * FROM ordenes WHERE id = '" . limpiar($id) . "'");
if ($orden == null) {
    header('Location: no_encontrado.php');
    exit;
}
$volver = puede_ver('orden-detalle') ? 'orden_detalle.php?id=' . $id : 'ordenes.php';
$monto = '';
$metodo = '';
$errores = array();

if ($_POST && $gestiona) {
    $monto = trim($_POST['monto']);
    $metodo = $_POST['metodo'];
    $saldo_actual = saldo($id);

    if ($monto === '') {
        $errores['monto'] = 'Monto recibido: este campo es obligatorio.';
    } elseif (!is_numeric($monto) || (float)$monto <= 0) {
        $errores['monto'] = 'Monto recibido: debe ser un número mayor que 0.';
    } elseif ((float)$monto > $saldo_actual + 0.000001) {
        /* No se acepta cobrar más de lo que falta por pagar */
        $errores['monto'] = 'Monto recibido: supera el saldo (' . moneda($saldo_actual) . '). Ajusta el monto.';
    }
    if (!in_array($metodo, array('Efectivo', 'Tarjeta', 'Transferencia', 'Yappy'))) {
        $errores['metodo'] = 'Método de pago: elige un método.';
    }

    if (count($errores) == 0) {
        $pago_id = siguiente_id('pagos', 'PAG');
        $fecha = HOY;
        $m = (float)$monto;
        $sql = $conexion->prepare("INSERT INTO pagos (id, fecha, orden_id, monto, metodo) VALUES (?, ?, ?, ?, ?)");
        $sql->bind_param("sssds", $pago_id, $fecha, $id, $m, $metodo);
        $sql->execute();
        avisar('exito', 'Pago registrado. Saldo pendiente: ' . moneda(saldo($id)) . '.');
        header('Location: ' . $volver);
        exit;
    }
}

$pagos = obtener_filas("SELECT * FROM pagos WHERE orden_id = '" . limpiar($id) . "' ORDER BY id");
$total = total_orden($id);
$pagado = cobrado($id);

$titulo = 'Cobro ' . $id;
$migas = array(array('Finanzas', 'finanzas.php'), array('Cobrar orden', null));
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1>Cobro de la orden <?php echo e($id); ?></h1></hgroup></header>
<dl class="importes contenido-estrecho">
<div><dt>Total</dt><dd><?php echo moneda($total); ?></dd></div>
<div><dt>Cobrado</dt><dd><?php echo moneda($pagado); ?></dd></div>
<div class="destacado"><dt>Saldo pendiente</dt><dd><?php echo moneda($total - $pagado); ?></dd></div>
</dl>
<section class="contenido-estrecho" aria-labelledby="h-pag"><h2 id="h-pag" style="margin-bottom:.6rem">Pagos registrados</h2>
<div class="tabla-contenedor">
<?php if (count($pagos) == 0) { ?>
<section class="vacio"><p>Esta orden aún no tiene pagos registrados.</p></section>
<?php } else { ?>
<table><caption>Pagos de la orden</caption>
<thead><tr><th scope="col">Fecha</th><th scope="col">Método</th><th scope="col" class="numero">Monto</th></tr></thead>
<tbody>
<?php foreach ($pagos as $p) { ?>
<tr><td data-label="Fecha"><?php echo fecha_texto($p['fecha']); ?></td><th scope="row" data-label="Método"><?php echo e($p['metodo']); ?></th><td data-label="Monto" class="numero"><?php echo moneda($p['monto']); ?></td></tr>
<?php } ?>
</tbody></table>
<?php } ?>
</div></section>

<?php if ($gestiona) { ?>
<section class="tarjeta contenido-estrecho" aria-labelledby="h-reg"><h2 id="h-reg">Registrar cobro</h2>
<?php if ($total - $pagado <= 0) { ?>
<p>La orden está pagada por completo. No hay saldo pendiente.</p>
<?php } else { ?>
<form method="post" class="formulario formulario-columnas">
<input type="hidden" name="orden" value="<?php echo e($id); ?>">
<?php resumen_errores($errores); ?>
<p class="campo"><label for="monto">Monto recibido (B/.)<span class="req" aria-hidden="true">*</span></label>
<input id="monto" name="monto" type="number" required min="0" step="0.01" value="<?php echo e($monto); ?>"<?php echo marca_error($errores, 'monto'); ?>><?php error_campo($errores, 'monto'); ?></p>
<p class="campo"><label for="metodo">Método de pago<span class="req" aria-hidden="true">*</span></label>
<select id="metodo" name="metodo" required<?php echo marca_error($errores, 'metodo'); ?>><option value="">Elige un método</option>
<?php foreach (array('Efectivo', 'Tarjeta', 'Transferencia', 'Yappy') as $m) { ?><option<?php echo $m == $metodo ? ' selected' : ''; ?>><?php echo $m; ?></option><?php } ?>
</select><?php error_campo($errores, 'metodo'); ?></p>
<p class="formulario-acciones"><button type="submit" class="btn btn-primario">Confirmar pago</button><a class="btn btn-secundario" href="<?php echo e($volver); ?>">Volver a la orden</a></p>
</form>
<?php } ?>
</section>
<?php } ?>
<p class="relacionados contenido-estrecho"><a class="btn btn-secundario" href="factura.php?orden=<?php echo e($id); ?>">Ir a la factura interna</a><a class="btn btn-secundario" href="<?php echo e($volver); ?>">Volver a la orden</a></p>
<?php include 'includes/pie.php'; ?>
