<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Préstamo</title>
    <link rel="stylesheet" href="recursos/css/estilos.css">
</head>
<body>
    <h1>Registrar Nuevo Préstamo</h1>
    <form action="index.php?controlador=prestamos&accion=guardar" method="POST">
        <label for="id_libro">Selecciona un Libro:</label>
        <select id="id_libro" name="id_libro" required>
            <?php foreach ($libros as $libro): ?>
                <option value="<?= htmlspecialchars($libro['id']) ?>">
                    <?= htmlspecialchars($libro['titulo']) ?> (<?= $libro['disponible'] ? 'Disponible' : 'Prestado' ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label for="id_persona">Selecciona una Persona:</label>
        <select id="id_persona" name="id_persona" required>
            <?php foreach ($personas as $persona): ?>
                <option value="<?= htmlspecialchars($persona['id']) ?>">
                    <?= htmlspecialchars($persona['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Guardar Préstamo</button>
    </form>

    <h2>Reservar Libro</h2>
    <form action="index.php?controlador=prestamos&accion=reservar" method="POST">
        <label for="id_libro_reserva">Selecciona un Libro para Reservar:</label>
        <select id="id_libro_reserva" name="id_libro" required>
            <?php foreach ($libros as $libro): ?>
                <option value="<?= htmlspecialchars($libro['id']) ?>">
                    <?= htmlspecialchars($libro['titulo']) ?> (<?= $libro['disponible'] ? 'Disponible' : 'Prestado' ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <label for="id_persona_reserva">Selecciona una Persona:</label>
        <select id="id_persona_reserva" name="id_persona" required>
            <?php foreach ($personas as $persona): ?>
                <option value="<?= htmlspecialchars($persona['id']) ?>">
                    <?= htmlspecialchars($persona['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Reservar Libro</button>
    </form>

    <a href="index.php?controlador=prestamos&accion=listar">Volver a Préstamos</a>
</body>
</html>