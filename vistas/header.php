<header>
    <nav>
        <a href="index.php">Libros</a>
        
        <?php if ($_SESSION['usuario_rol'] == 'Administrador' || $_SESSION['usuario_rol'] == 'Bibliotecario'): ?>
            <a href="index.php?controlador=personas">Personas</a>
            <a href="index.php?controlador=prestamos">Préstamos</a>
        <?php endif; ?>

        <a href="index.php?controlador=autenticacion&accion=logout" style="float: right;">Cerrar Sesión (<?= htmlspecialchars($_SESSION['usuario_nombre']) ?>)</a>
    </nav>
</header>