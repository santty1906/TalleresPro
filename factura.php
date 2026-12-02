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
$factura = obtener_fila("SELECT * FROM facturas WHERE orden_id = '" . limpiar($id) . "'");

/* Generar la factura: solo quien gestiona finanzas, y solo si hay al menos un cobro */
if ($_POST && $gestiona && $factura == null) {
    if (cobrado($id) == 0) {
        avisar('aviso', 'Registra un cobro antes de generar la factura.');
    } else {
        $fac_id = siguiente_id('facturas', 'FAC', 4);
        $fecha = HOY;
        $sql = $conexion->prepare("INSERT INTO facturas (id, fecha, orden_id) VALUES (?, ?, ?)");
        $sql->bind_param("sss", $fac_id, $fecha, $id);
        $sql->execute();
        avisar('exito', 'Factura interna generada.');
    }
    header('Location: factura.php?orden=' . $id);
    exit;
}

$servicios = obtener_filas("SELECT s.* FROM orden_servicios os JOIN servicios s ON s.id = os.servicio_id WHERE os.orden_id = '" . limpiar($id) . "' ORDER BY s.id");
$total = total_orden($id);
$pagado = cobrado($id);

$titulo = 'Factura interna';
$migas = array(array('Finanzas', 'finanzas.php'), array('Factura interna', null));
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1>Factura interna</h1></hgroup>
<p class="acciones"><?php if ($factura != null) { ?><button type="button" class="btn btn-secundario" onclick="window.print()">Imprimir</button><?php } ?></p></header>
<section>
<?php if ($factura == null) { ?>
<?php if ($pagado == 0) { ?>
<p class="aviso aviso-aviso"><span aria-hidden="true">⚠</span><span class="aviso-texto"><strong>Aún no se puede generar la factura</strong>Registra un cobro antes de generar la factura. <a href="cobro.php?orden=<?php echo e($id); ?>">Ir a cobros</a></span></p>
<?php } else { ?>
<section class="tarjeta contenido-estrecho"><h2>Orden <?php echo e($id); ?></h2>
<p style="margin:.5rem 0 1rem">Cobrado hasta ahora: <strong><?php echo moneda($pagado); ?></strong> de <?php echo moneda($total); ?>.</p>
<?php if ($gestiona) { ?>
<form method="post"><input type="hidden" name="orden" value="<?php echo e($id); ?>"><button type="submit" class="btn btn-primario">Generar factura interna</button></form>
<?php } else { ?><p class="texto-suave">Esta orden todavía no tiene factura.</p><?php } ?>
</section>
<?php } ?>
<?php } else { ?>
<article class="factura" aria-labelledby="fac-num">
<header class="factura-cabecera"><hgroup><h2>TalleresPro</h2><p>Factura interna</p></hgroup>
<p class="texto-derecha"><strong class="factura-numero" id="fac-num"><?php echo e($factura['id']); ?></strong><br><span class="texto-suave">Fecha: <?php echo fecha_texto($factura['fecha']); ?></span></p></header>
<dl class="datos" style="margin-bottom:1rem">
<div><dt>Cliente</dt><dd><?php echo e(nombre_cliente($orden['cliente_id'])); ?></dd></div>
<div><dt>Vehículo</dt><dd><?php echo e(rotulo_vehiculo($orden['vehiculo_id'])); ?></dd></div>
<div><dt>Orden</dt><dd><?php echo e($id); ?></dd></div></dl>
<div class="tabla-contenedor" style="box-shadow:none"><table>
<caption class="solo-lectores">Detalle de la factura</caption>
<thead><tr><th scope="col">Servicio</th><th scope="col" class="texto-derecha">Precio</th></tr></thead>
<tbody>
<?php foreach ($servicios as $s) { ?>
<tr><th scope="row" data-label="Servicio"><?php echo e($s['nombre']); ?></th><td class="texto-derecha numero" data-label="Precio"><?php echo moneda($s['precio']); ?></td></tr>
<?php } ?>
</tbody>
<tfoot>
<tr><th scope="row" data-label="Total">Total</th><td class="texto-derecha numero" data-label="Importe"><?php echo moneda($total); ?></td></tr>
<tr><th scope="row" data-label="Cobrado">Cobrado</th><td class="texto-derecha numero" data-label="Importe"><?php echo moneda($pagado); ?></td></tr>
<tr><th scope="row" data-label="Saldo pendiente">Saldo pendiente</th><td class="texto-derecha numero" data-label="Importe"><?php echo moneda($total - $pagado); ?></td></tr>
</tfoot></table></div></article>
<?php } ?>
</section>
<?php include 'includes/pie.php'; ?>
