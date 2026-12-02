<?php
require_once 'includes/funciones.php';
$modulo = 'orden-detalle';
exigir_acceso($modulo);
$gestiona = puede_gestionar('orden-detalle');   /* solo el técnico cambia estado, diagnóstico y tareas */
$rol = $_SESSION['usuario']['rol'];

$id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : '');
$orden = obtener_fila("SELECT * FROM ordenes WHERE id = '" . limpiar($id) . "'");
if ($orden == null) {
    header('Location: no_encontrado.php');
    exit;
}
$tareas = obtener_filas("SELECT * FROM orden_tareas WHERE orden_id = '" . limpiar($id) . "' ORDER BY posicion");
$errores = array();
$estado = $orden['estado'];
$diagnostico = $orden['diagnostico'];

if ($_POST && $gestiona) {
    $estado = $_POST['estado'];
    $diagnostico = trim($_POST['diagnostico']);

    /* El estado solo puede cambiar a los que permite la lista de transiciones */
    if ($estado != $orden['estado'] && !in_array($estado, TRANSICIONES[$orden['estado']])) {
        $errores['estado'] = 'Estado: no se puede pasar de "' . $orden['estado'] . '" a "' . $estado . '".';
    }
    if ($estado == 'Listo' && $diagnostico == '') {
        $errores['diagnostico'] = 'Diagnóstico: escribe el diagnóstico antes de marcar la orden como Listo.';
    }

    if (count($errores) == 0) {
        $sql = $conexion->prepare("UPDATE ordenes SET estado = ?, diagnostico = ? WHERE id = ?");
        $sql->bind_param("sss", $estado, $diagnostico, $id);
        $sql->execute();

        /* Tareas: se marcan como hechas las que vengan con la casilla activada */
        $hechas = isset($_POST['hecha']) ? $_POST['hecha'] : array();
        foreach ($tareas as $t) {
            $valor = in_array($t['posicion'], $hechas) ? 1 : 0;
            $sql = $conexion->prepare("UPDATE orden_tareas SET hecha = ? WHERE orden_id = ? AND posicion = ?");
            $sql->bind_param("isi", $valor, $id, $t['posicion']);
            $sql->execute();
        }
        /* Tarea nueva (si se escribió una) */
        $nueva = trim($_POST['nueva_tarea']);
        if ($nueva != '') {
            $posicion = count($tareas);
            $sql = $conexion->prepare("INSERT INTO orden_tareas (orden_id, posicion, texto, hecha) VALUES (?, ?, ?, 0)");
            $sql->bind_param("sis", $id, $posicion, $nueva);
            $sql->execute();
        }
        avisar('exito', 'Orden actualizada.');
        header('Location: orden_detalle.php?id=' . $id);
        exit;
    }
}

$servicios = obtener_filas("SELECT s.* FROM orden_servicios os JOIN servicios s ON s.id = os.servicio_id WHERE os.orden_id = '" . limpiar($id) . "' ORDER BY s.id");
$tecnico = obtener_fila("SELECT nombre FROM usuarios WHERE id = '" . limpiar((string)$orden['tecnico_id']) . "'");
$siguientes = TRANSICIONES[$orden['estado']];
$total = total_orden($id);
$pagado = cobrado($id);

$titulo = $orden['id'];
$migas = array(array('Órdenes', 'ordenes.php'), array('Detalle', null));
include 'includes/cabecera.php';

$cliente = e(nombre_cliente($orden['cliente_id']));
if (puede_ver('clientes')) {
    $cliente = '<a href="cliente_detalle.php?id=' . e($orden['cliente_id']) . '">' . $cliente . '</a>';
}
?>
<header class="pagina-cabecera"><hgroup><h1>Orden <?php echo e($orden['id']); ?></h1><p>Creada el <?php echo fecha_texto($orden['fecha']); ?></p></hgroup></header>

<section class="tarjeta" aria-labelledby="h-res"><h2 id="h-res">Resumen</h2>
<dl class="datos">
<div><dt>Cliente</dt><dd><?php echo $cliente; ?></dd></div>
<div><dt>Vehículo</dt><dd><?php echo e(rotulo_vehiculo($orden['vehiculo_id'])); ?></dd></div>
<div><dt>Técnico asignado</dt><dd><?php echo $tecnico ? e($tecnico['nombre']) : 'Sin asignar'; ?></dd></div>
<div><dt>Problema informado</dt><dd><?php echo e($orden['problema']); ?></dd></div>
</dl>
<h3 style="margin:1.25rem 0 .5rem">Servicios</h3>
<div class="tabla-contenedor">
<?php if (count($servicios) == 0) { ?>
<section class="vacio"><p>Esta orden no tiene servicios asociados.</p></section>
<?php } else { ?>
<table><caption>Servicios de la orden</caption>
<thead><tr><th scope="col">Servicio</th><th scope="col" class="numero">Precio</th></tr></thead>
<tbody>
<?php foreach ($servicios as $s) { ?>
<tr><th scope="row" data-label="Servicio"><?php echo e($s['nombre']); ?></th><td data-label="Precio" class="numero"><?php echo moneda($s['precio']); ?></td></tr>
<?php } ?>
</tbody></table>
<?php } ?>
</div>
<dl class="importes" style="margin-top:1rem">
<div><dt>Total</dt><dd><?php echo moneda($total); ?></dd></div>
<div><dt>Cobrado</dt><dd><?php echo moneda($pagado); ?></dd></div>
<div class="destacado"><dt>Saldo pendiente</dt><dd><?php echo moneda($total - $pagado); ?></dd></div>
</dl></section>

<form method="post" class="pila">
<input type="hidden" name="id" value="<?php echo e($id); ?>">
<?php resumen_errores($errores); ?>
<section class="tarjeta formulario" aria-labelledby="h-est"><h2 id="h-est">Estado y diagnóstico</h2>
<?php if ($gestiona) { ?>
<p class="campo"><label for="estado">Estado</label>
<select id="estado" name="estado"<?php echo count($siguientes) == 0 ? ' disabled' : ''; ?><?php echo marca_error($errores, 'estado'); ?>>
<option><?php echo e($orden['estado']); ?></option>
<?php foreach ($siguientes as $s) { ?><option<?php echo $s == $estado ? ' selected' : ''; ?>><?php echo e($s); ?></option><?php } ?>
</select>
<?php if (count($siguientes) == 0) { ?>
<input type="hidden" name="estado" value="<?php echo e($orden['estado']); ?>">
<span class="campo-ayuda">Una orden <?php echo $orden['estado'] == 'Cancelada' ? 'cancelada' : 'entregada'; ?> ya no cambia de estado.</span>
<?php } ?>
<?php error_campo($errores, 'estado'); ?></p>
<p class="campo"><label for="diagnostico">Diagnóstico</label>
<textarea id="diagnostico" name="diagnostico" rows="3"<?php echo marca_error($errores, 'diagnostico'); ?>><?php echo e($diagnostico); ?></textarea>
<?php error_campo($errores, 'diagnostico'); ?></p>
<?php } else { ?>
<p class="campo"><span class="etiqueta">Estado</span><span><?php echo insignia($orden['estado']); ?></span></p>
<p class="campo"><span class="etiqueta">Diagnóstico</span><span><?php echo $orden['diagnostico'] != '' ? e($orden['diagnostico']) : '<span class="texto-suave">Aún no hay diagnóstico registrado.</span>'; ?></span></p>
<?php } ?>
</section>

<section class="tarjeta" aria-labelledby="h-tar"><h2 id="h-tar">Tareas</h2>
<ul class="tareas">
<?php if (count($tareas) == 0) { ?>
<li class="texto-suave" style="border:0;background:none">Aún no hay tareas registradas.</li>
<?php } ?>
<?php foreach ($tareas as $t) { ?>
<?php if ($gestiona) { ?>
<li class="<?php echo $t['hecha'] ? 'hecha' : ''; ?>"><label class="opcion"><input type="checkbox" name="hecha[]" value="<?php echo e($t['posicion']); ?>"<?php echo $t['hecha'] ? ' checked' : ''; ?>><span><?php echo e($t['texto']); ?></span></label></li>
<?php } else { ?>
<li class="<?php echo $t['hecha'] ? 'hecha' : ''; ?>"><span><?php echo $t['hecha'] ? '✔ ' : '○ '; ?><?php echo e($t['texto']); ?></span><span class="solo-lectores"><?php echo $t['hecha'] ? ' (hecha)' : ' (pendiente)'; ?></span></li>
<?php } ?>
<?php } ?>
</ul>
<?php if ($gestiona) { ?>
<p class="agregar-tarea"><label for="nueva_tarea" class="solo-lectores">Nueva tarea</label>
<input id="nueva_tarea" name="nueva_tarea" type="text" placeholder="Describe la tarea (se agrega al guardar)"></p>
<?php } ?>
</section>
<?php if ($gestiona) { ?>
<p class="formulario-acciones"><button type="submit" class="btn btn-primario">Guardar cambios</button></p>
<?php } ?>
</form>

<?php if ($rol == 'admvo' || $rol == 'admin') { ?>
<section class="tarjeta" aria-labelledby="h-rel"><h2 id="h-rel">Cobro y factura</h2>
<p class="relacionados">
<?php if ($rol == 'admvo') { ?>
<a class="btn btn-secundario" href="cobro.php?orden=<?php echo e($id); ?>">Cobrar</a>
<a class="btn btn-secundario" href="factura.php?orden=<?php echo e($id); ?>">Generar factura interna</a>
<?php } else { ?>
<a class="btn btn-secundario" href="cobro.php?orden=<?php echo e($id); ?>">Consultar cobros</a>
<a class="btn btn-secundario" href="factura.php?orden=<?php echo e($id); ?>">Consultar factura</a>
<?php } ?>
</p></section>
<?php } ?>
<?php include 'includes/pie.php'; ?>
