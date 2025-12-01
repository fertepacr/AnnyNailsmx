<?php
$accion = $_POST['accion'] ?? '';

switch ($accion) {

    case 'insertar':
        header("Location: insertar.php");
        exit;

    case 'actualizar':
        header("Location: actualizar.php");
        exit;

    case 'eliminar':
        header("Location: eliminar.php");
        exit;

    case 'consultar':
        header("Location: consultar.php");
        exit;

    default:
        echo "Acción no válida";
}
?>
