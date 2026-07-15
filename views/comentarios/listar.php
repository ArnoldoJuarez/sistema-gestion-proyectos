<?php
// views/comentarios/listar.php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /sistema-proyectos/auth/login.php");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// ✅ CARGAR EL MODELO DIRECTAMENTE (solución temporal)
require_once '../../models/ComentarioModel.php';

$comentarioModel = new ComentarioModel();
$resultado = $comentarioModel->listar_comentarios();
$comentarios = $resultado['status'] ? $resultado['data'] : [];

// Mensajes
$msg = $_GET['msg'] ?? '';
$success = isset($_GET['success']);
$error = isset($_GET['error']);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de Comentarios</title>
    <style>
        /* Estilos generales */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 600;
        }

        /* Contenedor de botones */
        .botones-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .botones-izquierda {
            display: flex;
            gap: 15px;
        }

        /* Estilos para botones */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-nuevo {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }

        .btn-nuevo:hover {
            background: linear-gradient(45deg, #218838, #1e9e8a);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }

        .btn-volver {
            background: linear-gradient(45deg, #6c757d, #5a6268);
            color: white;
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
        }

        .btn-volver:hover {
            background: linear-gradient(45deg, #5a6268, #495057);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
        }

        /* Efectos para todos los botones */
        .btn:active {
            transform: translateY(0);
        }

        .search-box {
            margin-bottom: 20px;
            text-align: right;
        }

        .search-box input {
            width: 300px;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .search-box input:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
            text-align: left;
        }

        th {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background: #f8f9fa;
            transform: scale(1.01);
            transition: all 0.2s ease;
        }

        .acciones {
            display: flex;
            gap: 10px;
        }

        .acciones a,
        .acciones button {
            text-decoration: none;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .acciones a {
            background: linear-gradient(45deg, #ffc107, #ffb300);
            color: #333;
        }

        .acciones a:hover {
            background: linear-gradient(45deg, #e0a800, #ffa000);
            transform: translateY(-1px);
        }

        .acciones button {
            background: linear-gradient(45deg, #dc3545, #c82333);
            color: white;
        }

        .acciones button:hover {
            background: linear-gradient(45deg, #c82333, #bd2130);
            transform: translateY(-1px);
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 14px;
            border-left: 5px solid;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left-color: #dc3545;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left-color: #28a745;
        }

        p {
            text-align: center;
            color: #6c757d;
            font-style: italic;
            padding: 40px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .botones-header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .botones-izquierda {
                justify-content: center;
            }
            
            .search-box {
                text-align: center;
            }
            
            .search-box input {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>📝 Lista de Comentarios</h2>

        <!-- Mensajes -->
        <?php if ($error && $msg): ?>
            <div class="alert alert-error"><?= htmlspecialchars($msg) ?></div>
        <?php elseif ($success && $msg): ?>
            <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <!-- Botones de acción -->
        <div class="botones-header">
            <div class="botones-izquierda">
                <a href="crear.php" class="btn btn-nuevo">
                    <span>➕</span>
                    Nuevo Comentario
                </a>
                <a href="/sistema-proyectos/dashboard/index.php" class="btn btn-volver">
                    <span>⬅️</span>
                    Volver al Dashboard
                </a>
            </div>
        </div>

        <!-- 🔍 Buscador -->
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="🔍 Buscar comentario, tarea o usuario...">
        </div>

        <?php if (!empty($comentarios)): ?>
            <table id="comentariosTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Contenido</th>
                        <th>Tarea</th>
                        <th>Usuario</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($comentarios as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['id']) ?></td>
                            <td><?= htmlspecialchars($c['contenido']) ?></td>
                            <td><?= htmlspecialchars($c['tarea_titulo'] ?? 'Sin tarea') ?></td>
                            <td><?= htmlspecialchars($c['usuario_nombre'] ?? 'Desconocido') ?></td>
                            <td><?= htmlspecialchars($c['fecha_creacion']) ?></td>
                            <td>
                                <div class="acciones">
                                    <a href="/sistema-proyectos/controllers/ComentarioController.php?accion=editar&id=<?= $c['id'] ?>">✏️ Editar</a>
                                    <form action="/sistema-proyectos/controllers/ComentarioController.php" method="POST" onsubmit="return confirm('¿Eliminar este comentario?')" style="display:inline;">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                        <button type="submit">🗑️ Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No hay comentarios registrados.</p>
        <?php endif; ?>
    </div>

    <script>
        // 🔎 Filtro dinámico de búsqueda
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('#comentariosTable tbody tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    </script>
</body>

</html>