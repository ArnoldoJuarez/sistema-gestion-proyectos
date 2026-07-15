<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Proyectos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1> Sistema de Proyectos</h1>
            <nav>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard/index.php" class="btn">Ir al Dashboard</a>
                    <a href="auth/logout.php" class="btn btn-secondary">Cerrar Sesión</a>
                <?php else: ?>
                    <a href="auth/login.php" class="btn">Iniciar Sesión</a>
                    <a href="auth/register.php" class="btn btn-secondary">Registrarse</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="hero">
            <h2>Gestiona tus proyectos de manera eficiente</h2>
            <p>Crea proyectos, asigna tareas y colabora con tu equipo</p>
            
            <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="cta-buttons">
                    <a href="auth/register.php" class="btn btn-large">Comenzar Ahora</a>
                    <a href="auth/login.php" class="btn btn-large btn-secondary">Ingresar</a>
                </div>
            <?php else: ?>
                <div class="welcome-message">
                    <h3>¡Bienvenido de vuelta, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h3>
                    <a href="dashboard/index.php" class="btn btn-large">Continuar al Dashboard</a>
                </div>
            <?php endif; ?>
        </section>

        <section class="features">
            <div class="feature">
                <h3>📋 Gestión de Proyectos</h3>
                <p>Crea y organiza todos tus proyectos en un solo lugar</p>
            </div>
            <div class="feature">
                <h3>✅ Sistema de Tareas</h3>
                <p>Asigna tareas, establece prioridades y fechas límite</p>
            </div>
            <div class="feature">
                <h3>👥 Trabajo en Equipo</h3>
                <p>Colabora con múltiples usuarios en tus proyectos</p>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 Sistema de Gestión de Proyectos. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>