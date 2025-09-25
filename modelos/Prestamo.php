<?php
require_once 'modelos/Libro.php';
require_once 'modelos/Persona.php';

class Prestamo {
    private $conexion;
    private $modeloLibro;
    private $modeloPersona;

    public function __construct($conexion) {
        $this->conexion = $conexion;
        $this->modeloLibro = new Libro($conexion);
        $this->modeloPersona = new Persona($conexion);
    }

    // Obtener todos los préstamos con información de libro y persona
    public function obtenerTodos() {
        $sql = "SELECT p.*, l.titulo AS libro_titulo, per.nombre AS persona_nombre 
                FROM prestamos p
                JOIN libros l ON p.id_libro = l.id
                JOIN personas per ON p.id_persona = per.id
                ORDER BY p.fecha_prestamo DESC";
        $resultado = $this->conexion->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Crear un nuevo préstamo
    public function crear($id_libro, $id_persona, $dias_prestamo = 14) {
        $libro = $this->modeloLibro->obtenerPorId($id_libro);

        if ($libro['disponible'] == 1) {
            // Inicia una transacción para asegurar la consistencia
            $this->conexion->begin_transaction();

            try {
                // Crea el registro del préstamo
                $fecha_prestamo = date('Y-m-d');
                $fecha_devolucion_limite = date('Y-m-d', strtotime("+$dias_prestamo days"));

                $sql = "INSERT INTO prestamos (id_libro, id_persona, fecha_prestamo, fecha_devolucion_limite) VALUES (?, ?, ?, ?)";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param("iiss", $id_libro, $id_persona, $fecha_prestamo, $fecha_devolucion_limite);
                $stmt->execute();

                // Actualiza el estado del libro a "no disponible"
                $this->modeloLibro->marcarComoPrestado($id_libro);

                $this->conexion->commit();
                return true;
            } catch (Exception $e) {
                $this->conexion->rollback();
                return false;
            }
        }
        return false; // Libro no disponible
    }

    // Marcar un préstamo como devuelto
    public function devolver($id_prestamo) {
        $this->conexion->begin_transaction();
        try {
            // Obtiene el ID del libro asociado al préstamo
            $sql_select = "SELECT id_libro FROM prestamos WHERE id = ?";
            $stmt_select = $this->conexion->prepare($sql_select);
            $stmt_select->bind_param("i", $id_prestamo);
            $stmt_select->execute();
            $resultado = $stmt_select->get_result();
            $prestamo = $resultado->fetch_assoc();

            if ($prestamo) {
                $id_libro = $prestamo['id_libro'];

                // Actualiza el estado del préstamo
                $fecha_devolucion_real = date('Y-m-d');
                $sql_update = "UPDATE prestamos SET fecha_devolucion_real = ?, estado = 'Devuelto' WHERE id = ?";
                $stmt_update = $this->conexion->prepare($sql_update);
                $stmt_update->bind_param("si", $fecha_devolucion_real, $id_prestamo);
                $stmt_update->execute();

                // Actualiza el estado del libro a "disponible"
                $this->modeloLibro->marcarComoDisponible($id_libro);

                $this->conexion->commit();
                return true;
            }

            $this->conexion->rollback();
            return false;
        } catch (Exception $e) {
            $this->conexion->rollback();
            return false;
        }
    }

    // Obtener un préstamo por ID
    public function obtenerPorId($id_prestamo) {
        $sql = "SELECT * FROM prestamos WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id_prestamo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    // Verificar y actualizar préstamos vencidos (para cronjob o en cada carga)
    public function actualizarVencidos() {
        $fecha_actual = date('Y-m-d');
        $sql = "UPDATE prestamos SET estado = 'Vencido' WHERE estado = 'Vigente' AND fecha_devolucion_limite < ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("s", $fecha_actual);
        return $stmt->execute();
    }
    // Obtiene el historial de préstamos de una persona
public function obtenerHistorialPorPersona($id_persona) {
    $sql = "SELECT p.*, l.titulo AS libro_titulo, per.nombre AS persona_nombre 
            FROM prestamos p
            JOIN libros l ON p.id_libro = l.id
            JOIN personas per ON p.id_persona = per.id
            WHERE p.id_persona = ?
            ORDER BY p.fecha_prestamo DESC";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param("i", $id_persona);
    $stmt->execute();
    $resultado = $stmt->get_result();
    return $resultado->fetch_all(MYSQLI_ASSOC);
}
}