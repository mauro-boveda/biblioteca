<?php
class Reserva {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    // Crea una nueva reserva para un libro
    public function crear($id_libro, $id_persona) {
        $fecha_reserva = date('Y-m-d');
        $sql = "INSERT INTO reservas (id_libro, id_persona, fecha_reserva, estado) VALUES (?, ?, ?, 'Activa')";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("iis", $id_libro, $id_persona, $fecha_reserva);
        return $stmt->execute();
    }

    // Obtiene todas las reservas con detalles de libro y persona
    public function obtenerTodas() {
        $sql = "SELECT r.*, l.titulo AS libro_titulo, p.nombre AS persona_nombre
                FROM reservas r
                JOIN libros l ON r.id_libro = l.id
                JOIN personas p ON r.id_persona = p.id
                ORDER BY r.fecha_reserva DESC";
        $resultado = $this->conexion->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Obtiene las reservas activas para un libro específico
    public function obtenerActivasPorLibro($id_libro) {
        $sql = "SELECT * FROM reservas WHERE id_libro = ? AND estado = 'Activa' ORDER BY fecha_reserva ASC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id_libro);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Completa una reserva (cuando el libro es prestado)
    public function completarReserva($id_libro, $id_persona) {
        $sql = "UPDATE reservas SET estado = 'Completada' WHERE id_libro = ? AND id_persona = ? AND estado = 'Activa' LIMIT 1";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("ii", $id_libro, $id_persona);
        return $stmt->execute();
    }

    // Cancela una reserva cambiando su estado a 'Cancelada'
    public function cancelar($id_reserva) {
    $sql = "UPDATE reservas SET estado = 'Cancelada' WHERE id = ?";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("i", $id_reserva);
    return $stmt->execute();
}

}