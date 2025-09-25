<?php
require_once 'modelos/Autenticacion.php';

class AutenticacionControlador {
    private $modelo;

    public function __construct() {
        global $conexion;
        $this->modelo = new Autenticacion($conexion);
    }

    public function login() {
        require_once 'vistas/autenticacion/login.php';
    }

    public function validar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $usuario = $this->modelo->validarCredenciales($email, $password);

            if ($usuario) {
                // Inicia la sesión y guarda los datos del usuario
                session_start();
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_rol'] = $usuario['rol_nombre'];
                
                header('Location: index.php');
                exit;
            } else {
                header('Location: index.php?controlador=autenticacion&accion=login&error=1');
                exit;
            }
        }
    }

    public function logout() {
        session_start();
        session_unset(); // Elimina todas las variables de sesión
        session_destroy(); // Destruye la sesión
        header('Location: index.php?controlador=autenticacion&accion=login');
        exit;
    }
}