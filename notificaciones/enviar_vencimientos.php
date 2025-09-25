<?php
// Incluye la conexión a la base de datos y los modelos necesarios
require_once '../configuracion/conexion.php';
require_once '../modelos/Prestamo.php';
require_once '../modelos/Persona.php';
require_once '../modelos/Libro.php';

// Instancia los modelos
$modeloPrestamo = new Prestamo($conexion);
$modeloPersona = new Persona($conexion);
$modeloLibro = new Libro($conexion);

// Obtiene todos los préstamos vencidos
$sql_vencidos = "SELECT * FROM prestamos WHERE estado = 'Vencido'";
$resultado_vencidos = $conexion->query($sql_vencidos);

// Configuración del correo
$asunto = "Recordatorio: Libro Vencido de la Biblioteca";
$headers = "From: biblioteca@tu-dominio.com" . "\r\n" .
           "Content-type:text/html;charset=UTF-8" . "\r\n";

if ($resultado_vencidos->num_rows > 0) {
    while ($prestamo = $resultado_vencidos->fetch_assoc()) {
        $libro = $modeloLibro->obtenerPorId($prestamo['id_libro']);
        $persona = $modeloPersona->obtenerPorId($prestamo['id_persona']);

        // Verifica si se obtuvo el correo de la persona
        if ($persona && isset($persona['email'])) {
            $cuerpo_mensaje = "
            <html>
            <head>
            <title>Notificación de Préstamo Vencido</title>
            </head>
            <body>
            <h1>Estimado/a {$persona['nombre']},</h1>
            <p>Te recordamos que el libro <strong>'{$libro['titulo']}'</strong> que tomaste prestado ha vencido.</p>
            <p>La fecha límite de devolución era: <strong>{$prestamo['fecha_devolucion_limite']}</strong>.</p>
            <p>Por favor, acércate a la biblioteca lo antes posible para realizar la devolución.</p>
            <p>Saludos cordiales,</p>
            <p>El equipo de la Biblioteca.</p>
            </body>
            </html>
            ";

            // Envía el correo
            // NOTA: La función mail() puede no funcionar en local sin configuración
            // Puedes usar una librería como PHPMailer para mayor fiabilidad.
            mail($persona['email'], $asunto, $cuerpo_mensaje, $headers);

            echo "Correo enviado a {$persona['email']} por el libro '{$libro['titulo']}'.<br>";
        }
    }
} else {
    echo "No hay préstamos vencidos para notificar.";
}