<?php
require_once 'includes/funciones.php';
$sin_modulo = true;
$titulo = 'No encontrado';
$migas = array(array('No encontrado', null));
include 'includes/cabecera.php';
?>
<section class="tarjeta contenido-estrecho vacio" style="text-align:left"><h1>Página no encontrada</h1><p style="margin-top:.5rem">La página o el registro que buscas no existe.</p><p><a class="btn btn-primario" href="<?php echo INICIO[$rol]; ?>">Volver a mi inicio</a></p></section>
<?php include 'includes/pie.php'; ?>
