<?php
session_start();
require_once '../models/ComentarioModel.php';

class ComentarioController
{
    private $comentarioModel;

    public function __construct()
    {
        $this->comentarioModel = new ComentarioModel();
    }

    private function sanitizar($input)
    {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    private function redirigir($ruta, $mensaje = '', $tipo = 'success')
    {
        $url = "../views/comentarios/$ruta";
        if ($mensaje) {
            $url .= "?msg=" . urlencode($mensaje) . "&$tipo=1";
        }
        header("Location: $url");
        exit;
    }

    public function manejarRequest()
    {
        $accion = $_POST['accion'] ?? $_GET['accion'] ?? 'listar';

        switch ($accion) {
            case 'crear':
                $this->crearComentario();
                break;
            case 'editar':
                $this->editarComentario();
                break;
            case 'actualizar':
                $this->actualizarComentario();
                break;
            case 'eliminar':
                $this->eliminarComentario();
                break;
            case 'por_tarea':
                $this->listarPorTarea();
                break;
            case 'por_usuario':
                $this->listarPorUsuario();
                break;
            case 'listar':
            default:
                $this->listarComentarios();
        }
    }

    private function listarComentarios()
    {
        // Verificar que el usuario esté logueado
        if (!isset($_SESSION['user_id'])) {
            header("Location: /sistema-proyectos/auth/login.php");
            exit;
        }

        $resultado = $this->comentarioModel->listar_comentarios();
        
        if ($resultado['status']) {
            $comentarios = $resultado['data'];
        } else {
            $comentarios = [];
            $error = $resultado['message'];
        }

        // Mensajes GET opcionales
        $msg = $_GET['msg'] ?? '';
        $success = isset($_GET['success']) ? true : false;
        $error = $_GET['error'] ?? ($error ?? '');

        // ✅ Cargar la vista y pasar las variables
        include __DIR__ . '/../views/comentarios/listar.php';
        exit;
    }

    private function crearComentario()
    {
        $contenido = $this->sanitizar($_POST['contenido'] ?? '');
        $tarea_id = $_POST['tarea_id'] ?? null;
        $usuario_id = $_SESSION['user_id'] ?? null;

        if (!$usuario_id) {
            $this->redirigir('../auth/login.php', 'Debes iniciar sesión para comentar', 'error');
        }

        if (empty($contenido)) {
            $this->redirigir('crear.php', 'El contenido no puede estar vacío', 'error');
        }

        $res = $this->comentarioModel->crear_comentario($contenido, $tarea_id, $usuario_id);
        $this->redirigir('listar.php', $res['message'], $res['status'] ? 'success' : 'error');
    }

    private function editarComentario()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            $this->redirigir('listar.php', 'ID de comentario no válido', 'error');
        }

        $resultado = $this->comentarioModel->obtener_comentario($id);

        if (!$resultado['status'] || !$resultado['data']) {
            $this->redirigir('listar.php', 'Comentario no encontrado', 'error');
        }

        $comentario = $resultado['data'];
        include __DIR__ . '/../views/comentarios/editar.php';
        exit;
    }

    private function actualizarComentario()
    {
        $id = $_POST['id'] ?? null;
        $contenido = $this->sanitizar($_POST['contenido'] ?? '');

        if (!$id) {
            $this->redirigir('listar.php', 'ID inválido', 'error');
        }

        $res = $this->comentarioModel->actualizar_comentario($id, $contenido);
        $this->redirigir('listar.php', $res['message'], $res['status'] ? 'success' : 'error');
    }

    private function eliminarComentario()
    {
        $id = $_POST['id'] ?? null;
        if (!$id) {
            $this->redirigir('listar.php', 'ID inválido', 'error');
        }

        $res = $this->comentarioModel->eliminar_comentario($id);
        $this->redirigir('listar.php', $res['message'], $res['status'] ? 'success' : 'error');
    }

    private function listarPorTarea()
    {
        $tarea_id = $_GET['tarea_id'] ?? null;
        if (!$tarea_id) {
            $this->redirigir('listar.php', 'ID de tarea no válido', 'error');
        }

        $resultado = $this->comentarioModel->obtener_comentarios_por_tarea($tarea_id);
        $comentarios = $resultado['status'] ? $resultado['data'] : [];
        include __DIR__ . '/../views/comentarios/listar_por_tarea.php';
        exit;
    }

    private function listarPorUsuario()
    {
        $usuario_id = $_SESSION['user_id'] ?? null;
        if (!$usuario_id) {
            $this->redirigir('../auth/login.php', 'Debes iniciar sesión', 'error');
        }

        $resultado = $this->comentarioModel->obtener_comentarios_por_usuario($usuario_id);
        $comentarios = $resultado['status'] ? $resultado['data'] : [];
        include __DIR__ . '/../views/comentarios/listar_por_usuario.php';
        exit;
    }
}

// Ejecutar el controlador
$controller = new ComentarioController();
$controller->manejarRequest();