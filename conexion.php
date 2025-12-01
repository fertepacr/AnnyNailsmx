<?php
$usuario = "root";
$password = "";
$servidor = "localhost";
$basededatos = "annynailsmxbd";

$conexion = mysqli_connect($servidor, $usuario, $password, $basededatos);

if (!$conexion) {
    die("Error al conectar con el servidor: " . mysqli_connect_error());
}
?>
