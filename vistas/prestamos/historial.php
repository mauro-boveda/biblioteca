<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Préstamos</title>
    <link rel="stylesheet" href="recursos/css/estilos.css">
</head>
<body>
    <h1>Historial de Préstamos de <?= htmlspecialchars($persona['nombre'] ?? 'N/A') ?></h1>
    <a href="index.php?controlador=prestamos&accion=listar">Volver a Préstamos</a>

    <?php if (empty($historial)): ?>
        <p>No se encontraron préstamos para esta persona.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Título del Libro</th>
                    <th>Fecha de Préstamo</th>
                    <th>Fecha Límite</th>
                    <th>Fecha de Devolución</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historial as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['libro_titulo']) ?></td>
                        <td><?= htmlspecialchars($item['fecha_prestamo']) ?></td>
                        <td><?= htmlspecialchars($item['fecha_devolucion_limite']) ?></td>
                        <td><?= htmlspecialchars($item['fecha_devolucion_real'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($item['estado']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>