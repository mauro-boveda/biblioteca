<?php
require_once 'modelos/Persona.php';

class PersonasControlador {
    private $modelo;

    public function __construct() {
        global $conexion;
        $this->modelo = new Persona($conexion);
    }

    // Acción para listar personas con filtros de búsqueda
    public function listar() {
        $busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : '';
        $personas = $this->modelo->obtenerTodos($busqueda);

        require_once 'vistas/personas/listado.php';
    }

    // Acción para mostrar el formulario de creación o edición
    public function crearOEditar() {
        if ($_SESSION['usuario_rol'] !== 'Administrador') {
            header('Location: index.php?error=no_autorizado');
            exit;
        }
        
        $persona = null;
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $persona = $this->modelo->obtenerPorId($id);
        }
        $roles = $this->modelo->obtenerRoles();

        require_once 'vistas/personas/formulario.php';
    }

    // Acción para guardar una persona (crear o actualizar)
    public function guardar() {
        if ($_SESSION['usuario_rol'] !== 'Administrador') {
            header('Location: index.php?error=no_autorizado');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $nombre = $_POST['nombre'];
            $email = $_POST['email'];
            $id_rol = $_POST['id_rol'];

            if ($id) {
                $this->modelo->actualizar($id, $nombre, $email, $id_rol);
            } else {
                $password = $_POST['password'];
                $this->modelo->crear($nombre, $email, $password, $id_rol);
            }
        }
        header('Location: index.php?controlador=personas&accion=listar');
        exit;
    }
    
    // Acción para eliminar una persona
    public function eliminar() {
        if ($_SESSION['usuario_rol'] !== 'Administrador') {
            header('Location: index.php?error=no_autorizado');
            exit;
        }

        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $this->modelo->eliminar($id);
        }
        header('Location: index.php?controlador=personas&accion=listar');
        exit;
    }
}