<?php
session_start();
if (isset($_SESSION['admin_activo'])) {
    header("Location: panel.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - InnovaBet</title>
    <link rel="stylesheet" href="../estilos.css">
    <style>
        body { background-color: #0b1d28; color: white; font-family: Arial, sans-serif; }
        .login-container { width: 400px; margin: 80px auto; background-color: #134e5e; border: 2px solid #71b280; padding: 25px; border-radius: 6px; box-shadow: 0px 5px 15px rgba(113, 178, 128, 0.3); }
        h2 { color: #71b280; text-align: center; margin-bottom: 20px; }
        label { font-weight: bold; }
        input[type="text"], input[type="password"] { width: 93%; padding: 8px; margin-top: 5px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-ingresar { background-color: #ff9800; color: white; border: none; padding: 8px 15px; font-weight: bold; cursor: pointer; border-radius: 4px; }
        .btn-ingresar:hover { background-color: #e68a00; }
        .btn-cancelar { background-color: #cccccc; color: #333333; border: none; padding: 8px 15px; font-weight: bold; cursor: pointer; border-radius: 4px; margin-left: 10px; }
        .btn-cancelar:hover { background-color: #b3b3b3; }
        .error-msg { color: #ff6b6b; text-align: center; margin-bottom: 15px; font-weight: bold; }
    </style>
</head>
<body>

    <header>
        <div class="header-info">
            <h1>InnovaBet</h1>
            <p>Acceso Administrativo</p>
        </div>
    </header>

    <div class="login-container">
        <h2>Iniciar Sesión</h2>

        <?php if(isset($_GET['error'])): ?>
            <p class="error-msg">Error: Usuario o contraseña incorrectos.</p>
        <?php endif; ?>

        <form action="auth.php" method="POST">
            <label for="usuario">Usuario:</label><br>
            <input type="text" name="usuario" id="usuario" required><br>

            <label for="password">Contraseña:</label><br>
            <input type="password" name="password" id="password" required><br>

            <div style="text-align: center; margin-top: 10px;">
                <button type="submit" class="btn-ingresar">Ingresar</button>
                <button type="button" class="btn-cancelar" onclick="window.location.href='../index.html'">Cancelar</button>
            </div>
        </form>
    </div>

</body>
</html>