<?php
include 'conexion.php';

if (!isset($_GET['id'])) {
    header("Location: admin-citas.php");
    exit;
}

$id = intval($_GET['id']);
if ($id <= 0) {
    header("Location: admin-citas.php");
    exit;
}

$stmt = $conexion->prepare("DELETE FROM citas WHERE id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conexion->error);
}
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: admin-citas.php?msg=eliminado");
    exit;
} else {
    $err = $conexion->error;
    $stmt->close();
    die("Error al eliminar: " . $err);
}
?>
