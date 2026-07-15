<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Sistema de Proyectos</title>
    <!-- Enlace a tu hoja de estilos exclusiva -->
    <link rel="stylesheet" href="../css/registro.css">
</head>

<body class="registro-page">
    <div class="registro-container">
        <h1>Regístrate</h1>
        <?php if (isset($error)): ?>
            <div style="color: red; margin-bottom: 10px;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>


        <form method="POST" action="../controllers/UsuarioController.php">
            <div class="form-group">
                <label>Nombre Completo</label>
                <input type="text" name="nombre" required>
            </div>

            <div class="form-group">
                <label>Correo</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" name="registrar">Registrar</button>
        </form>
    </div>
</body>

</html>