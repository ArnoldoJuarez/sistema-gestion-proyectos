<?php
// UsuarioController.php
require_once '../models/UsuarioModel.php';

if (isset($_POST['registrar'])) {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $usuario = new UsuarioModel();
    $resultado = $usuario->registrar($nombre, $email, $password);

    // Si falla, mostramos el mensaje sin redirigir
    if (!$resultado['status']) {
        $error = $resultado['message'];
        include '../auth/register.php';
        exit;
    }

    header("Location: /sistema-proyectos/auth/login.php?registro=ok");
    exit;
}



