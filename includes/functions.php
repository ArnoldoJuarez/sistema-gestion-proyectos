<?php
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function verifyPassword($password, $hashedPassword) {
    return password_verify($password, $hashedPassword);
}

function redirect($path) {
    // Ajusta según tu carpeta principal
    $base_url = "/sistema-proyectos";
    header("Location: " . $base_url . $path);
    exit();
}


function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect("/auth/login.php");
    }
}
?>