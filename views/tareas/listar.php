<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Incluir el modelo directamente
require_once __DIR__ . '/../../models/TareaModel.php';

$tareaModel = new TareaModel();
$usuario_id = $_SESSION['user_id'];
$proyecto_id = $_GET['proyecto_id'] ?? null;

// Obtener tareas
$resultado = $tareaModel->listar_tareas_por_usuario($usuario_id, $proyecto_id);
$tareas = $resultado['status'] ? $resultado['data'] : [];
$error = $resultado['status'] ? null : $resultado['message'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Tareas</title>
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
        }

        .container {
            max-width: 1300px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        h1 { 
            text-align: center; 
            color: #333;
            margin-bottom: 30px;
            font-size: 2.5em;
            background: linear-gradient(45deg, #007bff, #0056b3);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .alert {
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 10px;
            font-weight: 500;
            border-left: 5px solid;
        }

        .alert-success {
            background: linear-gradient(45deg, #d4edda, #c3e6cb);
            color: #155724;
            border-left-color: #28a745;
        }

        .alert-error {
            background: linear-gradient(45deg, #f8d7da, #f5c6cb);
            color: #721c24;
            border-left-color: #dc3545;
        }

        /* Contenedor de botones */
        .botones-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .botones-izquierda {
            display: flex;
            gap: 15px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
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

        .btn-edit { 
            background: linear-gradient(45deg, #17a2b8, #138496);
            color: white; 
            padding: 8px 16px;
            font-size: 12px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-edit:hover {
            background: linear-gradient(45deg, #138496, #117a8b);
            transform: translateY(-1px);
        }

        .btn-delete { 
            background: linear-gradient(45deg, #dc3545, #c82333);
            color: white; 
            border: none; 
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-delete:hover { 
            background: linear-gradient(45deg, #c82333, #bd2130);
            transform: translateY(-1px);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .table th, .table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }

        .table th {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        .table tr {
            transition: all 0.2s ease;
        }

        .table tr:hover {
            background: #f8f9fa;
            transform: scale(1.01);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .empty-state h3 {
            margin-bottom: 20px;
            font-size: 1.5em;
            color: #495057;
        }

        .acciones {
            display: flex;
            gap: 8px;
        }

        /* Badges para estado y prioridad */
        .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-pendiente { background: #fff3cd; color: #856404; }
        .badge-progreso { background: #cce7ff; color: #004085; }
        .badge-completada { background: #d4edda; color: #155724; }
        .badge-alta { background: #f8d7da; color: #721c24; }
        .badge-media { background: #fff3cd; color: #856404; }
        .badge-baja { background: #d1ecf1; color: #0c5460; }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 10px auto;
            }

            .botones-header {
                flex-direction: column;
                align-items: stretch;
            }

            .botones-izquierda {
                justify-content: center;
                margin-bottom: 15px;
            }

            .table {
                font-size: 14px;
            }

            .table th, .table td {
                padding: 8px 4px;
            }

            .acciones {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Mis Tareas</h1>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">✅ <?= htmlspecialchars($_GET['msg'] ?? 'Operación exitosa') ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">❌ <?= htmlspecialchars($_GET['msg'] ?? 'Error en la operación') ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Botones de acción -->
        <div class="botones-header">
            <div class="botones-izquierda">
                <a href="crear.php" class="btn btn-primary">
                    <span>➕</span>
                    Nueva Tarea
                </a>
                <a href="/sistema-proyectos/dashboard/index.php" class="btn btn-volver">
                    <span>⬅️</span>
                    Volver al Dashboard
                </a>
            </div>
        </div>

        <?php if (empty($tareas)): ?>
            <div class="empty-state">
                <h3>No hay tareas registradas</h3>
                <p>Crea tu primera tarea para comenzar a organizar tu trabajo</p>
                <a href="crear.php" class="btn btn-primary" style="margin-top: 20px;">
                    <span>➕</span>
                    Crear primera tarea
                </a>
            </div>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th>Prioridad</th>
                        <th>Vencimiento</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tareas as $tarea): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($tarea['titulo']) ?></strong></td>
                            <td><?= htmlspecialchars(substr($tarea['descripcion'] ?? '', 0, 60)) ?><?= strlen($tarea['descripcion'] ?? '') > 60 ? '...' : '' ?></td>
                            <td>
                                <span class="badge badge-<?= strtolower($tarea['estado']) ?>">
                                    <?= htmlspecialchars($tarea['estado']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-<?= strtolower($tarea['prioridad']) ?>">
                                    <?= htmlspecialchars($tarea['prioridad']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($tarea['fecha_vencimiento']): 
                                    $fecha_vencimiento = strtotime($tarea['fecha_vencimiento']);
                                    $hoy = strtotime('today');
                                    $clase = $fecha_vencimiento < $hoy ? 'style="color: #dc3545; font-weight: bold;"' : 
                                            ($fecha_vencimiento == $hoy ? 'style="color: #ffc107; font-weight: bold;"' : '');
                                ?>
                                    <span <?= $clase ?>>
                                        📅 <?= date('d/m/Y', $fecha_vencimiento) ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color: #6c757d;">⏳ Sin fecha</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="acciones">
                                    <a href="editar.php?id=<?= $tarea['id'] ?>" class="btn-edit">✏️ Editar</a>
                                    <form method="POST" action="../../controllers/TareaController.php" style="display:inline;">
                                        <input type="hidden" name="tarea_id" value="<?= $tarea['id'] ?>">
                                        <button type="submit" name="eliminar_tarea" class="btn-delete"
                                                onclick="return confirm('¿Estás seguro de que quieres eliminar esta tarea?')">
                                            🗑️ Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>