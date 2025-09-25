<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Libro</title>
    <link rel="stylesheet" href="recursos/css/estilos.css">
</head>
<body>
    <h1><?= $libro ? 'Editar Libro' : 'Crear Nuevo Libro' ?></h1>
    <form action="index.php?controlador=libros&accion=guardar" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($libro['id'] ?? '') ?>">

        <label for="titulo">Título:</label>
        <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($libro['titulo'] ?? '') ?>" required>

        <label for="autor">Autor:</label>
        <input type="text" id="autor" name="autor" value="<?= htmlspecialchars($libro['autor'] ?? '') ?>" required>

        <label for="anio_publicacion">Año de Publicación:</label>
        <input type="number" id="anio_publicacion" name="anio_publicacion" value="<?= htmlspecialchars($libro['anio_publicacion'] ?? '') ?>" required>

        <?php if ($libro): ?>
            <label for="disponible">Estado:</label>
            <select id="disponible" name="disponible">
                <option value="1" <?= ($libro['disponible'] ?? 1) == 1 ? 'selected' : '' ?>>Disponible</option>
                <option value="0" <?= ($libro['disponible'] ?? 1) == 0 ? 'selected' : '' ?>>Prestado</option>
            </select>
        <?php endif; ?>

        <button type="submit">Guardar</button>
    </form>
    <a href="index.php?controlador=libros">Volver al listado</a>
</body>
</html>