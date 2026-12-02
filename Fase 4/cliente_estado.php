<?php
/* Desactivar o reactivar un cliente. Primero pide confirmación, como remove.php del laboratorio. */
require_once 'includes/funciones.php';
$modulo = 'clientes';
exigir_acceso($modulo, true);

$id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : '');
$c = obtener_fila("SELECT * FROM clientes WHERE id = '" . limpiar($id) . "'");
if ($c == null) {
    header('Location: no_encontrado.php');
    exit;
}
$activo = $c['activo'];

/* Cuántas órdenes activas tiene (para avisar antes de desactivar) */
$ordenes = obtener_filas("SELECT estado FROM ordenes WHERE cliente_id = '" . limpiar($id) . "'");
$activas = 0;
foreach ($ordenes as $o) {
    if (orden_activa($o['estado'])) {
        $activas++;
    }
}

if ($_POST) {
    $nuevo = $activo ? 0 : 1;
    $sql = $conexion->prepare("UPDATE clientes SET activo = ? WHERE id = ?");
    $sql->bind_param("is", $nuevo, $id);
    $sql->execute();
    avisar('exito', $nuevo ? 'Cliente reactivado.' : 'Cliente desactivado.');
    header('Location: ' . ($nuevo ? 'cliente_detalle.php?id=' . $id : 'clientes.php'));
    exit;
}

$titulo = $activo ? 'Desactivar cliente' : 'Reactivar cliente';
$migas = array(array('Clientes', 'clientes.php'), array($c['nombre'], 'cliente_detalle.php?id=' . $id), array($activo ? 'Desactivar' : 'Reactivar', null));
include 'includes/cabecera.php';
?>
<section class="tarjeta contenido-estrecho">
<h1><?php echo $activo ? '¿Desactivar cliente?' : '¿Reactivar cliente?'; ?></h1>
<?php if ($activo) { ?>
<p><?php echo e($c['nombre']); ?> dejará de aparecer como activo. No se borra: sus datos y su historial se conservan.<?php if ($activas > 0) { echo ' Tiene ' . $activas . ($activas == 1 ? ' orden activa.' : ' órdenes activas.'); } ?></p>
<?php } else { ?>
<p><?php echo e($c['nombre']); ?> volverá a aparecer como activo. Sus datos y su historial se conservan.</p>
<?php } ?>
<form method="post" class="formulario">
<input type="hidden" name="id" value="<?php echo e($id); ?>">
<p class="formulario-acciones"><a class="btn btn-secundario" href="cliente_detalle.php?id=<?php echo e($id); ?>">Cancelar</a>
<button type="submit" class="btn <?php echo $activo ? 'btn-peligro-solido' : 'btn-primario'; ?>"><?php echo $activo ? 'Desactivar' : 'Reactivar'; ?></button></p>
</form>
</section>
<?php include 'includes/pie.php'; ?>
