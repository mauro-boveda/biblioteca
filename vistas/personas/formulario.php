<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Persona</title>
    <link rel="stylesheet" href="recursos/css/estilos.css">
</head>
<body>
    <h1><?= $persona ? 'Editar Persona' : 'Crear Nueva Persona' ?></h1>
    <form action="index.php?controlador=personas&accion=guardar" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($persona['id'] ?? '') ?>">

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($persona['nombre'] ?? '') ?>" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($persona['email'] ?? '') ?>" required>

        <?php if (!$persona): ?>
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>
        <?php endif; ?>

        <label for="id_rol">Rol:</label>
        <select id="id_rol" name="id_rol" required>
            <?php foreach ($roles as $rol): ?>
                <option value="<?= htmlspecialchars($rol['id']) ?>"
                    <?= ($persona['id_rol'] ?? '') == $rol['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($rol['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Guardar</button>
    </form>
    <a href="index.php?controlador=personas">Volver al listado</a>
</body>
</html>