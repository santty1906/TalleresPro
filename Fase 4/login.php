<?php
require_once 'includes/funciones.php';

/* Si ya hay sesión, se va directo al inicio de su rol */
if (isset($_SESSION['usuario'])) {
    header('Location: ' . INICIO[$_SESSION['usuario']['rol']]);
    exit;
}

$error = '';
$correo = '';
$recordar = false;

/* Cookie: si la persona marcó "Recordar mi correo" la vez anterior, se rellena el campo */
if (isset($_COOKIE['correo_recordado'])) {
    $correo = $_COOKIE['correo_recordado'];
    $recordar = true;
}

/* Cuando se envía el formulario */
if ($_POST) {
    $correo = trim($_POST['correo']);
    $clave = $_POST['clave'];
    $recordar = isset($_POST['recordar']);

    if ($correo == '' || $clave == '') {
        $error = 'Indica correo y contraseña.';
    } else {
        $usuario = obtener_fila("SELECT * FROM usuarios WHERE correo = '" . limpiar($correo) . "'");
        if ($usuario == null || !clave_correcta($clave, $usuario['clave_hash'])) {
            $error = 'Correo o contraseña incorrectos.';
        } elseif ($usuario['activo'] == 0) {
            $error = 'Cuenta desactivada. Contacta al administrador.';
        } else {
            /* Todo bien: se guardan los datos de la persona en la sesión */
            $_SESSION['usuario'] = array('id' => $usuario['id'], 'nombre' => $usuario['nombre'], 'rol' => $usuario['rol']);
            /* Cookie: solo se guarda el correo (30 días), nunca la contraseña */
            if ($recordar) {
                setcookie('correo_recordado', $correo, time() + 60 * 60 * 24 * 30);
            } else {
                setcookie('correo_recordado', '', time() - 3600);
            }
            header('Location: ' . INICIO[$usuario['rol']]);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Iniciar sesión · TalleresPro</title>
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/layout.css">
<link rel="stylesheet" href="css/components.css">
<link rel="stylesheet" href="css/responsive.css">
</head>
<body>
<a class="saltar" href="#contenido">Saltar al contenido</a>
<div class="acceso">
<header class="acceso-lado">
<a class="marca" href="login.php"><span class="marca-icono"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.2L3.5 17.3a1.9 1.9 0 0 0 2.7 2.7l5.8-5.8a4 4 0 0 0 5.2-5.4l-2.4 2.4-2.1-.5-.5-2.1z"/></svg></span>TalleresPro</a>
<hgroup>
<h2>Todo el taller, en un solo lugar.</h2>
<p>Clientes, vehículos, órdenes de reparación, inventario y finanzas conectados en una sola plataforma.</p>
</hgroup>
<p class="usuario-rol">Gestión de talleres de reparación y mantenimiento</p>
</header>
<main class="acceso-panel" id="contenido" tabindex="-1">
<section class="acceso-caja" aria-labelledby="titulo-login">
<h1 id="titulo-login">Iniciar sesión</h1>
<p class="texto-suave">Ingresa con tu correo y contraseña.</p>
<div id="avisos" role="status" aria-live="polite" style="margin-top:1rem"><?php mostrar_aviso(); ?></div>
<form method="post" action="login.php" class="formulario">
<?php if ($error != '') { ?>
<p class="aviso aviso-error" role="alert"><span aria-hidden="true">✖</span><span class="aviso-texto"><?php echo e($error); ?></span></p>
<?php } ?>
<p class="campo"><label for="correo">Correo</label>
<input id="correo" name="correo" type="email" autocomplete="username" required value="<?php echo e($correo); ?>"></p>
<p class="campo"><label for="clave">Contraseña</label>
<input id="clave" name="clave" type="password" autocomplete="current-password" required></p>
<p class="campo"><label class="opcion" for="recordar"><input id="recordar" name="recordar" type="checkbox"<?php echo $recordar ? ' checked' : ''; ?>> Recordar mi correo</label></p>
<button type="submit" class="btn btn-primario">Ingresar</button>
</form>
</section>
</main>
</div>
</body>
</html>
