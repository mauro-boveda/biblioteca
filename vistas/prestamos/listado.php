<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Préstamos y Reservas</title>
    <link rel="stylesheet" href="recursos/css/estilos.css">
</head>
<body>
    <body>
    <?php include_once 'vistas/header.php'; ?>
    <h1>Gestión de Préstamos</h1>
    <a href="index.php?controlador=prestamos&accion=nuevo">Nuevo Préstamo</a>

    <h2>Préstamos Actuales</h2>
    <table>
        <thead>
            <tr>
                <th>ID Préstamo</th>
                <th>Título del Libro</th>
                <th>Persona</th>
                <th>Fecha de Préstamo</th>
                <th>Fecha Límite</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($prestamos as $prestamo): ?>
                <tr>
                    <td><?= htmlspecialchars($prestamo['id']) ?></td>
                    <td><?= htmlspecialchars($prestamo['libro_titulo']) ?></td>
                    <td><?= htmlspecialchars($prestamo['persona_nombre']) ?></td>
                    <td><?= htmlspecialchars($prestamo['fecha_prestamo']) ?></td>
                    <td><?= htmlspecialchars($prestamo['fecha_devolucion_limite']) ?></td>
                    <td><?= htmlspecialchars($prestamo['estado']) ?></td>
                    <td>
                        <?php if ($prestamo['estado'] == 'Vigente' || $prestamo['estado'] == 'Vencido'): ?>
                            <a href="index.php?controlador=prestamos&accion=devolver&id=<?= htmlspecialchars($prestamo['id']) ?>" onclick="return confirm('¿Marcar como devuelto?');">Devolver</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Reservas Activas</h2>
<table>
    <thead>
        <tr>
            <th>ID Reserva</th>
            <th>Título del Libro</th>
            <th>Persona</th>
            <th>Fecha de Reserva</th>
            <th>Estado</th>
            <th>Acciones</th> <!-- Nueva columna -->
        </tr>
    </thead>
    <tbody>
        <?php foreach ($reservas as $reserva): ?>
            <tr>
                <td><?= htmlspecialchars($reserva['id']) ?></td>
                <td><?= htmlspecialchars($reserva['libro_titulo']) ?></td>
                <td><?= htmlspecialchars($reserva['persona_nombre']) ?></td>
                <td><?= htmlspecialchars($reserva['fecha_reserva']) ?></td>
                <td><?= htmlspecialchars($reserva['estado']) ?></td>
                <td>
                    <?php if ($reserva['estado'] == 'Activa'): ?>
                        <a href="index.php?controlador=prestamos&accion=cancelarReserva&id=<?= $reserva['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('¿Seguro que deseas cancelar esta reserva?')">
                           Cancelar
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
