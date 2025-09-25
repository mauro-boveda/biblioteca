<?php
require_once 'modelos/Libro.php';

class LibrosControlador {
    private $modelo;

    public function __construct() {
        global $conexion; // Usa la conexión global del index.php
        $this->modelo = new Libro($conexion);
    }

    // Acción por defecto: Listar libros con filtros
    public function listar() {
        $filtro = isset($_GET['filtro']) ? $_GET['filtro'] : '';
        $busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : '';

        $libros = $this->modelo->obtenerTodos($filtro, $busqueda);

        // Carga la vista para mostrar el listado
        require_once 'vistas/libros/listado.php';
    }

    // Acción para mostrar el formulario de creación o edición
    public function crearOEditar() {
        $libro = null;
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $libro = $this->modelo->obtenerPorId($id);
        }
        // Carga la vista del formulario
        require_once 'vistas/libros/formulario.php';
    }

    // Acción para guardar un nuevo libro o actualizar uno existente
    public function guardar() {
        // Verifica que el usuario tenga un rol autorizado para esta acción
        if ($_SESSION['usuario_rol'] !== 'Administrador' && $_SESSION['usuario_rol'] !== 'Bibliotecario') {
            header('Location: index.php?error=no_autorizado');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $titulo = $_POST['titulo'];
            $autor = $_POST['autor'];
            $anio = $_POST['anio_publicacion'];
            $disponible = $_POST['disponible'] ?? 1;

            if ($id) {
                $this->modelo->actualizar($id, $titulo, $autor, $anio, $disponible);
            } else {
                $this->modelo->crear($titulo, $autor, $anio);
            }
        }
        header('Location: index.php?controlador=libros&accion=listar');
        exit;
    }

    // Acción para eliminar un libro
    public function eliminar() {
        // Verifica que el usuario tenga un rol autorizado para esta acción
        if ($_SESSION['usuario_rol'] !== 'Administrador' && $_SESSION['usuario_rol'] !== 'Bibliotecario') {
            header('Location: index.php?error=no_autorizado');
            exit;
        }

        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            try {
                $this->modelo->eliminar($id);
                header('Location: index.php?controlador=libros&accion=listar');
            } catch (Exception $e) {
                header('Location: index.php?controlador=libros&accion=listar&error=' . urlencode($e->getMessage()));
            }
            exit;
        }
    }
}