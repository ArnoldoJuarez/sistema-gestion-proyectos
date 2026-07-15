<?php
// includes/session.php ya hace session_start() y configuración segura
require_once '../includes/session.php';

// Evitar que el navegador almacene caché de páginas privadas
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Verificar que el usuario esté logueado
if (!isset($_SESSION['user_id'])) {
    header("Location: /sistema-proyectos/auth/login.php");
    exit;
}

// Nota: $comentario debe venir del controlador
// Nunca abrir esta vista directamente desde el navegador
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Comentario</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 400px;
            margin: 60px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            color: #333;
        }

        textarea, input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
            width: 100%;
        }

        button:hover {
            background: #0056b3;
        }

        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            font-size: 14px;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .btn-cancelar {
            display: inline-block;
            text-decoration: none;
            color: #555;
            background: #ddd;
            padding: 10px 15px;
            border-radius: 4px;
            margin-top: 10px;
            text-align: center;
            width: 100%;
            box-sizing: border-box;
            transition: background 0.3s;
        }

        .btn-cancelar:hover {
            background: #bbb;
        }

        .btn-volver {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #28a745;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 4px;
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
            margin-bottom: 15px;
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

    <h2>Editar Comentario</h2>

    <!-- Mensajes de éxito o error -->
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php elseif (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <form action="/sistema-proyectos/controllers/ComentarioController.php" method="POST">
        <input type="hidden" name="accion" value="actualizar">
        <input type="hidden" name="id" value="<?= htmlspecialchars($comentario['id']) ?>">

        <div class="form-group">
            <label>Contenido del comentario:</label>
            <textarea name="contenido" required><?= htmlspecialchars($comentario['contenido']) ?></textarea>
        </div>

        <button type="submit">Actualizar</button>
         <!-- En la vista editar.php -->
        <a href="/sistema-proyectos/views/comentarios/listar.php" class="btn-cancelar">Cancelar</a>

    </form>
</div>
</body>
</html>