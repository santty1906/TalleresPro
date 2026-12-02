<?php
/* Cancelar una cita. Primero pide confirmación. */
require_once 'includes/funciones.php';
$modulo = 'citas';
exigir_acceso($modulo, true);

$id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : '');
$cita = obtener_fila("SELECT * FROM citas WHERE id = '" . limpiar($id) . "'");
if ($cita == null) {
    header('Location: no_encontrado.php');
    exit;
}

if ($_POST) {
    $sql = $conexion->prepare("UPDATE citas SET estado = 'Cancelada' WHERE id = ?");
    $sql->bind_param("s", $id);
    $sql->execute();
    avisar('exito', 'Cita cancelada.');
    header('Location: citas.php?fecha=' . $cita['fecha']);
    exit;
}

$titulo = 'Cancelar cita';
$migas = array(array('Citas', 'citas.php'), array('Cancelar', null));
include 'includes/cabecera.php';
?>
<section class="tarjeta contenido-estrecho">
<h1>¿Cancelar cita?</h1>
<p>Se cancelará la cita de <?php echo e(nombre_cliente($cita['cliente_id'])); ?> del <?php echo fecha_texto($cita['fecha']); ?> a las <?php echo e($cita['hora']); ?>.</p>
<form method="post" class="formulario">
<input type="hidden" name="id" value="<?php echo e($id); ?>">
<p class="formulario-acciones"><a class="btn btn-secundario" href="citas.php?fecha=<?php echo e($cita['fecha']); ?>">Volver</a>
<button type="submit" class="btn btn-peligro-solido">Cancelar cita</button></p>
</form>
</section>
<?php include 'includes/pie.php'; ?>
