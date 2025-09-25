<?php
class Persona {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    // Obtiene todas las personas, con su rol asociado, y con filtros
    public function obtenerTodos($busqueda = '') {
        $sql = "SELECT p.*, r.nombre AS rol_nombre FROM personas p JOIN roles r ON p.id_rol = r.id";
        $parametros = [];

        if (!empty($busqueda)) {
            $sql .= " WHERE p.nombre LIKE ? OR p.email LIKE ?";
            $busquedaLike = '%' . $busqueda . '%';
            $parametros[] = $busquedaLike;
            $parametros[] = $busquedaLike;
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

    // Obtiene una persona por su ID
    public function obtenerPorId($id) {
        $sql = "SELECT * FROM personas WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    // Obtiene todos los roles disponibles
    public function obtenerRoles() {
        $sql = "SELECT * FROM roles";
        $resultado = $this->conexion->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Crea una nueva persona
    public function crear($nombre, $email, $password, $id_rol) {
        $passwordCifrada = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO personas (nombre, email, password, id_rol) VALUES (?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("sssi", $nombre, $email, $passwordCifrada, $id_rol);
        return $stmt->execute();
    }

    // Actualiza una persona
    public function actualizar($id, $nombre, $email, $id_rol) {
        $sql = "UPDATE personas SET nombre = ?, email = ?, id_rol = ? WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("ssii", $nombre, $email, $id_rol, $id);
        return $stmt->execute();
    }

    // Elimina una persona
    public function eliminar($id) {
        $sql = "DELETE FROM personas WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}