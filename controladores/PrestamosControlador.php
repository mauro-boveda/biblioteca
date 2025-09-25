<?php
require_once 'modelos/Prestamo.php';
require_once 'modelos/Reserva.php';
require_once 'modelos/Libro.php';
require_once 'modelos/Persona.php';

class PrestamosControlador {
    private $modeloPrestamo;
    private $modeloReserva;
    private $modeloLibro;
    private $modeloPersona;

    public function __construct() {
        global $conexion;
        $this->modeloPrestamo = new Prestamo($conexion);
        $this->modeloReserva = new Reserva($conexion);
        $this->modeloLibro = new Libro($conexion);
        $this->modeloPersona = new Persona($conexion);
    }

    public function listar() {
        $prestamos = $this->modeloPrestamo->obtenerTodos();
        $reservas = $this->modeloReserva->obtenerTodas();
        $this->modeloPrestamo->actualizarVencidos();
        require_once 'vistas/prestamos/listado.php';
    }

    public function nuevo() {
        $libros = $this->modeloLibro->obtenerTodos(); 
        $personas = $this->modeloPersona->obtenerTodos();
        require_once 'vistas/prestamos/formulario.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_libro = $_POST['id_libro'];
            $id_persona = $_POST['id_persona'];

            $libro = $this->modeloLibro->obtenerPorId($id_libro);

            if ($libro['disponible'] == 1) {
                $this->modeloPrestamo->crear($id_libro, $id_persona);
                $this->modeloReserva->completarReserva($id_libro, $id_persona); // Marca la reserva como completada
            } else {
                // Aquí podrías añadir una lógica para notificar al usuario
                // que el libro no está disponible y que debe reservarlo.
            }
        }
        header('Location: index.php?controlador=prestamos&accion=listar');
        exit;
    }

    public function devolver() {
        if (isset($_GET['id'])) {
            $id_prestamo = $_GET['id'];
            $this->modeloPrestamo->devolver($id_prestamo);
        }
        header('Location: index.php?controlador=prestamos&accion=listar');
        exit;
    }

    // NUEVA ACCIÓN: Historial de préstamos de una persona
    public function historial() {
        $persona = null;
        $historial = [];
        if (isset($_GET['id_persona'])) {
            $id_persona = $_GET['id_persona'];
            $persona = $this->modeloPersona->obtenerPorId($id_persona);
            $historial = $this->modeloPrestamo->obtenerHistorialPorPersona($id_persona);
        }
        require_once 'vistas/prestamos/historial.php';
    }

    // NUEVA ACCIÓN: Crear una reserva
    public function reservar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_libro = $_POST['id_libro'];
            $id_persona = $_POST['id_persona'];
            $this->modeloReserva->crear($id_libro, $id_persona);
        }
        header('Location: index.php?controlador=prestamos&accion=listar');
        exit;
    }

    public function cancelarReserva() {
    if (isset($_GET['id'])) {
        $id_reserva = $_GET['id'];
        $this->modeloReserva->cancelar($id_reserva);
    }
    header('Location: index.php?controlador=prestamos&accion=listar');
    exit;
}

}