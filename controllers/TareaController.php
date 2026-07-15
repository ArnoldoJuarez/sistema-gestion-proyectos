<?php
session_start();

require_once '../models/TareaModel.php';

class TareaController
{
    private $tareaModel;

    public function __construct()
    {
        $this->tareaModel = new TareaModel();
    }

    private function sanitizarEntrada($input)
    {
        if (is_array($input)) {
            return array_map([$this, 'sanitizarEntrada'], $input);
        }
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    private function validarId($id)
    {
        return is_numeric($id) && $id > 0 && filter_var($id, FILTER_VALIDATE_INT);
    }

    private function redirigir($ruta, $mensaje = '', $tipo = 'success')
    {
        $url = "../views/tareas/$ruta";
        $params = [];
        if ($mensaje) {
            $params["msg"] = $mensaje;
            $params[$tipo] = 1;
        }
        if ($params) {
            $url .= '?' . http_build_query($params);
        }
        header("Location: $url");
        exit;
    }

    private function verificarSesion()
    {
        if (!isset($_SESSION['user_id']) || !$this->validarId($_SESSION['user_id'])) {
            header("Location: ../views/auth/login.php");
            exit;
        }
        return (int)$_SESSION['user_id'];
    }

    public function manejarRequest()
    {
        $usuario_id = $this->verificarSesion();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['crear_tarea'])) {
                $this->crearTarea($usuario_id);
            } elseif (isset($_POST['actualizar_tarea'])) {
                $this->actualizarTarea($usuario_id);
            } elseif (isset($_POST['eliminar_tarea'])) {
                $this->eliminarTarea($usuario_id);
            } else {
                $this->redirigir('listar.php', 'Acción no válida', 'error');
            }
        } else {
            $this->listarTareas($usuario_id);
        }
    }


    private function crearTarea($usuario_id)
    {
        $datos = $this->sanitizarEntrada($_POST);

        if (empty($datos['titulo'])) {
            $this->redirigir('crear.php', 'El título es obligatorio', 'error');
        }

        $resultado = $this->tareaModel->crear_tarea(
            $datos['titulo'],
            $datos['descripcion'] ?? '',
            $datos['estado'] ?? 'pendiente',
            $datos['prioridad'] ?? 'media',
            $datos['fecha_vencimiento'] ?? null,
            $datos['proyecto_id'] ?? null,
            $usuario_id
        );

        if ($resultado['status']) {
            $this->redirigir('listar.php', $resultado['message']);
        } else {
            $this->redirigir('crear.php', $resultado['message'], 'error');
        }
    }

    private function actualizarTarea($usuario_id)
    {
        $datos = $this->sanitizarEntrada($_POST);
        $tarea_id = $datos['tarea_id'] ?? null;

        if (!$this->validarId($tarea_id)) {
            $this->redirigir('listar.php', 'ID de tarea inválido', 'error');
        }

        $resultado = $this->tareaModel->actualizar_tarea(
            $tarea_id,
            $usuario_id,
            $datos['titulo'],
            $datos['descripcion'] ?? '',
            $datos['estado'] ?? 'pendiente',
            $datos['prioridad'] ?? 'media',
            $datos['fecha_vencimiento'] ?? null,
            $datos['proyecto_id'] ?? null
        );

        if ($resultado['status']) {
            $this->redirigir('listar.php', $resultado['message']);
        } else {
            $this->redirigir("editar.php?id=$tarea_id", $resultado['message'], 'error');
        }
    }

    private function eliminarTarea($usuario_id)
    {
        $datos = $this->sanitizarEntrada($_POST);
        $tarea_id = $datos['tarea_id'] ?? null;

        if (!$this->validarId($tarea_id)) {
            $this->redirigir('listar.php', 'ID de tarea inválido', 'error');
        }

        $resultado = $this->tareaModel->eliminar_tarea($tarea_id, $usuario_id);

        if ($resultado['status']) {
            $this->redirigir('listar.php', $resultado['message']);
        } else {
            $this->redirigir('listar.php', $resultado['message'], 'error');
        }
    }

    private function listarTareas($usuario_id)
    {
        $resultado = $this->tareaModel->listar_tareas_por_usuario($usuario_id);
        if ($resultado['status']) {
            $tareas = $resultado['data'];
            include '../views/tareas/listar.php';
        } else {
            $this->redirigir('listar.php', $resultado['message'], 'error');
        }
    }
}

try {
    $controller = new TareaController();
    $controller->manejarRequest();
} catch (Exception $e) {
    error_log("Error en TareaController: " . $e->getMessage());
    header("Location: ../views/error.php");
    exit;
}
