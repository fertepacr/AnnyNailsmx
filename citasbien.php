<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Cita</title>
    <link rel="stylesheet" href="Estilo.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
</head>
<body>

    <header class="menu">
        <nav>
            <ul>
                <li><a href="AnnyNails.html">Inicio</a></li>
                <li><a href="servicios.html">Servicios</a></li>
                <li><a href="galeria.html">Galería</a></li>
                <li><a href="citas.php">Citas</a></li>
                <li><a href="sobremi.html">Sobre mí</a></li>
            </ul>
        </nav>
    </header>

    <section class="citas-contenedor">

        <h1>Agenda tu cita</h1>
        <p>Selecciona el tipo de uñas y completa tus datos para agendar.</p>

        <form class="formulario" id="formCita" method="POST" action="insertar.php">

            <label>Nombre completo</label>
            <input type="text" id="nombre" name="nombre" required>

            <label>Teléfono</label>
            <input type="tel" id="telefono" name="telefono" required>

            <label>Selecciona el tipo de uñas</label>
            <select id="tipoUñas" name="servicio" required>
                <option disabled selected>Elige una opción</option>
                <option>Uñas con Acrílico - Tip</option>
                <option>Uñas con Acrílico - Escultural</option>
                <option>Uña Natural - Gel Semipermanente</option>
                <option>Uña Natural - Base Rubber</option>
            </select>

            <label>Fecha</label>
            <input type="text" id="fecha" name="fecha" required>

            <label>Hora</label>
            <input type="text" id="hora" name="hora" required>

            <label>Comentarios (opcional)</label>
            <textarea id="comentarios" name="comentarios" rows="4"></textarea>

            <button type="submit">Agendar</button>
        </form>

    </section>

    <script>
        flatpickr("#fecha", {
            dateFormat: "Y-m-d",
            locale: "es"
        });

        flatpickr("#hora", {
            enableTime: true,
            noCalendar: true,
            time_24hr: true,
            dateFormat: "H:i",
            locale: "es"
        });
    </script>

</body>
</html>
