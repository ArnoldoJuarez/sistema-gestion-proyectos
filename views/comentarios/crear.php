<?php
session_start();
require_once '../../models/TareaModel.php'; // Necesario para obtener las tareas

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$tareaModel = new TareaModel();
$usuario_id = $_SESSION['user_id'];

// Si viene desde una tarea específica
$tarea_id = $_GET['tarea_id'] ?? '';

// Obtener todas las tareas del usuario para el select
$resultadoTareas = $tareaModel->listar_tareas_por_usuario($usuario_id);
$tareas = $resultadoTareas['status'] ? $resultadoTareas['data'] : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Comentario</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .container { width: 450px; margin: 50px auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; display: block; margin-bottom: 5px; }
        textarea, select, input { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #007bff; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .alert { padding: 10px; margin-bottom: 10px; border-radius: 4px; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .alert-success { background: #d4edda; color: #155724; }
        a { text-decoration: none; color: #333; margin-left: 10px; }
        
        .btn-volver {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #28a745;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: bold;
            transition: all 0.3s ease;
            width: auto;
        }
        .btn-volver:hover {
            background: #218838;
            transform: translateY(-1px);
        }
        .boton-volver-container {
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Botón Volver al Dashboard -->
    <div class="boton-volver-container">
        <a href="/sistema-proyectos/dashboard/index.php" class="btn-volver">
            <span>⬅️</span>
            Volver al Dashboard
        </a>
    </div>

    <h2>Nuevo Comentario</h2>

    <!-- Mostrar mensajes -->
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php elseif (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <form action="../../controllers/ComentarioController.php" method="POST">
        <input type="hidden" name="accion" value="crear">

        <div class="form-group">
            <label>Contenido:</label>
            <textarea name="contenido" required placeholder="Escribe tu comentario..."></textarea>
        </div>

        <div class="form-group">
            <label>Tarea relacionada:</label>
            <?php if ($tarea_id): ?>
                <!-- Si viene desde una tarea específica, la mostramos bloqueada -->
                <input type="text" value="<?php
                    foreach ($tareas as $t) {
                        if ($t['id'] == $tarea_id) {
                            echo htmlspecialchars($t['titulo']);
                            break;
                        }
                    }
                ?>" readonly>
                <input type="hidden" name="tarea_id" value="<?= htmlspecialchars($tarea_id) ?>">
            <?php else: ?>
                <!-- Si no viene tarea específica, mostrar un select -->
                <select name="tarea_id" required>
                    <option value="">-- Selecciona una tarea --</option>
                    <?php foreach ($tareas as $t): ?>
                        <option value="<?= $t['id'] ?>">
                            <?= htmlspecialchars($t['titulo']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>
        </div>

        <button type="submit">Guardar</button>
        <a href="listar.php">Cancelar</a>
    </form>
</div>
</body>
</html>