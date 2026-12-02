<?php
/* Conexión a la base de datos (igual que db_connect.php del laboratorio de la profesora).
   Se usa el usuario root de XAMPP, que no tiene contraseña. */
$servidor = "localhost";
$usuario_bd = "root";
$clave_bd = "";
$nombre_bd = "talleres_pro";

$conexion = new mysqli($servidor, $usuario_bd, $clave_bd, $nombre_bd);

if ($conexion->connect_error) {
    die("No se pudo conectar con la base de datos: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");
?>
