<?php

// Inicio de conexión a la BD
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "mi_agenda";

$conexionBD = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conexionBD) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Configuración de la codificación
mysqli_set_charset($conexionBD, "utf8mb4");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>