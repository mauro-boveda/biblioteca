<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Personas</title>
    <link rel="stylesheet" href="recursos/css/estilos.css">
</head>
<body>
    <?php include_once 'vistas/header.php'; ?>

    <h1>Gestión de Personas</h1>
    <a href="index.php?controlador=personas&accion=crearOEditar">Crear Nueva Persona</a>

    <form action="index.php" method="GET">
        <input type="hidden" name="controlador" value="personas">
        <input type="hidden" name="accion" value="listar">
        <label for="busqueda">Buscar por Nombre/Email:</label>
        <input type="text" id="busqueda" name="busqueda" value="<?= htmlspecialchars($busqueda) ?>">
        <button type="submit">Buscar</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <?php if ($_SESSION['usuario_rol'] === 'Administrador' || $_SESSION['usuario_rol'] === 'Bibliotecario'): ?>
                    <th>Acciones</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($personas as $persona): ?>
                <tr>
                    <td><?= htmlspecialchars($persona['id']) ?></td>
                    <td><?= htmlspecialchars($persona['nombre']) ?></td>
                    <td><?= htmlspecialchars($persona['email']) ?></td>
                    <td><?= htmlspecialchars($persona['rol_nombre']) ?></td>
                    <?php if ($_SESSION['usuario_rol'] === 'Administrador' || $_SESSION['usuario_rol'] === 'Bibliotecario'): ?>
                        <td>
                            <?php if ($_SESSION['usuario_rol'] === 'Administrador'): ?>
                                <a href="index.php?controlador=personas&accion=crearOEditar&id=<?= htmlspecialchars($persona['id']) ?>">Editar</a>
                                <a href="index.php?controlador=personas&accion=eliminar&id=<?= htmlspecialchars($persona['id']) ?>" onclick="return confirm('¿Estás seguro de que quieres eliminar a esta persona?');">Eliminar</a>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
