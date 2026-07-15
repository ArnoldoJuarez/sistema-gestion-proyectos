<?php
require_once '../includes/session.php'; // Asegúrate que tenga session_start()

// Vaciar todas las variables de sesión
$_SESSION = [];

// Destruir la cookie de sesión
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}

// Destruir la sesión
session_destroy();

// Redirigir al login correcto según tu proyecto
header("Location: /sistema-proyectos/auth/login.php");
exit();
