<?php
session_start();
require_once '../models/ProyectoModel.php';

$proyecto = new ProyectoModel();

// ✅ Si viene del formulario (botón "Crear Proyecto")
if (isset($_POST['registrarproyecto'])) {
    $nombre = trim($_POST['nombreproyecto'] ?? '');
    $descripcion = trim($_POST['description'] ?? '');
    $usuario_id = $_SESSION['user_id'] ?? null;

    // Validaciones
    if (empty($nombre) || empty($descripcion)) {
        header("Location: ../views/proyectos/crearproyecto.php?error=1&msg=" . urlencode("Todos los campos son obligatorios"));
        exit;
    }

    if (!$usuario_id) {
        header("Location: ../views/auth/login.php?error=1&msg=" . urlencode("Sesión expirada"));
        exit;
    }

    // Registrar el proyecto
    $resultado = $proyecto->registrar_proyecto($nombre, $descripcion, $usuario_id);

    if ($resultado['status']) {
        header("Location: /sistema-proyectos/views/proyectos/listaproyectos.php?registro=ok");
        exit;
    } else {
        header("Location: ../views/proyectos/crearproyecto.php?error=1&msg=" . urlencode($resultado['message']));
        exit;
    }
}

// ✅ Si la acción es "eliminar proyecto"
elseif (isset($_POST['eliminar'])) {
    $proyecto_id = $_POST['idproyecto'] ?? null;
    $usuario_id = $_SESSION['user_id'] ?? null;

    // Validaciones
    if (empty($proyecto_id)) {
        header("Location: ../views/proyectos/listaproyectos.php?error=1&msg=" . urlencode("ID de proyecto no válido"));
        exit;
    }

    if (!$usuario_id) {
        header("Location: ../views/auth/login.php?error=1&msg=" . urlencode("Sesión expirada"));
        exit;
    }

    // Llamar al método eliminar del modelo
    $resultado = $proyecto->eliminar_proyecto($proyecto_id, $usuario_id);

    // Redirigir según el resultado
    if ($resultado['status']) {
        header("Location: ../views/proyectos/listaproyectos.php?eliminado=ok&msg=" . urlencode($resultado['message']));
        exit;
    } else {
        header("Location: ../views/proyectos/listaproyectos.php?error=1&msg=" . urlencode($resultado['message']));
        exit;
    }
}

// ✅ Si la acción es "actualizar proyecto"
elseif (isset($_POST['actualizar'])) {
    $proyecto_id = $_POST['idproyecto'] ?? null;
    $nombre = trim($_POST['nombreproyecto'] ?? '');
    $descripcion = trim($_POST['description'] ?? '');
    $usuario_id = $_SESSION['user_id'] ?? null;

    // Validaciones
    if (empty($proyecto_id) || empty($nombre) || empty($descripcion)) {
        header("Location: ../views/proyectos/editarproyecto.php?id=" . $proyecto_id . "&error=1&msg=" . urlencode("Todos los campos son obligatorios"));
        exit;
    }

    if (!$usuario_id) {
        header("Location: ../views/auth/login.php?error=1&msg=" . urlencode("Sesión expirada"));
        exit;
    }

    // Llamar al método actualizar del modelo
    $resultado = $proyecto->actualizar_proyecto($proyecto_id, $usuario_id, $nombre, $descripcion);

    if ($resultado['status']) {
        header("Location: ../views/proyectos/listaproyectos.php?actualizado=ok&msg=" . urlencode($resultado['message']));
        exit;
    } else {
        header("Location: ../views/proyectos/editarproyecto.php?id=" . $proyecto_id . "&error=1&msg=" . urlencode($resultado['message']));
        exit;
    }
}

// ✅ Si la acción es "listar proyectos"
elseif (isset($_GET['listar'])) {
    $usuario_id = $_SESSION['user_id'] ?? null;

    if (!$usuario_id) {
        header("Location: ../views/auth/login.php?error=1&msg=" . urlencode("Sesión expirada"));
        exit;
    }

    // Llamar al método del modelo
    $proyectos = $proyecto->listar_proyectos_por_usuario($usuario_id);

    // Cargar la vista con los datos
    include '../views/proyectos/listaproyectos.php';
    exit;
}

// Si no hay acción válida
else {
    header("Location: ../views/proyectos/crearproyecto.php");
    exit;
}
