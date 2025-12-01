<?php
// Conexión a la base de datos
$usuario = "root";
$password = "";
$servidor = "localhost";
$basededatos = "annynailsmxbd";

$conexion = new mysqli($servidor, $usuario, $password, $basededatos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Recibir datos del formulario
$nombre      = $_POST['nombre'];
$telefono    = $_POST['telefono'];
$servicio    = $_POST['servicio'];
$fecha       = $_POST['fecha'];
$hora        = $_POST['hora'];
$comentarios = $_POST['comentarios'];

// Insertar en la tabla "registro"
$sql = "INSERT INTO registro (nombre, telefono, servicio, fecha, hora, comentarios)
        VALUES ('$nombre', '$telefono', '$servicio', '$fecha', '$hora', '$comentarios')";

if ($conexion->query($sql) === TRUE) {
    echo "Cita registrada con éxito.";
} else {
    echo "Error al guardar: " . $conexion->error;
}

$conexion->close();
?>
