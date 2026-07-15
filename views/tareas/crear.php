<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../../models/ProyectoModel.php';
$proyectoModel = new ProyectoModel();
$proyectos = $proyectoModel->obtenerProyectosPorUsuario($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Crear Nueva Tarea</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 90%;
            max-width: 500px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
            font-size: 28px;
            background: linear-gradient(45deg, #007bff, #0056b3);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-weight: 600;
            display: block;
            margin-bottom: 8px;
            color: #495057;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .botones-container {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            flex: 1;
            justify-content: center;
        }

        .btn-primary {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #218838, #1e9e8a);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
        }

        .btn-volver {
            background: linear-gradient(45deg, #6c757d, #5a6268);
            color: white;
        }

        .btn-volver:hover {
            background: linear-gradient(45deg, #5a6268, #495057);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.3);
        }

        .btn:active {
            transform: translateY(0);
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 500;
            border-left: 5px solid;
        }

        .alert-error {
            background: linear-gradient(45deg, #f8d7da, #f5c6cb);
            color: #721c24;
            border-left-color: #dc3545;
        }

        .alert-success {
            background: linear-gradient(45deg, #d4edda, #c3e6cb);
            color: #155724;
            border-left-color: #28a745;
        }

        @media (max-width: 480px) {
            .container {
                padding: 20px;
            }
            
            .botones-container {
                flex-direction: column;
            }
            
            .btn {
                flex: none;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>📝 Crear Nueva Tarea</h2>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">❌ <?= htmlspecialchars($_GET['msg']) ?></div>
        <?php elseif (isset($_GET['success'])): ?>
            <div class="alert alert-success">✅ <?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>

        <form method="POST" action="../../controllers/TareaController.php">
            <div class="form-group">
                <label>Título *</label>
                <input type="text" name="titulo" required placeholder="Ingresa el título de la tarea">
            </div>

            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" placeholder="Describe los detalles de la tarea..."></textarea>
            </div>

            <div class="form-group">
                <label>Estado</label>
                <select name="estado">
                    <option value="pendiente">Pendiente</option>
                    <option value="en progreso">En Progreso</option>
                    <option value="completada">Completada</option>
                </select>
            </div>

            <div class="form-group">
                <label>Prioridad</label>
                <select name="prioridad">
                    <option value="baja">Baja</option>
                    <option value="media" selected>Media</option>
                    <option value="alta">Alta</option>
                </select>
            </div>

            <div class="form-group">
                <label>Fecha de vencimiento</label>
                <input type="date" name="fecha_vencimiento">
            </div>

            <div class="form-group">
                <label>Proyecto</label>
                <select name="proyecto_id">
                    <option value="">-- Selecciona un proyecto --</option>
                    <?php if (!empty($proyectos)): ?>
                        <?php foreach ($proyectos as $proyecto): ?>
                            <option value="<?= htmlspecialchars($proyecto['id']) ?>">
                                <?= htmlspecialchars($proyecto['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">(No tienes proyectos disponibles)</option>
                    <?php endif; ?>
                </select>
            </div>

            <div class="botones-container">
                <button type="submit" name="crear_tarea" class="btn btn-primary">
                    <span>💾</span>
                    Guardar Tarea
                </button>
                <a href="/sistema-proyectos/dashboard/index.php" class="btn btn-volver">
                    <span>⬅️</span>
                    Volver al Dashboard
                </a>
            </div>
        </form>
    </div>
</body>

</html>