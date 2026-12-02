<?php
/* Cerrar sesión: se borran los datos de la sesión y se vuelve al login */
session_start();
session_destroy();
header('Location: login.php');
exit;
?>
