<?php
/* Parte de arriba de todas las páginas internas: revisa la sesión, dibuja la cabecera y el menú.
   Antes de incluirla, cada página define:
     $modulo        módulo al que pertenece (para los permisos)
     $titulo        título de la pestaña
     $migas         lista de migas de pan: array(array('Clientes', 'clientes.php'), array('Nuevo', null))
     $solo_gestion  (opcional) true si solo puede entrar quien crea/edita
     $menu_activo   (opcional) módulo del menú que se marca como actual
     $sin_modulo    (opcional) true en las páginas que ve cualquiera con sesión */

if (!isset($sin_modulo)) {
    exigir_acceso($modulo, isset($solo_gestion) ? $solo_gestion : false);
} elseif (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
$usuario = $_SESSION['usuario'];
$rol = $usuario['rol'];
$menu_marcado = isset($menu_activo) ? $menu_activo : (isset($modulo) ? $modulo : '');

/* El menú, agrupado igual que en la Fase 2 */
$menu = array(
    'Principal' => array('dashboard' => 'Dashboard', 'ordenes' => 'Órdenes', 'citas' => 'Citas'),
    'Registros' => array('clientes' => 'Clientes', 'vehiculos' => 'Vehículos', 'servicios' => 'Servicios'),
    'Recursos' => array('inventario' => 'Inventario', 'finanzas' => 'Finanzas'),
    'Gestión' => array('reportes' => 'Reportes', 'usuarios' => 'Usuarios')
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo e($titulo); ?> · TalleresPro</title>
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/layout.css">
<link rel="stylesheet" href="css/components.css">
<link rel="stylesheet" href="css/responsive.css">
</head>
<body class="app">
<a class="saltar" href="#contenido">Saltar al contenido</a>
<header class="cabecera">
<button type="button" class="btn-menu" id="btn-menu" aria-controls="menu-principal" aria-expanded="false" aria-label="Abrir menú"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
<a class="marca" href="<?php echo INICIO[$rol]; ?>"><span class="marca-icono"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.2L3.5 17.3a1.9 1.9 0 0 0 2.7 2.7l5.8-5.8a4 4 0 0 0 5.2-5.4l-2.4 2.4-2.1-.5-.5-2.1z"/></svg></span>TalleresPro</a>
<p class="usuario">
<span class="usuario-datos"><span class="usuario-nombre"><?php echo e($usuario['nombre']); ?></span><span class="usuario-rol"><?php echo e(ROLES[$rol]); ?></span></span>
<a class="btn btn-secundario btn-pequeno" href="logout.php">Salir</a>
</p>
</header>
<nav class="menu" id="menu-principal" aria-label="Navegación principal"><ul class="menu-lista">
<?php
$numero = 0;
foreach ($menu as $grupo => $enlaces) {
    /* Solo se muestran los módulos que este rol puede ver */
    $visibles = array();
    foreach ($enlaces as $mod => $texto) {
        if (puede_ver($mod)) {
            $visibles[$mod] = $texto;
        }
    }
    if (count($visibles) == 0) {
        continue;
    }
    echo '<li class="menu-grupo"><p class="menu-titulo" id="mg' . $numero . '">' . $grupo . '</p><ul aria-labelledby="mg' . $numero . '">';
    foreach ($visibles as $mod => $texto) {
        $actual = ($mod == $menu_marcado) ? ' aria-current="page"' : '';
        echo '<li><a href="' . $mod . '.php"' . $actual . '>' . $texto . '</a></li>';
    }
    echo '</ul></li>';
    $numero++;
}
?>
</ul></nav>
<main id="contenido" tabindex="-1">
<nav class="migas" aria-label="Migas de pan"><ol>
<?php
foreach ($migas as $miga) {
    if ($miga[1] === null) {
        echo '<li><span aria-current="page">' . e($miga[0]) . '</span></li>';
    } else {
        echo '<li><a href="' . $miga[1] . '">' . e($miga[0]) . '</a></li>';
    }
}
?>
</ol></nav>
<div id="avisos" role="status" aria-live="polite"><?php mostrar_aviso(); ?></div>
