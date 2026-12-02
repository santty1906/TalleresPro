<?php
/* Funciones y datos que se usan en todas las páginas.
   Cada página empieza con: require_once 'includes/funciones.php'; */

session_start();
require_once __DIR__ . '/conexion.php';

/* La fecha "de hoy" es fija para que los datos de ejemplo siempre se vean igual */
const HOY = '2026-11-14';

/* Nombre de cada rol */
const ROLES = array(
    'admin' => 'Administrador',
    'recep' => 'Recepcionista',
    'tec' => 'Técnico',
    'inv' => 'Encargado de inventario',
    'admvo' => 'Encargado administrativo'
);

/* Página donde llega cada rol al iniciar sesión */
const INICIO = array(
    'admin' => 'dashboard.php',
    'recep' => 'ordenes.php',
    'tec' => 'ordenes.php',
    'inv' => 'inventario.php',
    'admvo' => 'finanzas.php'
);

/* Quién puede crear y editar cada módulo (matriz rol-vista de las Fases 1 y 2) */
const GESTION = array(
    'dashboard' => array('admin'),
    'usuarios' => array('admin'),
    'clientes' => array('recep'),
    'vehiculos' => array('recep'),
    'servicios' => array('admin'),
    'citas' => array('admin', 'recep'),
    'ordenes' => array('admin', 'recep'),
    'orden-detalle' => array('tec'),
    'inventario' => array('inv'),
    'finanzas' => array('admvo'),
    'reportes' => array('admin', 'admvo')
);

/* Quién solo puede consultar cada módulo */
const LECTURA = array(
    'clientes' => array('admin'),
    'vehiculos' => array('admin'),
    'servicios' => array('recep'),
    'ordenes' => array('tec', 'inv', 'admvo'),
    'orden-detalle' => array('admin', 'recep', 'admvo'),
    'inventario' => array('admin'),
    'finanzas' => array('admin')
);

/* Estados de una orden y a cuáles se puede pasar desde cada uno */
const TRANSICIONES = array(
    'Recibido' => array('En reparación', 'Cancelada'),
    'En reparación' => array('Espera de repuestos', 'Listo', 'Cancelada'),
    'Espera de repuestos' => array('En reparación', 'Cancelada'),
    'Listo' => array('Entregado', 'En reparación'),
    'Entregado' => array(),
    'Cancelada' => array()
);

/* ---------- Permisos ---------- */

function puede_gestionar($modulo)
{
    $rol = $_SESSION['usuario']['rol'];
    return isset(GESTION[$modulo]) && in_array($rol, GESTION[$modulo]);
}

function puede_ver($modulo)
{
    $rol = $_SESSION['usuario']['rol'];
    if (puede_gestionar($modulo)) {
        return true;
    }
    return isset(LECTURA[$modulo]) && in_array($rol, LECTURA[$modulo]);
}

/* Se llama al inicio de cada página interna.
   Si no hay sesión manda al login; si el rol no puede ver el módulo, a "sin permiso".
   Con $solo_gestion = true también exige que pueda crear/editar. */
function exigir_acceso($modulo, $solo_gestion = false)
{
    if (!isset($_SESSION['usuario'])) {
        avisar('info', 'Inicia sesión para continuar.');
        header('Location: login.php');
        exit;
    }
    $permitido = puede_ver($modulo);
    if ($solo_gestion && !puede_gestionar($modulo)) {
        $permitido = false;
    }
    if (!$permitido) {
        header('Location: sin_permiso.php');
        exit;
    }
}

/* ---------- Avisos (mensajes que se muestran en la página siguiente) ---------- */

function avisar($tipo, $texto)
{
    $_SESSION['aviso'] = array($tipo, $texto);
}

function mostrar_aviso()
{
    if (!isset($_SESSION['aviso'])) {
        return;
    }
    $tipo = $_SESSION['aviso'][0];
    $texto = $_SESSION['aviso'][1];
    unset($_SESSION['aviso']);
    $iconos = array('exito' => '✔', 'aviso' => '⚠', 'error' => '✖', 'info' => 'ℹ');
    echo '<p class="aviso aviso-' . $tipo . '"><span aria-hidden="true">' . $iconos[$tipo] . '</span>';
    echo '<span class="aviso-texto">' . e($texto) . '</span></p>';
}

/* ---------- Base de datos ---------- */

/* Limpia un texto antes de ponerlo dentro de una consulta SQL */
function limpiar($texto)
{
    global $conexion;
    return $conexion->real_escape_string($texto);
}

/* Ejecuta un SELECT y devuelve todas las filas en un arreglo */
function obtener_filas($sql)
{
    global $conexion;
    $filas = array();
    $resultado = $conexion->query($sql);
    while ($fila = $resultado->fetch_assoc()) {
        $filas[] = $fila;
    }
    return $filas;
}

/* Ejecuta un SELECT y devuelve solo la primera fila (o null si no hay) */
function obtener_fila($sql)
{
    $filas = obtener_filas($sql);
    if (count($filas) > 0) {
        return $filas[0];
    }
    return null;
}

/* Crea el siguiente código de una tabla. Ejemplo: siguiente_id('clientes', 'CLI') da 'CLI-005' */
function siguiente_id($tabla, $prefijo, $digitos = 3)
{
    $mayor = 0;
    foreach (obtener_filas("SELECT id FROM $tabla") as $fila) {
        $partes = explode('-', $fila['id']);
        $numero = (int)$partes[1];
        if ($numero > $mayor) {
            $mayor = $numero;
        }
    }
    return $prefijo . '-' . str_pad($mayor + 1, $digitos, '0', STR_PAD_LEFT);
}

/* ---------- Formato ---------- */

/* Evita que un texto escrito por la persona se interprete como HTML */
function e($texto)
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

/* 1234.5 -> "B/. 1,234.50" */
function moneda($numero)
{
    return 'B/. ' . number_format((float)$numero, 2, '.', ',');
}

/* "2026-11-14" -> "14/11/2026" */
function fecha_texto($fecha)
{
    if ($fecha == '') {
        return '';
    }
    $partes = explode('-', $fecha);
    return $partes[2] . '/' . $partes[1] . '/' . $partes[0];
}

/* Etiqueta de color para un estado */
function insignia($estado)
{
    $clases = array(
        'Recibido' => 'insignia-info',
        'En reparación' => 'insignia-aviso',
        'Espera de repuestos' => 'insignia-aviso',
        'Listo' => 'insignia-ok',
        'Entregado' => 'insignia-ok',
        'Cancelada' => 'insignia-gris',
        'Activo' => 'insignia-ok',
        'Inactivo' => 'insignia-gris',
        'Agendada' => 'insignia-info',
        'Entrada' => 'insignia-ok',
        'Salida' => 'insignia-aviso'
    );
    $clase = isset($clases[$estado]) ? $clases[$estado] : '';
    return '<span class="insignia ' . $clase . '">' . e($estado) . '</span>';
}

/* ---------- Contraseñas ---------- */

function crear_clave($clave)
{
    return password_hash($clave, PASSWORD_DEFAULT);
}

function clave_correcta($clave, $guardada)
{
    return password_verify($clave, $guardada);
}

/* ---------- Cálculos de órdenes ---------- */

/* Suma de los precios de los servicios de una orden */
function total_orden($orden_id)
{
    $sql = "SELECT SUM(s.precio) AS total FROM orden_servicios os
            JOIN servicios s ON s.id = os.servicio_id
            WHERE os.orden_id = '" . limpiar($orden_id) . "'";
    $fila = obtener_fila($sql);
    return (float)$fila['total'];
}

/* Suma de los pagos de una orden */
function cobrado($orden_id)
{
    $fila = obtener_fila("SELECT SUM(monto) AS total FROM pagos WHERE orden_id = '" . limpiar($orden_id) . "'");
    return (float)$fila['total'];
}

function saldo($orden_id)
{
    return total_orden($orden_id) - cobrado($orden_id);
}

/* Una orden está activa mientras el taller trabaja en ella */
function orden_activa($estado)
{
    return $estado == 'Recibido' || $estado == 'En reparación' || $estado == 'Espera de repuestos';
}

/* Nombre del cliente y rótulo del vehículo a partir de su código */
function nombre_cliente($id)
{
    $f = obtener_fila("SELECT nombre FROM clientes WHERE id = '" . limpiar($id) . "'");
    return $f ? $f['nombre'] : '—';
}

function rotulo_vehiculo($id)
{
    $f = obtener_fila("SELECT * FROM vehiculos WHERE id = '" . limpiar($id) . "'");
    if (!$f) {
        return '—';
    }
    return $f['placa'] . ' · ' . $f['marca'] . ' ' . $f['modelo'] . ' ' . $f['anio'];
}

/* Valida un correo sencillo */
function correo_valido($correo)
{
    return filter_var($correo, FILTER_VALIDATE_EMAIL) !== false;
}

/* Muestra el resumen de errores de un formulario (arriba del formulario) */
function resumen_errores($errores)
{
    if (count($errores) == 0) {
        return;
    }
    $n = count($errores);
    echo '<div class="resumen-errores" role="alert"><strong>Revisa ' . ($n == 1 ? '1 campo' : $n . ' campos') . ' antes de guardar:</strong><ul>';
    foreach ($errores as $campo => $mensaje) {
        echo '<li>' . e($mensaje) . '</li>';
    }
    echo '</ul></div>';
}

/* Mensaje de error debajo de un campo */
function error_campo($errores, $campo)
{
    if (isset($errores[$campo])) {
        echo '<span class="campo-error">' . e($errores[$campo]) . '</span>';
    }
}

/* Atributo para marcar un campo con error */
function marca_error($errores, $campo)
{
    return isset($errores[$campo]) ? ' aria-invalid="true"' : '';
}
?>
