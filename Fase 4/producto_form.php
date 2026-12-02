<?php
require_once 'includes/funciones.php';
$modulo = 'inventario';
exigir_acceso($modulo, true);

$id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : '');
$producto = null;
if ($id != '') {
    $producto = obtener_fila("SELECT * FROM productos WHERE id = '" . limpiar($id) . "'");
    if ($producto == null) {
        header('Location: no_encontrado.php');
        exit;
    }
}

$nombre = $producto ? $producto['nombre'] : '';
$stock = $producto ? $producto['stock'] : '';
$minimo = $producto ? $producto['minimo'] : '';
$errores = array();

if ($_POST) {
    $nombre = trim($_POST['nombre']);
    $minimo = trim($_POST['minimo']);
    if (!$producto) {
        $stock = trim($_POST['stock']);
    }

    if ($nombre == '') {
        $errores['nombre'] = 'Nombre del producto: este campo es obligatorio.';
    } else {
        $otro = obtener_fila("SELECT id FROM productos WHERE LOWER(nombre) = LOWER('" . limpiar($nombre) . "') AND id <> '" . limpiar($id) . "'");
        if ($otro != null) {
            $errores['nombre'] = 'Nombre del producto: ya existe un producto con ese nombre.';
        }
    }
    if (!$producto) {
        if ($stock === '') {
            $errores['stock'] = 'Stock inicial: este campo es obligatorio.';
        } elseif (!preg_match("/^[0-9]+$/", $stock)) {
            $errores['stock'] = 'Stock inicial: escribe un número entero (0 o más).';
        }
    }
    if ($minimo === '') {
        $errores['minimo'] = 'Stock mínimo: este campo es obligatorio.';
    } elseif (!preg_match("/^[0-9]+$/", $minimo)) {
        $errores['minimo'] = 'Stock mínimo: escribe un número entero (0 o más).';
    }

    if (count($errores) == 0) {
        if ($producto) {
            $sql = $conexion->prepare("UPDATE productos SET nombre = ?, minimo = ? WHERE id = ?");
            $sql->bind_param("sis", $nombre, $minimo, $id);
            $sql->execute();
            avisar('exito', 'Producto actualizado.');
        } else {
            $nuevo = siguiente_id('productos', 'PRD');
            $sql = $conexion->prepare("INSERT INTO productos (id, nombre, stock, minimo, activo) VALUES (?, ?, ?, ?, 1)");
            $sql->bind_param("ssii", $nuevo, $nombre, $stock, $minimo);
            $sql->execute();
            avisar('exito', 'Producto guardado.');
        }
        header('Location: inventario.php');
        exit;
    }
}

$titulo = $producto ? 'Editar producto' : 'Registrar producto';
$migas = array(array('Inventario', 'inventario.php'), array($producto ? 'Editar' : 'Nuevo', null));
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1><?php echo $titulo; ?></h1></hgroup></header>
<section class="tarjeta contenido-estrecho">
<form method="post" class="formulario formulario-columnas">
<input type="hidden" name="id" value="<?php echo e($id); ?>">
<?php resumen_errores($errores); ?>
<p class="campo campo-ancho"><label for="nombre">Nombre del producto<span class="req" aria-hidden="true">*</span></label>
<input id="nombre" name="nombre" type="text" required value="<?php echo e($nombre); ?>"<?php echo marca_error($errores, 'nombre'); ?>><?php error_campo($errores, 'nombre'); ?></p>
<?php if ($producto) { ?>
<p class="campo"><span class="etiqueta">Stock actual</span><span class="numero"><?php echo e($stock); ?></span></p>
<?php } else { ?>
<p class="campo"><label for="stock">Stock inicial<span class="req" aria-hidden="true">*</span></label>
<input id="stock" name="stock" type="number" required min="0" step="1" value="<?php echo e($stock); ?>"<?php echo marca_error($errores, 'stock'); ?>><?php error_campo($errores, 'stock'); ?></p>
<?php } ?>
<p class="campo"><label for="minimo">Stock mínimo<span class="req" aria-hidden="true">*</span></label>
<input id="minimo" name="minimo" type="number" required min="0" step="1" value="<?php echo e($minimo); ?>"<?php echo marca_error($errores, 'minimo'); ?>>
<span class="campo-ayuda">Al llegar a esta cantidad se muestra el aviso de stock bajo.</span><?php error_campo($errores, 'minimo'); ?></p>
<?php if ($producto) { ?><p class="campo-ayuda campo-ancho">El stock solo cambia registrando entradas y salidas.</p><?php } ?>
<p class="formulario-acciones"><button type="submit" class="btn btn-primario">Guardar</button><a class="btn btn-secundario" href="inventario.php">Cancelar</a></p>
</form></section>
<?php include 'includes/pie.php'; ?>
