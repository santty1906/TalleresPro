<?php
require_once 'includes/funciones.php';
$sin_modulo = true;
$titulo = 'Sin permiso';
$migas = array(array('Sin permiso', null));
include 'includes/cabecera.php';
?>
<section class="tarjeta contenido-estrecho vacio" style="text-align:left"><h1>Sin permiso</h1><p style="margin-top:.5rem">No tienes permiso para ver esta sección.</p><p><a class="btn btn-primario" href="<?php echo INICIO[$rol]; ?>">Volver a mi inicio</a></p></section>
<?php include 'includes/pie.php'; ?>
