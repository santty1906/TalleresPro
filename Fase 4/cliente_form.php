<?php
require_once 'includes/funciones.php';
$modulo = 'clientes';
exigir_acceso($modulo, true);

/* Si viene un id en la dirección, se está editando ese cliente */
$id = isset($_GET['id']) ? $_GET['id'] : '';
$cliente = null;
if ($id != '') {
    $cliente = obtener_fila("SELECT * FROM clientes WHERE id = '" . limpiar($id) . "'");
    if ($cliente == null) {
        header('Location: no_encontrado.php');
        exit;
    }
}

/* Valores que se muestran en el formulario */
$nombre = $cliente ? $cliente['nombre'] : '';
$documento = $cliente ? $cliente['documento'] : '';
$telefono = $cliente ? $cliente['telefono'] : '';
$correo = $cliente ? $cliente['correo'] : '';
$errores = array();

/* Cuando se envía el formulario */
if ($_POST) {
    $nombre = trim($_POST['nombre']);
    $documento = trim($_POST['documento']);
    $telefono = trim($_POST['telefono']);
    $correo = trim($_POST['correo']);

    /* Validaciones */
    if ($nombre == '') {
        $errores['nombre'] = 'Nombre: este campo es obligatorio.';
    }
    if ($documento == '') {
        $errores['documento'] = 'Documento: este campo es obligatorio.';
    } else {
        $otro = obtener_fila("SELECT id FROM clientes WHERE documento = '" . limpiar($documento) . "' AND id <> '" . limpiar($id) . "'");
        if ($otro != null) {
            $errores['documento'] = 'Documento: ya existe un cliente con ese documento.';
        }
    }
    if ($correo != '' && !correo_valido($correo)) {
        $errores['correo'] = 'Correo: escribe un correo válido, por ejemplo nombre@correo.com.';
    }

    /* Si no hay errores, se guarda */
    if (count($errores) == 0) {
        if ($cliente) {
            $sql = $conexion->prepare("UPDATE clientes SET nombre = ?, documento = ?, telefono = ?, correo = ? WHERE id = ?");
            $sql->bind_param("sssss", $nombre, $documento, $telefono, $correo, $id);
            $sql->execute();
            avisar('exito', 'Cliente actualizado.');
            $idFinal = $id;
        } else {
            $idFinal = siguiente_id('clientes', 'CLI');
            $sql = $conexion->prepare("INSERT INTO clientes (id, nombre, documento, telefono, correo, activo) VALUES (?, ?, ?, ?, ?, 1)");
            $sql->bind_param("sssss", $idFinal, $nombre, $documento, $telefono, $correo);
            $sql->execute();
            avisar('exito', 'Cliente guardado.');
        }
        header('Location: cliente_detalle.php?id=' . $idFinal);
        exit;
    }
}

$titulo = $cliente ? 'Editar cliente' : 'Registrar cliente';
$migas = array(array('Clientes', 'clientes.php'), array($cliente ? 'Editar' : 'Nuevo', null));
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1><?php echo $titulo; ?></h1></hgroup></header>
<section class="tarjeta contenido-estrecho">
<form method="post" class="formulario formulario-columnas">
<?php resumen_errores($errores); ?>
<p class="campo campo-ancho"><label for="nombre">Nombre<span class="req" aria-hidden="true">*</span></label>
<input id="nombre" name="nombre" type="text" required autocomplete="off" value="<?php echo e($nombre); ?>"<?php echo marca_error($errores, 'nombre'); ?>>
<?php error_campo($errores, 'nombre'); ?></p>
<p class="campo"><label for="documento">Documento<span class="req" aria-hidden="true">*</span></label>
<input id="documento" name="documento" type="text" required value="<?php echo e($documento); ?>"<?php echo marca_error($errores, 'documento'); ?>>
<span class="campo-ayuda">Cédula o RUC.</span><?php error_campo($errores, 'documento'); ?></p>
<p class="campo"><label for="telefono">Teléfono</label>
<input id="telefono" name="telefono" type="text" inputmode="tel" value="<?php echo e($telefono); ?>"></p>
<p class="campo campo-ancho"><label for="correo">Correo</label>
<input id="correo" name="correo" type="email" value="<?php echo e($correo); ?>"<?php echo marca_error($errores, 'correo'); ?>>
<?php error_campo($errores, 'correo'); ?></p>
<p class="formulario-acciones"><button type="submit" class="btn btn-primario">Guardar</button>
<a class="btn btn-secundario" href="<?php echo $cliente ? 'cliente_detalle.php?id=' . e($id) : 'clientes.php'; ?>">Cancelar</a></p>
</form>
</section>
<?php include 'includes/pie.php'; ?>
