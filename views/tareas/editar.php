<?php
session_start();
require_once '../../models/TareaModel.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$tareaModel = new TareaModel();
$usuario_id = $_SESSION['user_id'];
$tarea_id = $_GET['id'] ?? null;

// Obtener datos de la tarea
if ($tarea_id) {
    $resultado = $tareaModel->obtener_tarea($tarea_id, $usuario_id);

    if (!$resultado['status']) {
        header("Location: listar.php?error=1&msg=" . urlencode($resultado['message']));
        exit;
    }
    $tarea = $resultado['data'];
} else {
    header("Location: listar.php?error=1&msg=ID de tarea no válido");
    exit;
}

// ✅ Obtener el nombre del proyecto asociado (si tiene)
require_once '../../models/ProyectoModel.php';
$proyectoModel = new ProyectoModel();

$proyecto = null;
if (!empty($tarea['proyecto_id'])) {
    $proyecto = $proyectoModel->obtenerPorId($tarea['proyecto_id']);
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Tarea</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        textarea {
            min-height: 80px;
            resize: vertical;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 10px 15px;
            text-decoration: none;
            color: white;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #007bff;
        }

        .btn-primary:hover {
            background: #0056b3;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #dc3545;
        }

        .btn-delete:hover {
            background: #b02a37;
            transform: translateY(-1px);
        }

        .btn-cancel {
            background: #6c757d;
        }

        .btn-cancel:hover {
            background: #565e64;
            transform: translateY(-1px);
        }

        .btn-volver {
            background: #28a745;
        }

        .btn-volver:hover {
            background: #218838;
            transform: translateY(-1px);
        }

        .alert {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .botones-superiores {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Botón Volver al Dashboard -->
        <div class="botones-superiores">
            <a href="/sistema-proyectos/dashboard/index.php" class="btn btn-volver">
                <span>⬅️</span>
                Volver al Dashboard
            </a>
        </div>

        <h1>Editar Tarea</h1>

        <?php if (isset($_GET['error']) && $_GET['error'] == '1'): ?>
            <div class="alert alert-error"><?= htmlspecialchars($_GET['msg'] ?? 'Error al actualizar tarea') ?></div>
        <?php endif; ?>

        <!-- Formulario principal para actualizar -->
        <form method="POST" action="/sistema-proyectos/controllers/TareaController.php">
            <input type="hidden" name="tarea_id" value="<?= $tarea_id ?>">

            <div class="form-group">
                <label for="titulo">Título *</label>
                <input type="text" id="titulo" name="titulo" required value="<?= htmlspecialchars($tarea['titulo']) ?>">
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion"><?= htmlspecialchars($tarea['descripcion']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="estado">Estado</label>
                <select id="estado" name="estado">
                    <option value="pendiente" <?= $tarea['estado'] == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                    <option value="en_progreso" <?= $tarea['estado'] == 'en_progreso' ? 'selected' : '' ?>>En Progreso</option>
                    <option value="completada" <?= $tarea['estado'] == 'completada' ? 'selected' : '' ?>>Completada</option>
                </select>
            </div>

            <div class="form-group">
                <label for="prioridad">Prioridad</label>
                <select id="prioridad" name="prioridad">
                    <option value="baja" <?= $tarea['prioridad'] == 'baja' ? 'selected' : '' ?>>Baja</option>
                    <option value="media" <?= $tarea['prioridad'] == 'media' ? 'selected' : '' ?>>Media</option>
                    <option value="alta" <?= $tarea['prioridad'] == 'alta' ? 'selected' : '' ?>>Alta</option>
                </select>
            </div>

            <div class="form-group">
                <label for="fecha_vencimiento">Fecha de vencimiento</label>
                <input type="date" id="fecha_vencimiento" name="fecha_vencimiento"
                    value="<?= htmlspecialchars($tarea['fecha_vencimiento']) ?>">
            </div>

            
            <div class="form-group">
                <label>Proyecto asociado</label>
                <?php if ($proyecto): ?>
                    <input type="text" value="<?= htmlspecialchars($proyecto['nombre']) ?>" readonly>
                    <input type="hidden" name="proyecto_id" value="<?= htmlspecialchars($proyecto['id']) ?>">
                <?php else: ?>
                    <input type="text" value="(Sin proyecto asignado)" readonly>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <button type="submit" name="actualizar_tarea" class="btn btn-primary">Actualizar</button>
                <a href="listar.php" class="btn btn-cancel">Cancelar</a>
            </div>
        </form>

        <!-- Formulario separado para eliminar -->
        <form method="POST" action="../../controllers/TareaController.php" style="margin-top:15px;">
            <input type="hidden" name="tarea_id" value="<?= $tarea_id ?>">
            <button type="submit" name="eliminar_tarea" class="btn btn-delete"
                onclick="return confirm('¿Estás seguro de eliminar esta tarea?')">
                Eliminar Tarea
            </button>
        </form>
    </div>
</body>

</html>