<?php
require_once 'includes/funciones.php';
$modulo = 'inventario';
exigir_acceso($modulo, true);

$tipo = isset($_GET['tipo']) && $_GET['tipo'] == 'Entrada' ? 'Entrada' : 'Salida';
$producto_id = isset($_GET['producto']) ? $_GET['producto'] : '';
$cantidad = '';
$orden_id = '';
$errores = array();

if ($_POST) {
    $tipo = $_POST['tipo'] == 'Entrada' ? 'Entrada' : 'Salida';
    $producto_id = $_POST['producto_id'];
    $cantidad = trim($_POST['cantidad']);
    $orden_id = $tipo == 'Salida' ? $_POST['orden_id'] : '';

    $producto = null;
    if ($producto_id == '') {
        $errores['producto_id'] = 'Producto: este campo es obligatorio.';
    } else {
        $producto = obtener_fila("SELECT * FROM productos WHERE id = '" . limpiar($producto_id) . "' AND activo = 1");
        if ($producto == null) {
            $errores['producto_id'] = 'Producto: el producto no existe.';
        }
    }
    if ($cantidad === '') {
        $errores['cantidad'] = 'Cantidad: este campo es obligatorio.';
    } elseif (!preg_match("/^[0-9]+$/", $cantidad) || (int)$cantidad <= 0) {
        $errores['cantidad'] = 'Cantidad: debe ser un número entero mayor que 0.';
    } elseif ($producto != null && $tipo == 'Salida' && (int)$cantidad > $producto['stock']) {
        $errores['cantidad'] = 'Cantidad: stock disponible: ' . $producto['stock'] . '. Reduce la cantidad.';
    }
    if ($orden_id != '') {
        if (obtener_fila("SELECT id FROM ordenes WHERE id = '" . limpiar($orden_id) . "'") == null) {
            $errores['orden_id'] = 'Orden asociada: la orden no existe.';
        }
    }

    if (count($errores) == 0) {
        $cant = (int)$cantidad;
        $nuevo_stock = $tipo == 'Salida' ? $producto['stock'] - $cant : $producto['stock'] + $cant;
        $mov_id = siguiente_id('movimientos', 'MOV');
        $fecha = HOY;
        $orden = ($orden_id == '') ? null : $orden_id;

        /* El movimiento y el cambio de stock se guardan juntos */
        $conexion->begin_transaction();
        $sql = $conexion->prepare("INSERT INTO movimientos (id, fecha, producto_id, tipo, cantidad, orden_id) VALUES (?, ?, ?, ?, ?, ?)");
        $sql->bind_param("ssssis", $mov_id, $fecha, $producto_id, $tipo, $cant, $orden);
        $sql->execute();
        $sql = $conexion->prepare("UPDATE productos SET stock = ? WHERE id = ?");
        $sql->bind_param("is", $nuevo_stock, $producto_id);
        $sql->execute();
        $conexion->commit();

        if ($nuevo_stock <= $producto['minimo']) {
            avisar('aviso', 'Movimiento registrado. Stock bajo en ' . $producto['nombre'] . ': quedan ' . $nuevo_stock . ', el mínimo es ' . $producto['minimo'] . '.');
        } else {
            avisar('exito', $tipo . ' registrada. Stock de ' . $producto['nombre'] . ': ' . $nuevo_stock . '.');
        }
        header('Location: inventario.php');
        exit;
    }
}

$productos = obtener_filas("SELECT * FROM productos WHERE activo = 1 ORDER BY nombre");
$ordenes = obtener_filas("SELECT id FROM ordenes ORDER BY id");

$titulo = 'Registrar movimiento';
$migas = array(array('Inventario', 'inventario.php'), array('Registrar movimiento', null));
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1>Registrar movimiento</h1></hgroup></header>
<section class="tarjeta contenido-estrecho">
<form method="post" class="formulario formulario-columnas">
<?php resumen_errores($errores); ?>
<fieldset class="campo-ancho"><legend>Tipo de movimiento</legend>
<label class="opcion"><input type="radio" name="tipo" value="Entrada"<?php echo $tipo == 'Entrada' ? ' checked' : ''; ?>> Entrada (llega mercancía)</label>
<label class="opcion"><input type="radio" name="tipo" value="Salida"<?php echo $tipo == 'Salida' ? ' checked' : ''; ?>> Salida (se usa un repuesto)</label></fieldset>
<p class="campo campo-ancho"><label for="producto_id">Producto<span class="req" aria-hidden="true">*</span></label>
<select id="producto_id" name="producto_id" required<?php echo marca_error($errores, 'producto_id'); ?>>
<option value="">Elige un producto</option>
<?php foreach ($productos as $p) { ?>
<option value="<?php echo e($p['id']); ?>"<?php echo $p['id'] == $producto_id ? ' selected' : ''; ?>><?php echo e($p['nombre'] . ' (stock ' . $p['stock'] . ')'); ?></option>
<?php } ?>
</select><?php error_campo($errores, 'producto_id'); ?></p>
<p class="campo"><label for="cantidad">Cantidad<span class="req" aria-hidden="true">*</span></label>
<input id="cantidad" name="cantidad" type="number" required min="1" step="1" value="<?php echo e($cantidad); ?>"<?php echo marca_error($errores, 'cantidad'); ?>><?php error_campo($errores, 'cantidad'); ?></p>
<p class="campo campo-ancho"><label for="orden_id">Orden asociada</label>
<select id="orden_id" name="orden_id"<?php echo marca_error($errores, 'orden_id'); ?>>
<option value="">Sin orden asociada</option>
<?php foreach ($ordenes as $o) { ?>
<option value="<?php echo e($o['id']); ?>"<?php echo $o['id'] == $orden_id ? ' selected' : ''; ?>><?php echo e($o['id']); ?></option>
<?php } ?>
</select><span class="campo-ayuda">Opcional. Solo se guarda en las salidas.</span><?php error_campo($errores, 'orden_id'); ?></p>
<p class="formulario-acciones"><button type="submit" class="btn btn-primario">Confirmar</button><a class="btn btn-secundario" href="inventario.php">Cancelar</a></p>
</form></section>
<?php include 'includes/pie.php'; ?>
