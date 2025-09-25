<?php
class Autenticacion {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function validarCredenciales($email, $password) {
        $sql = "SELECT p.*, r.nombre AS rol_nombre FROM personas p JOIN roles r ON p.id_rol = r.id WHERE email = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $persona = $resultado->fetch_assoc();
            // Verifica la contraseña
            if (password_verify($password, $persona['password'])) {
                return $persona; // Retorna los datos de la persona si es válido
            }
        }
        return false; // Credenciales inválidas
    }
}