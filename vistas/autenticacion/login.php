<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="recursos/css/estilos.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { text-align: center; border: 1px solid #ccc; padding: 20px; border-radius: 8px; }
        .login-container h1 { margin-bottom: 20px; }
        .login-container form div { margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Iniciar Sesión</h1>
        <?php if (isset($_GET['error'])): ?>
            <p style="color: red;">Credenciales incorrectas.</p>
        <?php endif; ?>
        <form action="index.php?controlador=autenticacion&accion=validar" method="POST">
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div>
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>