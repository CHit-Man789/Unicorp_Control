<?php
date_default_timezone_set('America/La_Paz');
$host = "localhost";
$usuario = "root";
$password = "";
$bd = "unicorptec_guardias";

$conexion = new mysqli($host, $usuario, $password, $bd);

// VALIDAR CONEXIÓN

if ($conexion->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>