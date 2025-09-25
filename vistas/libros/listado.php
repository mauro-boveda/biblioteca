<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Libros</title>
    <link rel="stylesheet" href="recursos/css/estilos.css">
</head>
<body>
    <?php include_once 'vistas/header.php'; ?>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="error" style="color: red; margin-bottom: 10px;">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <?php if ($_SESSION['usuario_rol'] === 'Administrador' || $_SESSION['usuario_rol'] === 'Bibliotecario'): ?>
        <h1>Gestión de Libros</h1>
        <a href="index.php?controlador=libros&accion=crearOEditar">Crear Nuevo Libro</a> 
    <?php endif; ?>

    <form action="index.php" method="GET">
        <input type="hidden" name="controlador" value="libros">
        <input type="hidden" name="accion" value="listar">
        <label for="busqueda">Buscar por Título/Autor:</label>
        <input type="text" id="busqueda" name="busqueda" value="<?= htmlspecialchars($busqueda) ?>">
        <label for="filtro">Filtrar por Disponibilidad:</label>
        <select name="filtro" id="filtro">
            <option value="">Todos</option>
            <option value="disponible" <?= $filtro == 'disponible' ? 'selected' : '' ?>>Disponibles</option>
            <option value="prestado" <?= $filtro == 'prestado' ? 'selected' : '' ?>>Prestados</option>
        </select>
        <button type="submit">Buscar/Filtrar</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Año</th>
                <th>Estado</th>
                <?php if ($_SESSION['usuario_rol'] === 'Administrador' || $_SESSION['usuario_rol'] === 'Bibliotecario'): ?>
                    <th>Acciones</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($libros as $libro): ?>
                <tr>
                    <td><?= htmlspecialchars($libro['id']) ?></td>
                    <td><?= htmlspecialchars($libro['titulo']) ?></td>
                    <td><?= htmlspecialchars($libro['autor']) ?></td>
                    <td><?= htmlspecialchars($libro['anio_publicacion']) ?></td>
                    <td><?= $libro['disponible'] ? 'Disponible' : 'Prestado' ?></td>
                    <?php if ($_SESSION['usuario_rol'] === 'Administrador' || $_SESSION['usuario_rol'] === 'Bibliotecario'): ?>
                        <td>
                            <a href="index.php?controlador=libros&accion=crearOEditar&id=<?= htmlspecialchars($libro['id']) ?>">Editar</a>
                            <a href="index.php?controlador=libros&accion=eliminar&id=<?= htmlspecialchars($libro['id']) ?>" onclick="return confirm('¿Estás seguro de que quieres eliminar este libro?');">Eliminar</a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>