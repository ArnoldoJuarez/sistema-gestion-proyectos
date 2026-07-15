<?php
require_once __DIR__ . '/../config/database.php';

class TareaModel
{
    private $conn;
    private $table = "tareas";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // CREATE - Crear nueva tarea (SEGURO)
public function crear_tarea($titulo, $descripcion, $estado, $prioridad, $fecha_vencimiento, $proyecto_id, $usuario_id)
{
    try {
        // ✅ 1. Validar que el proyecto pertenece al usuario
        if ($proyecto_id) {
            $queryProyecto = "SELECT COUNT(*) FROM proyectos WHERE id = :proyecto_id AND usuario_id = :usuario_id";
            $stmtProyecto = $this->conn->prepare($queryProyecto);
            $stmtProyecto->bindParam(':proyecto_id', $proyecto_id, PDO::PARAM_INT);
            $stmtProyecto->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
            $stmtProyecto->execute();

            if ($stmtProyecto->fetchColumn() == 0) {
                return ['status' => false, 'message' => 'El proyecto no pertenece al usuario actual'];
            }
        }

        // ✅ 2. Validaciones existentes (estado, prioridad, etc.)
        $estados_validos = ['pendiente', 'en_progreso', 'completada'];
        $prioridades_validas = ['baja', 'media', 'alta'];

        if (!in_array($estado, $estados_validos) || !in_array($prioridad, $prioridades_validas)) {
            return ['status' => false, 'message' => 'Valores de estado o prioridad no válidos'];
        }

        // ✅ 3. Validar fecha
        if ($fecha_vencimiento && !$this->validarFecha($fecha_vencimiento)) {
            return ['status' => false, 'message' => 'Formato de fecha inválido'];
        }

        // ✅ 4. Insertar tarea
        $query = "INSERT INTO tareas 
                  (titulo, descripcion, estado, prioridad, fecha_vencimiento, proyecto_id, usuario_id) 
                  VALUES (:titulo, :descripcion, :estado, :prioridad, :fecha_vencimiento, :proyecto_id, :usuario_id)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':estado', $estado);
        $stmt->bindParam(':prioridad', $prioridad);
        $stmt->bindParam(':fecha_vencimiento', $fecha_vencimiento);
        $stmt->bindParam(':proyecto_id', $proyecto_id);
        $stmt->bindParam(':usuario_id', $usuario_id);

        if ($stmt->execute()) {
            return ['status' => true, 'message' => 'Tarea creada correctamente'];
        } else {
            return ['status' => false, 'message' => 'Error al crear la tarea'];
        }

    } catch (PDOException $e) {
        error_log("Error BD crear_tarea: " . $e->getMessage());
        return ['status' => false, 'message' => 'Error en el sistema'];
    }
}


    // READ - Listar tareas por usuario (SEGURO)
    public function listar_tareas_por_usuario($usuario_id, $proyecto_id = null)
    {
        try {
            if (!is_numeric($usuario_id) || $usuario_id <= 0) {
                return ['status' => false, 'message' => 'Usuario inválido'];
            }

            $sql = "SELECT * FROM " . $this->table . " WHERE usuario_id = :usuario_id";
            $params = [':usuario_id' => $usuario_id];

            if ($proyecto_id) {
                if (!is_numeric($proyecto_id) || $proyecto_id <= 0) {
                    return ['status' => false, 'message' => 'Proyecto inválido'];
                }
                $sql .= " AND proyecto_id = :proyecto_id";
                $params[':proyecto_id'] = $proyecto_id;
            }

            $sql .= " ORDER BY prioridad DESC, fecha_vencimiento ASC";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);

            return [
                'status' => true,
                'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)
            ];
        } catch (PDOException $e) {
            error_log("Error BD listar_tareas: " . $e->getMessage());
            return ['status' => false, 'message' => 'Error en el sistema'];
        }
    }

    // READ - Obtener tarea específica (SEGURO)
    public function obtener_tarea($tarea_id, $usuario_id)
    {
        try {
            if (!is_numeric($tarea_id) || $tarea_id <= 0 || !is_numeric($usuario_id) || $usuario_id <= 0) {
                return ['status' => false, 'message' => 'IDs inválidos'];
            }

            $sql = "SELECT * FROM " . $this->table . " WHERE id = :id AND usuario_id = :usuario_id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $tarea_id, PDO::PARAM_INT);
            $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
            $stmt->execute();

            $tarea = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($tarea) {
                return ['status' => true, 'data' => $tarea];
            } else {
                return ['status' => false, 'message' => 'Tarea no encontrada'];
            }
        } catch (PDOException $e) {
            error_log("Error BD obtener_tarea: " . $e->getMessage());
            return ['status' => false, 'message' => 'Error en el sistema'];
        }
    }

    // UPDATE - Actualizar tarea (SEGURO)
    public function actualizar_tarea($tarea_id, $usuario_id, $titulo, $descripcion, $estado, $prioridad, $fecha_vencimiento, $proyecto_id)
    {
        try {
            // Validar IDs
            if (!is_numeric($tarea_id) || $tarea_id <= 0 || !is_numeric($usuario_id) || $usuario_id <= 0) {
                return ['status' => false, 'message' => 'IDs inválidos'];
            }

            // Validar enums
            $estados_validos = ['pendiente', 'en_progreso', 'completada'];
            $prioridades_validas = ['baja', 'media', 'alta'];
            
            if (!in_array($estado, $estados_validos) || !in_array($prioridad, $prioridades_validas)) {
                return ['status' => false, 'message' => 'Valores de estado o prioridad no válidos'];
            }

            // Validar fecha
            if ($fecha_vencimiento && !$this->validarFecha($fecha_vencimiento)) {
                return ['status' => false, 'message' => 'Formato de fecha inválido'];
            }

            // Validar longitud del título
            if (empty($titulo) || strlen($titulo) > 255) {
                return ['status' => false, 'message' => 'El título es requerido y debe tener máximo 255 caracteres'];
            }

            // Verificar que la tarea existe y pertenece al usuario
            $verificar_sql = "SELECT id FROM " . $this->table . " WHERE id = :id AND usuario_id = :usuario_id";
            $verificar_stmt = $this->conn->prepare($verificar_sql);
            $verificar_stmt->bindParam(':id', $tarea_id, PDO::PARAM_INT);
            $verificar_stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
            $verificar_stmt->execute();

            if ($verificar_stmt->rowCount() === 0) {
                return ['status' => false, 'message' => 'Tarea no encontrada o no tienes permisos'];
            }

            // Actualizar la tarea
            $sql = "UPDATE " . $this->table . " 
                    SET titulo = :titulo, descripcion = :descripcion, estado = :estado, 
                        prioridad = :prioridad, fecha_vencimiento = :fecha_vencimiento, 
                        proyecto_id = :proyecto_id 
                    WHERE id = :id AND usuario_id = :usuario_id";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $tarea_id, PDO::PARAM_INT);
            $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
            $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
            $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
            $stmt->bindParam(':estado', $estado, PDO::PARAM_STR);
            $stmt->bindParam(':prioridad', $prioridad, PDO::PARAM_STR);
            $stmt->bindParam(':fecha_vencimiento', $fecha_vencimiento, PDO::PARAM_STR);
            $stmt->bindParam(':proyecto_id', $proyecto_id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return ['status' => true, 'message' => 'Tarea actualizada correctamente'];
            } else {
                return ['status' => false, 'message' => 'Error al actualizar tarea'];
            }
        } catch (PDOException $e) {
            error_log("Error BD actualizar_tarea: " . $e->getMessage());
            return ['status' => false, 'message' => 'Error en el sistema'];
        }
    }

    // DELETE - Eliminar tarea (SEGURO)
    public function eliminar_tarea($tarea_id, $usuario_id)
    {
        try {
            // Validar que son números
            if (!is_numeric($tarea_id) || $tarea_id <= 0 || !is_numeric($usuario_id) || $usuario_id <= 0) {
                return ['status' => false, 'message' => 'IDs inválidos'];
            }

            // Verificar que la tarea existe y pertenece al usuario
            $verificar_sql = "SELECT id FROM " . $this->table . " WHERE id = :id AND usuario_id = :usuario_id";
            $verificar_stmt = $this->conn->prepare($verificar_sql);
            $verificar_stmt->bindParam(':id', $tarea_id, PDO::PARAM_INT);
            $verificar_stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
            $verificar_stmt->execute();

            if ($verificar_stmt->rowCount() === 0) {
                return ['status' => false, 'message' => 'Tarea no encontrada o no tienes permisos'];
            }

            // Eliminar la tarea
            $sql = "DELETE FROM " . $this->table . " WHERE id = :id AND usuario_id = :usuario_id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $tarea_id, PDO::PARAM_INT);
            $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return ['status' => true, 'message' => 'Tarea eliminada correctamente'];
            } else {
                return ['status' => false, 'message' => 'Error al eliminar tarea'];
            }
        } catch (PDOException $e) {
            error_log("Error BD eliminar_tarea: " . $e->getMessage());
            return ['status' => false, 'message' => 'Error en el sistema'];
        }
    }

    // Método adicional: Cambiar estado de tarea (SEGURO)
    public function cambiar_estado_tarea($tarea_id, $usuario_id, $nuevo_estado)
    {
        try {
            // Validar IDs
            if (!is_numeric($tarea_id) || $tarea_id <= 0 || !is_numeric($usuario_id) || $usuario_id <= 0) {
                return ['status' => false, 'message' => 'IDs inválidos'];
            }

            // Validar estado
            $estados_validos = ['pendiente', 'en_progreso', 'completada'];
            if (!in_array($nuevo_estado, $estados_validos)) {
                return ['status' => false, 'message' => 'Estado no válido'];
            }

            $sql = "UPDATE " . $this->table . " 
                    SET estado = :estado 
                    WHERE id = :id AND usuario_id = :usuario_id";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $tarea_id, PDO::PARAM_INT);
            $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
            $stmt->bindParam(':estado', $nuevo_estado, PDO::PARAM_STR);

            if ($stmt->execute()) {
                return ['status' => true, 'message' => 'Estado actualizado correctamente'];
            } else {
                return ['status' => false, 'message' => 'Error al cambiar estado'];
            }
        } catch (PDOException $e) {
            error_log("Error BD cambiar_estado: " . $e->getMessage());
            return ['status' => false, 'message' => 'Error en el sistema'];
        }
    }

    // Método de validación de fecha
    private function validarFecha($fecha) {
        $d = DateTime::createFromFormat('Y-m-d', $fecha);
        return $d && $d->format('Y-m-d') === $fecha;
    }
}
?>