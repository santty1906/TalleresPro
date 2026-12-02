<?php
require_once 'includes/funciones.php';
$modulo = 'usuarios';
exigir_acceso($modulo, true);

$id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : '');
$usuario = null;
if ($id != '') {
    $usuario = obtener_fila("SELECT * FROM usuarios WHERE id = '" . limpiar($id) . "'");
    if ($usuario == null) {
        header('Location: no_encontrado.php');
        exit;
    }
}

$nombre = $usuario ? $usuario['nombre'] : '';
$correo = $usuario ? $usuario['correo'] : '';
$rol = $usuario ? $usuario['rol'] : '';
$activo = $usuario ? $usuario['activo'] : 1;
$errores = array();

if ($_POST) {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $rol = $_POST['rol'];
    $clave = $_POST['clave'];
    if ($usuario) {
        $activo = isset($_POST['activo']) ? 1 : 0;
    }

    if ($nombre == '') {
        $errores['nombre'] = 'Nombre: este campo es obligatorio.';
    }
    if ($correo == '') {
        $errores['correo'] = 'Correo: este campo es obligatorio.';
    } elseif (!correo_valido($correo)) {
        $errores['correo'] = 'Correo: escribe un correo válido, por ejemplo nombre@correo.com.';
    } else {
        $otro = obtener_fila("SELECT id FROM usuarios WHERE LOWER(correo) = LOWER('" . limpiar($correo) . "') AND id <> '" . limpiar($id) . "'");
        if ($otro != null) {
            $errores['correo'] = 'Correo: ya existe un usuario con ese correo.';
        }
    }
    if (!isset(ROLES[$rol])) {
        $errores['rol'] = 'Rol: elige un rol.';
    }
    if (!$usuario && $clave == '') {
        $errores['clave'] = 'Contraseña: este campo es obligatorio.';
    } elseif ($clave != '' && strlen($clave) < 8) {
        $errores['clave'] = 'Contraseña: debe tener al menos 8 caracteres.';
    }
    /* Nadie puede desactivar su propia cuenta mientras está conectado */
    if ($usuario && $activo == 0 && $id == $_SESSION['usuario']['id']) {
        $errores['activo'] = 'Cuenta activa: no puedes desactivar tu propia cuenta mientras estás conectado.';
    }

    if (count($errores) == 0) {
        if ($usuario) {
            $sql = $conexion->prepare("UPDATE usuarios SET nombre = ?, correo = ?, rol = ?, activo = ? WHERE id = ?");
            $sql->bind_param("sssis", $nombre, $correo, $rol, $activo, $id);
            $sql->execute();
            if ($clave != '') {
                $hash = crear_clave($clave);
                $sql = $conexion->prepare("UPDATE usuarios SET clave_hash = ? WHERE id = ?");
                $sql->bind_param("ss", $hash, $id);
                $sql->execute();
            }
            avisar('exito', 'Usuario actualizado.');
        } else {
            $nuevo = siguiente_id('usuarios', 'USR');
            $hash = crear_clave($clave);
            $sql = $conexion->prepare("INSERT INTO usuarios (id, nombre, correo, rol, activo, clave_hash) VALUES (?, ?, ?, ?, 1, ?)");
            $sql->bind_param("sssss", $nuevo, $nombre, $correo, $rol, $hash);
            $sql->execute();
            avisar('exito', 'Usuario guardado.');
        }
        header('Location: usuarios.php');
        exit;
    }
}

$titulo = $usuario ? 'Editar usuario' : 'Registrar usuario';
$migas = array(array('Usuarios', 'usuarios.php'), array($usuario ? 'Editar' : 'Nuevo', null));
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1><?php echo $titulo; ?></h1></hgroup></header>
<section class="tarjeta contenido-estrecho">
<form method="post" class="formulario formulario-columnas">
<input type="hidden" name="id" value="<?php echo e($id); ?>">
<?php resumen_errores($errores); ?>
<p class="campo campo-ancho"><label for="nombre">Nombre<span class="req" aria-hidden="true">*</span></label>
<input id="nombre" name="nombre" type="text" required value="<?php echo e($nombre); ?>"<?php echo marca_error($errores, 'nombre'); ?>><?php error_campo($errores, 'nombre'); ?></p>
<p class="campo campo-ancho"><label for="correo">Correo<span class="req" aria-hidden="true">*</span></label>
<input id="correo" name="correo" type="email" required value="<?php echo e($correo); ?>"<?php echo marca_error($errores, 'correo'); ?>><?php error_campo($errores, 'correo'); ?></p>
<p class="campo"><label for="rol">Rol<span class="req" aria-hidden="true">*</span></label>
<select id="rol" name="rol" required<?php echo marca_error($errores, 'rol'); ?>><option value="">Elige un rol</option>
<?php foreach (ROLES as $clave_rol => $nombre_rol) { ?><option value="<?php echo $clave_rol; ?>"<?php echo $clave_rol == $rol ? ' selected' : ''; ?>><?php echo $nombre_rol; ?></option><?php } ?>
</select><?php error_campo($errores, 'rol'); ?></p>
<p class="campo"><label for="clave"><?php echo $usuario ? 'Contraseña nueva' : 'Contraseña<span class="req" aria-hidden="true">*</span>'; ?></label>
<input id="clave" name="clave" type="password" autocomplete="new-password"<?php echo $usuario ? '' : ' required'; ?><?php echo marca_error($errores, 'clave'); ?>>
<span class="campo-ayuda"><?php echo $usuario ? 'Déjala vacía para conservar la actual. Si la cambias, mínimo 8 caracteres.' : 'Mínimo 8 caracteres.'; ?></span><?php error_campo($errores, 'clave'); ?></p>
<?php if ($usuario) { ?>
<p class="campo campo-ancho"><label class="opcion" for="activo"><input id="activo" name="activo" type="checkbox"<?php echo $activo ? ' checked' : ''; ?>> Cuenta activa</label>
<span class="campo-ayuda">Si la desactivas, el usuario no podrá ingresar la próxima vez.</span><?php error_campo($errores, 'activo'); ?></p>
<?php } ?>
<p class="formulario-acciones"><button type="submit" class="btn btn-primario">Guardar</button><a class="btn btn-secundario" href="usuarios.php">Cancelar</a></p>
</form></section>
<?php include 'includes/pie.php'; ?>
