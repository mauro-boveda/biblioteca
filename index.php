<?php
session_start(); // Inicia la sesión al principio de todo

require_once 'configuracion/conexion.php';

// Controlador y acción por defecto
$controladorNombre = isset($_GET['controlador']) ? $_GET['controlador'] : 'libros';
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';

// Lógica de autenticación:
// Si el usuario no está logueado Y no está en la página de login, lo redirigimos.
if (!isset($_SESSION['usuario_id']) && $controladorNombre !== 'autenticacion') {
    // Redirige al login, pasando la URL de retorno
    header('Location: index.php?controlador=autenticacion&accion=login');
    exit;
}

// El resto del código es el mismo que tenías
$rutaControlador = 'controladores/' . $controladorNombre . 'Controlador.php';

if (file_exists($rutaControlador)) {
    require_once $rutaControlador;
    $claseControlador = ucfirst($controladorNombre) . 'Controlador';
    $controlador = new $claseControlador();

    if (method_exists($controlador, $accion)) {
        $controlador->$accion();
    } else {
        die("Error 404: La acción '" . $accion . "' no existe.");
    }
} else {
    die("Error 404: El controlador '" . $controladorNombre . "' no existe.");
}