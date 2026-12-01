<?php
session_start();

$usuario_valido = "admin";
$password_valido = "utcj123";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($usuario === $usuario_valido && $password === $password_valido) {
        $_SESSION['admin_activo'] = $usuario;
        header("Location: panel.php");
        exit();
    } else {
        header("Location: login.php?error=1");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>