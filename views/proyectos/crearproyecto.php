<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Crear Proyecto - Dashboard</title>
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
                <h2>Crear Nuevo Proyecto</h2>

                <form action="../../controllers/ProyectoController.php" method="POST">
                    <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">

                    <div class="form-group">
                        <label for="nombreproyecto">Nombre del Proyecto:</label>
                        <input type="text" id="nombreproyecto" name="nombreproyecto" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Descripción:</label>
                        <textarea id="description" name="description" rows="4" required></textarea>
                    </div>

                    <button type="submit" name="registrarproyecto" class="btn">Crear Proyecto</button>
                    <a href="/dashboard/index.php" class="btn btn-secondary">Cancelar</a>
                </form>
            </section>
        </div>
    </main>
</body>

</html>