<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: citas.html");
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
$servicio = isset($_POST['servicio']) ? trim($_POST['servicio']) : '';
$fecha = isset($_POST['fecha']) ? trim($_POST['fecha']) : '';
$hora = isset($_POST['hora']) ? trim($_POST['hora']) : '';
$comentarios = isset($_POST['comentarios']) ? trim($_POST['comentarios']) : '';

if ($id <= 0 || $nombre === '' || $telefono === '' || $servicio === '' || $fecha === '' || $hora === '') {
    header("Location: citas.html=datos");
    exit;
}

// CAMBIADO: ahora actualiza en "registro"
$stmt = $conexion->prepare("
    UPDATE registro 
    SET nombre=?, telefono=?, servicio=?, fecha=?, hora=?, comentarios=? 
    WHERE id=?
");

if (!$stmt) {
    die("Prepare failed: " . $conexion->error);
}

$stmt->bind_param("ssssssi", $nombre, $telefono, $servicio, $fecha, $hora, $comentarios, $id);

if ($stmt->execute()) {
    $stmt->close();
    echo "<script>
            alert('✔ Cita Actualizada correctamente');
            window.location = 'citas.html';
          </script>";
    exit;
} else {
    $err = $stmt->error;
    $stmt->close();
    die("Error al actualizar: " . $err);
}
?>
