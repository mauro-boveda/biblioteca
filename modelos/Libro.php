<?php
class Libro {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    // Método para obtener todos los libros, con filtros y búsqueda
    public function obtenerTodos($filtro = '', $busqueda = '') {
        $sql = "SELECT * FROM libros";
        $condiciones = [];
        $parametros = [];

        if ($filtro == 'disponible') {
            $condiciones[] = "disponible = 1";
        } elseif ($filtro == 'prestado') {
            $condiciones[] = "disponible = 0";
        }

        if (!empty($busqueda)) {
            $condiciones[] = "(titulo LIKE ? OR autor LIKE ?)";
            $busquedaLike = '%' . $busqueda . '%';
            $parametros[] = $busquedaLike;
            $parametros[] = $busquedaLike;
        }

        if (!empty($condiciones)) {
            $sql .= " WHERE " . implode(" AND ", $condiciones);
        }

        $stmt = $this->conexion->prepare($sql);

        if (!empty($parametros)) {
            $tipos = str_repeat('s', count($parametros));
            $stmt->bind_param($tipos, ...$parametros);
        }

        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Método para obtener un libro por su ID
    public function obtenerPorId($id) {
        $sql = "SELECT * FROM libros WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    // Método para crear un nuevo libro
    public function crear($titulo, $autor, $anio) {
        $sql = "INSERT INTO libros (titulo, autor, anio_publicacion) VALUES (?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("ssi", $titulo, $autor, $anio);
        return $stmt->execute();
    }

    // Método para actualizar un libro
    public function actualizar($id, $titulo, $autor, $anio, $disponible) {
        $sql = "UPDATE libros SET titulo = ?, autor = ?, anio_publicacion = ?, disponible = ? WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("ssiii", $titulo, $autor, $anio, $disponible, $id);
        return $stmt->execute();
    }

    // Método para eliminar un libro
    public function eliminar($id) {
        $this->conexion->begin_transaction();
        try {
            // Cancelar cualquier reserva activa para el libro
            $sql_cancel_reservas = "UPDATE reservas SET estado = 'Cancelada' WHERE id_libro = ? AND estado = 'Activa'";
            $stmt_cancel_reservas = $this->conexion->prepare($sql_cancel_reservas);
            if ($stmt_cancel_reservas === false) {
                throw new Exception("Error al preparar la consulta de cancelación de reservas: " . $this->conexion->error);
            }
            $stmt_cancel_reservas->bind_param("i", $id);
            if ($stmt_cancel_reservas->execute() === false) {
                throw new Exception("Error al cancelar reservas: " . $stmt_cancel_reservas->error);
            }

            // Obtener y devolver cualquier préstamo vigente usando Prestamo.php
            $sql_prestamos_vigentes = "SELECT id FROM prestamos WHERE id_libro = ? AND estado = 'Vigente'";
            $stmt_prestamos = $this->conexion->prepare($sql_prestamos_vigentes);
            $stmt_prestamos->bind_param("i", $id);
            $stmt_prestamos->execute();
            $result_prestamos = $stmt_prestamos->get_result();
            require_once 'modelos/Prestamo.php';
            $prestamo_modelo = new Prestamo($this->conexion);
            while ($prestamo = $result_prestamos->fetch_assoc()) {
                $prestamo_modelo->devolver($prestamo['id']);
            }

            // Verificar si aún quedan reservas activas o completadas
            $sql_check_reservas = "SELECT COUNT(*) as count FROM reservas WHERE id_libro = ? AND estado IN ('Activa', 'Completada')";
            $stmt_check_reservas = $this->conexion->prepare($sql_check_reservas);
            $stmt_check_reservas->bind_param("i", $id);
            $stmt_check_reservas->execute();
            $result_reservas = $stmt_check_reservas->get_result();
            $row_reservas = $result_reservas->fetch_assoc();

            if ($row_reservas['count'] > 0) {
                throw new Exception("No se puede eliminar el libro porque está asociado a reservas (activas o completadas).");
            }

            // Verificar si aún quedan préstamos vigentes o completados
            $sql_check_prestamos = "SELECT COUNT(*) as count FROM prestamos WHERE id_libro = ? AND estado NOT IN ('Devuelto')";
            $stmt_check_prestamos = $this->conexion->prepare($sql_check_prestamos);
            $stmt_check_prestamos->bind_param("i", $id);
            $stmt_check_prestamos->execute();
            $result_prestamos = $stmt_check_prestamos->get_result();
            $row_prestamos = $result_prestamos->fetch_assoc();

            if ($row_prestamos['count'] > 0) {
                // Depuración: Mostrar los préstamos restantes
                $sql_debug = "SELECT * FROM prestamos WHERE id_libro = ? AND estado NOT IN ('Devuelto')";
                $stmt_debug = $this->conexion->prepare($sql_debug);
                $stmt_debug->bind_param("i", $id);
                $stmt_debug->execute();
                $debug_result = $stmt_debug->get_result();
                $prestamos_restantes = $debug_result->fetch_all(MYSQLI_ASSOC);
                error_log("Préstamos restantes para id_libro = $id: " . print_r($prestamos_restantes, true));
                throw new Exception("No se puede eliminar el libro porque está asociado a préstamos (vigentes o no devueltos). Revisar logs para detalles.");
            }

            // Eliminar el libro
            $sql_delete = "DELETE FROM libros WHERE id = ?";
            $stmt_delete = $this->conexion->prepare($sql_delete);
            $stmt_delete->bind_param("i", $id);
            if ($stmt_delete->execute() === false) {
                throw new Exception("Error al eliminar el libro: " . $stmt_delete->error);
            }

            $this->conexion->commit();
            return true;
        } catch (Exception $e) {
            $this->conexion->rollback();
            throw $e;
        }
    }

    // Métodos para gestionar la disponibilidad del libro
    public function marcarComoPrestado($id) {
        $sql = "UPDATE libros SET disponible = 0 WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function marcarComoDisponible($id) {
        $sql = "UPDATE libros SET disponible = 1 WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}