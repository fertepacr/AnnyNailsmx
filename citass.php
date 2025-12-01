<?php
// admin-citas.php - Panel para ver, agregar y editar citas
include 'conexion.php';

// Si viene ?editar=id mostramos datos para editar
$editar = false;
$editarFila = null;
if (isset($_GET['editar'])) {
    $idEditar = intval($_GET['editar']);
    if ($idEditar > 0) {
        $stmt = $conexion->prepare("SELECT id, nombre, telefono, servicio, fecha, hora, comentarios FROM citas WHERE id = ?");
        $stmt->bind_param("i", $idEditar);
        $stmt->execute();
        $res = $stmt->get_result();
        $editarFila = $res->fetch_assoc();
        $stmt->close();
        if ($editarFila) $editar = true;
    }
}

// Obtener todas las citas
$resultado = $conexion->query("SELECT * FROM citas ORDER BY fecha DESC, hora DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin Citas - Anny Nails</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #fff4f9; }
        h1 { color: #d81b60; text-align:center; }
        .panel { max-width: 1100px; margin: 20px auto; }
        form { background: white; padding: 18px; border-radius: 12px; border: 1px solid #ffb3d9; box-shadow: 0 2px 8px rgba(0,0,0,.05); }
        input, select, textarea { width: 100%; padding: 10px; margin: 8px 0; border-radius: 8px; border: 1px solid #ffcfe0; }
        button { background: #d81b60; color: #fff; padding: 10px 14px; border: none; border-radius: 8px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; background: white; }
        th, td { padding: 10px; border: 1px solid #f7cde1; text-align:center; }
        th { background:#ffb3d9; }
        .acciones a { margin: 0 6px; padding: 6px 10px; border-radius:6px; color:white; text-decoration:none; }
        .acciones .editar { background:#ff69b4; }
        .acciones .eliminar { background:#ff1744; }
        @media (max-width:800px){
            th, td { font-size:14px; padding:8px; }
            .acciones a { padding:6px 8px; display:inline-block; margin:4px 2px; }
        }
    </style>
</head>
<body>
<div class="panel">
    <h1>Panel Administrativo — Citas</h1>

    <!-- Mensajes simples -->
    <?php if (isset($_GET['msg'])): ?>
        <p style="text-align:center; color:green;">
            <?php
                if ($_GET['msg'] === 'guardado') echo "Cita guardada correctamente.";
                if ($_GET['msg'] === 'actualizado') echo "Cita actualizada correctamente.";
                if ($_GET['msg'] === 'eliminado') echo "Cita eliminada correctamente.";
            ?>
        </p>
    <?php endif; ?>

    <!-- FORMULARIO: si editando, el action va a actualizar.php e incluye id oculto -->
    <?php if ($editar && $editarFila): ?>
        <form action="actualizar.php" method="POST">
            <h2>Editar cita</h2>
            <input type="hidden" name="id" value="<?= htmlspecialchars($editarFila['id']) ?>">
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($editarFila['nombre']) ?>" required>
            <label>Teléfono</label>
            <input type="text" name="telefono" value="<?= htmlspecialchars($editarFila['telefono']) ?>" required>
            <label>Servicio</label>
            <select name="servicio" required>
                <option <?= $editarFila['servicio']==='Uñas Acrílicas' ? 'selected' : '' ?>>Uñas Acrílicas</option>
                <option <?= $editarFila['servicio']==='Uñas de Gel' ? 'selected' : '' ?>>Uñas de Gel</option>
                <option <?= $editarFila['servicio']==='Decoración' ? 'selected' : '' ?>>Decoración</option>
                <option <?= $editarFila['servicio']==='Retiro' ? 'selected' : '' ?>>Retiro</option>
            </select>
            <label>Fecha</label>
            <input type="date" name="fecha" value="<?= htmlspecialchars($editarFila['fecha']) ?>" required>
            <label>Hora</label>
            <input type="time" name="hora" value="<?= htmlspecialchars($editarFila['hora']) ?>" required>
            <label>Comentarios</label>
            <textarea name="comentarios" rows="3"><?= htmlspecialchars($editarFila['comentarios']) ?></textarea>
            <button type="submit">Actualizar cita</button>
            <a href="admin-citas.php" style="margin-left:12px; display:inline-block; padding:10px 12px; background:#999; color:#fff; border-radius:8px; text-decoration:none;">Cancelar</a>
        </form>
    <?php else: ?>
        <form action="insertar.php" method="POST">
            <h2>Agregar nueva cita</h2>
            <label>Nombre</label>
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <label>Teléfono</label>
            <input type="text" name="telefono" placeholder="Teléfono" required>
            <label>Servicio</label>
            <select name="servicio" required>
                <option disabled selected>Seleccione servicio</option>
                <option>Uñas Acrílicas</option>
                <option>Uñas de Gel</option>
                <option>Decoración</option>
                <option>Retiro</option>
            </select>
            <label>Fecha</label>
            <input type="date" name="fecha" required>
            <label>Hora</label>
            <input type="time" name="hora" required>
            <label>Comentarios</label>
            <textarea name="comentarios" rows="3" placeholder="Observaciones"></textarea>
            <button type="submit">Guardar cita</button>
        </form>
    <?php endif; ?>

    <!-- TABLA -->
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Servicio</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Comentarios</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($fila['nombre']) ?></td>
                <td><?= htmlspecialchars($fila['telefono']) ?></td>
                <td><?= htmlspecialchars($fila['servicio']) ?></td>
                <td><?= htmlspecialchars($fila['fecha']) ?></td>
                <td><?= htmlspecialchars($fila['hora']) ?></td>
                <td><?= nl2br(htmlspecialchars($fila['comentarios'])) ?></td>
                <td class="acciones">
                    <a class="editar" href="admin-citas.php?editar=<?= $fila['id'] ?>">Editar</a>
                    <a class="eliminar" href="eliminar.php?id=<?= $fila['id'] ?>" onclick="return confirm('¿Eliminar esta cita?');">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
