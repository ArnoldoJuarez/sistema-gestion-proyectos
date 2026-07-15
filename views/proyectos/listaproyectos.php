<?php
session_start();

// Verificar sesión
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Cargar el modelo correctamente
require_once __DIR__ . '/../../models/ProyectoModel.php';

// Crear instancia
$proyectoModel = new ProyectoModel();
$usuario_id = $_SESSION['user_id'];

// Obtener proyectos del usuario
$proyectos = $proyectoModel->listar_proyectos_por_usuario($usuario_id);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Mis Proyectos - Dashboard</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>
    <header>
  <div class="container">
            <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h1>
            <nav style="background: #2c3e50; padding: 15px 0; margin-bottom: 20px;">
                <div style="max-width: 1200px; margin: 0 auto; display: flex; gap: 15px; align-items: center;">

                    <a href="/sistema-proyectos/dashboard/index.php" style="color: white; text-decoration: none; padding: 8px 16px;">
                        🏠 Inicio
                    </a>

                    <!-- Dropdown Proyectos -->
                    <div style="position: relative; display: inline-block;">
                        <a href="#" style="color: white; text-decoration: none; padding: 8px 16px; display: inline-block;">
                            📂 Proyectos ▼
                        </a>
                        <div style="position: absolute; background: white; min-width: 200px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: none; z-index: 1000;">
                            <a href="/sistema-proyectos/views/proyectos/listaproyectos.php"
                                style="color: #333; text-decoration: none; padding: 10px 15px; display: block; border-bottom: 1px solid #eee;">
                                Mis Proyectos
                            </a>
                            <a href="/sistema-proyectos/views/proyectos/crearproyecto.php"
                                style="color: #333; text-decoration: none; padding: 10px 15px; display: block;">
                                Crear Proyecto
                            </a>
                        </div>
                    </div>

                    <!-- Dropdown Tareas -->
                    <div style="position: relative; display: inline-block;">
                        <a href="#" style="color: white; text-decoration: none; padding: 8px 16px; display: inline-block;">
                            ✅ Tareas ▼
                        </a>
                        <div style="position: absolute; background: white; min-width: 200px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: none; z-index: 1000;">
                            <a href="/sistema-proyectos/views/tareas/listar.php"
                                style="color: #333; text-decoration: none; padding: 10px 15px; display: block; border-bottom: 1px solid #eee;">
                                Mis Tareas
                            </a>
                            <a href="/sistema-proyectos/views/tareas/crear.php"
                                style="color: #333; text-decoration: none; padding: 10px 15px; display: block;">
                                Crear Tarea
                            </a>
                        </div>
                    </div>

                    <div style="position: relative; display: inline-block;">
                        <a href="#" style="color: white; text-decoration: none; padding: 8px 16px; display: inline-block;">
                            Coemntarios ▼
                        </a>
                        <div style="position: absolute; background: white; min-width: 200px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: none; z-index: 1000;">
                            <a href="/sistema-proyectos/views/comentarios/listar.php"
                                style="color: #333; text-decoration: none; padding: 10px 15px; display: block; border-bottom: 1px solid #eee;">
                                Mis Comentarios
                            </a>
                            <a href="/sistema-proyectos/views/comentarios/crear.php"
                                style="color: #333; text-decoration: none; padding: 10px 15px; display: block;">
                                Crear Comentario
                            </a>
                        </div>
                    </div>

                    <div style="margin-left: auto;">
                        <a href="/sistema-proyectos/auth/logout.php"
                            style="color: white; text-decoration: none; padding: 8px 16px; background: #e74c3c; border-radius: 4px;">
                            Cerrar Sesión
                        </a>
                    </div>
                </div>
            </nav>

            <script>
                // JavaScript simple para los dropdowns
                document.querySelectorAll('div[style*="position: relative"]').forEach(dropdown => {
                    const trigger = dropdown.querySelector('a');
                    const menu = dropdown.querySelector('div');

                    trigger.addEventListener('mouseenter', () => {
                        menu.style.display = 'block';
                    });

                    dropdown.addEventListener('mouseleave', () => {
                        menu.style.display = 'none';
                    });
                });
            </script>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="user-info">
                <p>Email: <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                <p>Rol: <?php echo htmlspecialchars($_SESSION['user_role']); ?></p>
            </div>

            <section class="dashboard-content">
                <h2>Mis Proyectos</h2>

                <?php if (isset($_GET['registro']) && $_GET['registro'] === 'ok'): ?>
                    <div class="alert success">✅ Proyecto registrado correctamente.</div>
                <?php endif; ?>

                <?php if (empty($proyectos)): ?>
                    <p>No tienes proyectos registrados todavía.</p>
                    <a href="/sistema-proyectos/views/proyectos/crearproyecto.php" class="btn">Crear tu primer proyecto</a>
                <?php else: ?>
                    <table class="styled-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Fecha de creación</th>
                                <th>Acciones</th> <!-- Nueva columna -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($proyectos as $proyecto): ?>
                                <tr>
                                    <td><?= htmlspecialchars($proyecto['id']); ?></td>
                                    <td><?= htmlspecialchars($proyecto['nombre']); ?></td>
                                    <td><?= htmlspecialchars($proyecto['descripcion']); ?></td>
                                    <td><?= htmlspecialchars($proyecto['fecha_creacion']); ?></td>
                                    <td>
                                        <!-- Botón Editar - Este te lleva al formulario de edición -->
                                        <a href="/sistema-proyectos/views/proyectos/editarproyecto.php?id=<?= $proyecto['id'] ?>" class="btn btn-edit">Editar</a>

                                        <!-- Botón Eliminar con Formulario -->
                                        <form method="POST" action="/sistema-proyectos/controllers/ProyectoController.php" style="display: inline;">
                                            <input type="hidden" name="idproyecto" value="<?= $proyecto['id'] ?>">
                                            <button type="submit" name="eliminar" class="btn btn-delete" onclick="return confirm('¿Seguro que deseas eliminar este proyecto?');">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                <?php endif; ?>
            </section>
        </div>
    </main>
</body>

</html>