<?php
session_start();
require_once '../../models/ProyectoModel.php';

// Verificar sesión
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$proyectoModel = new ProyectoModel();
$usuario_id = $_SESSION['user_id'];
$proyecto_id = $_GET['id'] ?? null;

// Obtener datos del proyecto a editar
if ($proyecto_id) {
    $resultado = $proyectoModel->obtener_proyecto($proyecto_id, $usuario_id);
    
    if (!$resultado['status']) {
        header("Location: listaproyectos.php?error=1&msg=" . urlencode($resultado['message']));
        exit;
    }
    $proyecto = $resultado['data'];
} else {
    header("Location: listaproyectos.php?error=1&msg=ID de proyecto no válido");
    exit;
}

// Procesar actualización si viene del formulario
if (isset($_POST['actualizar'])) {
    $nombre = trim($_POST['nombreproyecto'] ?? '');
    $descripcion = trim($_POST['description'] ?? '');

    // Validaciones
    if (empty($nombre) || empty($descripcion)) {
        $error = "Todos los campos son obligatorios";
    } else {
        // Llamar al método actualizar del modelo
        $resultado = $proyectoModel->actualizar_proyecto($proyecto_id, $usuario_id, $nombre, $descripcion);
        
        if ($resultado['status']) {
            header("Location: listaproyectos.php?actualizado=ok&msg=" . urlencode($resultado['message']));
            exit;
        } else {
            $error = $resultado['message'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Proyecto</title>
    <style>
        .container { max-width: 600px; margin: 20px auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .btn { padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary { background: #007bff; color: white; }
        .btn-cancel { background: #6c757d; color: white; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Editar Proyecto</h1>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="idproyecto" value="<?= $proyecto_id ?>">
            
            <div class="form-group">
                <label for="nombreproyecto">Nombre del Proyecto:</label>
                <input type="text" id="nombreproyecto" name="nombreproyecto" 
                       value="<?= htmlspecialchars($proyecto['nombre']) ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Descripción:</label>
                <textarea id="description" name="description" rows="5" required><?= htmlspecialchars($proyecto['descripcion']) ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" name="actualizar" class="btn btn-primary">Actualizar Proyecto</button>
                <a href="listaproyectos.php" class="btn btn-cancel">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>