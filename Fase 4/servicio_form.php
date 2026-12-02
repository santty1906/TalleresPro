<?php
require_once 'includes/funciones.php';
$modulo = 'servicios';
exigir_acceso($modulo, true);

$id = isset($_GET['id']) ? $_GET['id'] : '';
$servicio = null;
if ($id != '') {
    $servicio = obtener_fila("SELECT * FROM servicios WHERE id = '" . limpiar($id) . "'");
    if ($servicio == null) {
        header('Location: no_encontrado.php');
        exit;
    }
}

$nombre = $servicio ? $servicio['nombre'] : '';
$descripcion = $servicio ? $servicio['descripcion'] : '';
$precio = $servicio ? $servicio['precio'] : '';
$errores = array();

if ($_POST) {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = trim($_POST['precio']);

    if ($nombre == '') {
        $errores['nombre'] = 'Nombre del servicio: este campo es obligatorio.';
    } elseif (obtener_fila("SELECT id FROM servicios WHERE nombre = '" . limpiar($nombre) . "' AND id <> '" . limpiar($id) . "'") != null) {
        $errores['nombre'] = 'Nombre del servicio: ya existe un servicio con ese nombre.';
    }
    if ($precio == '') {
        $errores['precio'] = 'Precio: este campo es obligatorio.';
    } elseif (!is_numeric($precio) || $precio <= 0) {
        $errores['precio'] = 'Precio: el precio debe ser mayor que 0.';
    }

    if (count($errores) == 0) {
        $precio = (float)$precio;
        if ($servicio) {
            $sql = $conexion->prepare("UPDATE servicios SET nombre = ?, descripcion = ?, precio = ? WHERE id = ?");
            $sql->bind_param("ssds", $nombre, $descripcion, $precio, $id);
            $sql->execute();
            avisar('exito', 'Servicio actualizado.');
        } else {
            $nuevo_id = siguiente_id('servicios', 'SRV');
            $sql = $conexion->prepare("INSERT INTO servicios (id, nombre, descripcion, precio) VALUES (?, ?, ?, ?)");
            $sql->bind_param("sssd", $nuevo_id, $nombre, $descripcion, $precio);
            $sql->execute();
            avisar('exito', 'Servicio guardado.');
        }
        header('Location: servicios.php');
        exit;
    }
}

$titulo = $servicio ? 'Editar servicio' : 'Registrar servicio';
$migas = array(array('Servicios', 'servicios.php'), array($servicio ? 'Editar' : 'Nuevo', null));
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1><?php echo $titulo; ?></h1></hgroup></header>
<section class="tarjeta contenido-estrecho">
<form method="post" class="formulario formulario-columnas">
<?php resumen_errores($errores); ?>
<p class="campo campo-ancho"><label for="nombre">Nombre del servicio<span class="req" aria-hidden="true">*</span></label>
<input id="nombre" name="nombre" type="text" required value="<?php echo e($nombre); ?>"<?php echo marca_error($errores, 'nombre'); ?>>
<?php error_campo($errores, 'nombre'); ?></p>
<p class="campo campo-ancho"><label for="descripcion">Descripción</label>
<textarea id="descripcion" name="descripcion" rows="3"><?php echo e($descripcion); ?></textarea>
<span class="campo-ayuda">Opcional.</span></p>
<p class="campo"><label for="precio">Precio (B/.)<span class="req" aria-hidden="true">*</span></label>
<input id="precio" name="precio" type="number" required min="0" step="0.01" inputmode="decimal" value="<?php echo e($precio); ?>"<?php echo marca_error($errores, 'precio'); ?>>
<?php error_campo($errores, 'precio'); ?></p>
<p class="formulario-acciones"><button type="submit" class="btn btn-primario">Guardar</button>
<a class="btn btn-secundario" href="servicios.php">Cancelar</a></p>
</form>
</section>
<?php include 'includes/pie.php'; ?>
