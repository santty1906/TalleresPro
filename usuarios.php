<?php
require_once 'includes/funciones.php';
$modulo = 'usuarios';
$titulo = 'Usuarios';
$migas = array(array('Usuarios', null));
exigir_acceso($modulo);

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$sql = "SELECT * FROM usuarios";
if ($q != '') {
    $b = limpiar($q);
    $sql .= " WHERE nombre LIKE '%$b%' OR correo LIKE '%$b%'";
}
$sql .= " ORDER BY id";
$usuarios = obtener_filas($sql);
include 'includes/cabecera.php';
?>
<header class="pagina-cabecera"><hgroup><h1>Usuarios</h1></hgroup>
<p class="acciones"><a class="btn btn-primario" href="usuario_form.php">Registrar usuario</a></p></header>
<form class="herramientas" method="get" action="usuarios.php" role="search" aria-label="Buscar usuario">
<p class="campo"><label for="q">Buscar usuario</label><input id="q" name="q" type="search" autocomplete="off" value="<?php echo e($q); ?>"></p>
<p class="herramientas-botones"><button type="submit" class="btn btn-secundario">Buscar</button><a class="btn btn-secundario" href="usuarios.php">Limpiar</a></p>
</form>
<div class="tabla-contenedor">
<?php if (count($usuarios) == 0) { ?>
<section class="vacio">
<?php if ($q != '') { ?><p>Sin coincidencias para “<?php echo e($q); ?>”.</p><p class="acciones"><a class="btn btn-secundario" href="usuarios.php">Limpiar búsqueda</a></p>
<?php } else { ?><p>Sin registros.</p><p class="acciones"><a class="btn btn-primario" href="usuario_form.php">Registrar usuario</a></p><?php } ?>
</section>
<?php } else { ?>
<table><caption>Usuarios del sistema</caption>
<thead><tr><th scope="col">Nombre</th><th scope="col">Correo</th><th scope="col">Rol</th><th scope="col">Estado</th><th scope="col" class="acciones-fila"><span class="solo-lectores">Acciones</span></th></tr></thead>
<tbody>
<?php foreach ($usuarios as $u) { ?>
<tr><th scope="row" data-label="Nombre"><?php echo e($u['nombre']); ?></th><td data-label="Correo"><?php echo e($u['correo']); ?></td><td data-label="Rol"><?php echo e(ROLES[$u['rol']]); ?></td><td data-label="Estado"><?php echo insignia($u['activo'] ? 'Activo' : 'Inactivo'); ?></td>
<td class="acciones-fila"><a class="btn btn-secundario btn-pequeno" href="usuario_form.php?id=<?php echo e($u['id']); ?>">Editar<span class="solo-lectores"> a <?php echo e($u['nombre']); ?></span></a></td></tr>
<?php } ?>
</tbody></table>
<?php } ?>
</div>
<?php include 'includes/pie.php'; ?>
